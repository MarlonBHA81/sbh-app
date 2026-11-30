/// <reference lib="webworker" />
import { defaultCache } from "@serwist/next/worker";
import type { PrecacheEntry, SerwistGlobalConfig } from "serwist";
import {
  CacheFirst,
  ExpirationPlugin,
  NetworkOnly,
  Serwist,
  StaleWhileRevalidate,
} from "serwist";

declare global {
  interface WorkerGlobalScope extends SerwistGlobalConfig {
    __SW_MANIFEST: (PrecacheEntry | string)[] | undefined;
  }
}

declare const self: ServiceWorkerGlobalScope;

const serwist = new Serwist({
  precacheEntries: self.__SW_MANIFEST,
  skipWaiting: true,
  clientsClaim: true,
  navigationPreload: true,
  runtimeCaching: [
    {
      // Media thumbnails: show instantly from cache, refresh in the
      // background. Matches the storage disk and any `thumb` variant paths.
      matcher: ({ url, request }) =>
        request.destination === "image" &&
        (url.pathname.includes("/storage/") ||
          url.pathname.includes("thumb")),
      handler: new StaleWhileRevalidate({
        cacheName: "sbh-media-thumbs",
        plugins: [
          new ExpirationPlugin({
            maxEntries: 200,
            maxAgeSeconds: 7 * 24 * 60 * 60, // 7 days
            purgeOnQuotaError: true,
          }),
        ],
      }),
    },
    {
      // App icons and fonts change rarely; serve from cache first.
      matcher: ({ url, request, sameOrigin }) =>
        (sameOrigin && url.pathname.startsWith("/icons/")) ||
        request.destination === "font",
      handler: new CacheFirst({
        cacheName: "sbh-static-assets",
        plugins: [
          new ExpirationPlugin({
            maxEntries: 32,
            maxAgeSeconds: 30 * 24 * 60 * 60, // 30 days
          }),
        ],
      }),
    },
    {
      // ---------------------------------------------------------------------
      // API and auth responses are NEVER cached, on any origin. This rule must
      // stay immediately above ...defaultCache.
      //
      // Responses are scoped by the session cookie and the X-Profile-Id
      // header, neither of which is part of a Cache Storage key, so any cached
      // copy is keyed identically across users. On a shared device a slow
      // network would then serve the previous user's identity, feeds or
      // messages to the next one (audit CB-1). The API is on its own origin
      // (sbhapi.*), and defaultCache's catch-all caches cross-origin GETs, so
      // the match deliberately ignores origin. The API also sends
      // `Cache-Control: private, no-store` as a second line of defence.
      // ---------------------------------------------------------------------
      matcher: ({ url }) =>
        url.pathname.startsWith("/api/") || url.pathname.startsWith("/sanctum/"),
      handler: new NetworkOnly(),
    },
    ...defaultCache,
  ],
  fallbacks: {
    entries: [
      {
        // Shown when a navigation request fails and the route isn't cached.
        url: "/~offline",
        matcher: ({ request }) => request.destination === "document",
      },
    ],
  },
});

serwist.addEventListeners();

// --- Per-user cache purge -------------------------------------------------
// Cache Storage is origin-wide, not per-account, so anything cached from an
// authenticated response outlives the session that produced it. The app posts
// this message on logout AND on profile switch so the next user (or the next
// profile) on a shared device can't be served the previous one's data.
//
// This is an ALLOW-list of what survives, not a deny-list of what to delete.
// The previous deny-list named three caches explicitly and silently missed the
// "apis" bucket that @serwist/next's defaultCache adds — the exact leak this
// exists to prevent. Inverting it means a bucket introduced by a dependency
// upgrade is purged by default rather than forgotten.
const survivesPurge = (name: string): boolean =>
  // Icons/fonts: not user data, expensive to refetch.
  name === "sbh-static-assets" ||
  // Serwist's own precache of build assets; it manages its own lifecycle.
  name.includes("precache");

async function purgeUserCaches(): Promise<void> {
  const names = await caches.keys();
  await Promise.all(
    names.filter((name) => !survivesPurge(name)).map((name) => caches.delete(name)),
  );
}

// A new worker also purges on activation, so per-user API copies stored by
// older builds (which cached /me, feeds and notifications) don't outlive it.
self.addEventListener("activate", (event) => {
  event.waitUntil(purgeUserCaches());
});

self.addEventListener("message", (event) => {
  if ((event.data as { type?: string } | undefined)?.type === "sbh-purge-user-cache") {
    event.waitUntil(purgeUserCaches());
  }
});

// --- Web push -------------------------------------------------------------

interface PushPayload {
  title?: string;
  body?: string;
  icon?: string;
  data?: { url?: string };
}

self.addEventListener("push", (event) => {
  if (!event.data) return;
  let payload: PushPayload = {};
  try {
    payload = event.data.json() as PushPayload;
  } catch {
    payload = { body: event.data.text() };
  }

  const title = payload.title ?? "SBH Community";
  const url = payload.data?.url ?? "/notifications";

  event.waitUntil(
    self.registration.showNotification(title, {
      body: payload.body ?? "",
      icon: payload.icon ?? "/icons/icon-192.png",
      badge: "/icons/icon-192.png",
      data: { url },
    }),
  );
});

self.addEventListener("notificationclick", (event) => {
  event.notification.close();
  const data = (event.notification.data ?? {}) as { url?: string };
  const targetUrl = data.url ?? "/notifications";

  event.waitUntil(
    (async () => {
      const clientList = await self.clients.matchAll({
        type: "window",
        includeUncontrolled: true,
      });
      for (const client of clientList) {
        // Focus an existing tab and route it to the target.
        if ("focus" in client) {
          await client.focus();
          if ("navigate" in client) {
            try {
              await client.navigate(targetUrl);
            } catch {
              // Cross-origin or unsupported — fall back to the open URL below.
            }
          }
          return;
        }
      }
      await self.clients.openWindow(targetUrl);
    })(),
  );
});
