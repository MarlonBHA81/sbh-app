"use client";

import { Link2, Play } from "lucide-react";
import { useState } from "react";

import type { LinkPayload, Post } from "@/lib/api/types";
import { safeExternalHref } from "@/lib/links";
import { useSettingsStore } from "@/lib/stores/settings-store";
import { parseVideoEmbed, type VideoEmbed } from "@/lib/video-embed";
import { ExternalLink } from "@/components/ui/external-link";

import { PostBody } from "./post-body";

function domainOf(url: string): string {
  try {
    return new URL(url).hostname.replace(/^www\./, "");
  } catch {
    return url;
  }
}

/** Only https images are shown in previews (no mixed content, no data: URLs). */
function httpsImage(raw: string | null | undefined): string | null {
  const href = safeExternalHref(raw);
  return href && href.startsWith("https://") ? href : null;
}

/**
 * YouTube / Vimeo player. Shows a poster until tapped, then mounts the
 * provider's iframe (YouTube via its no-cookie domain, Vimeo with dnt=1), so
 * nothing third-party plays or tracks while scrolling the feed.
 */
function VideoEmbedCard({
  embed,
  payload,
}: {
  embed: VideoEmbed;
  payload: LinkPayload;
}) {
  const [active, setActive] = useState(false);
  const poster = httpsImage(payload.image) ?? embed.thumbnailUrl;
  const providerName = embed.provider === "youtube" ? "YouTube" : "Vimeo";

  return (
    <div className="overflow-hidden rounded-xl border" data-no-nav>
      <div className="relative bg-black" style={{ aspectRatio: "16 / 9" }}>
        {active ? (
          <iframe
            src={embed.embedUrl}
            title={payload.title || `${providerName} video`}
            allow="autoplay; encrypted-media; picture-in-picture; fullscreen"
            allowFullScreen
            referrerPolicy="strict-origin-when-cross-origin"
            className="absolute inset-0 size-full border-0"
          />
        ) : (
          <button
            type="button"
            onClick={(event) => {
              event.stopPropagation();
              setActive(true);
            }}
            className="group absolute inset-0 flex items-center justify-center"
            aria-label={`Play ${payload.title || "video"} (${providerName})`}
          >
            {/* eslint-disable-next-line @next/next/no-img-element */}
            <img
              src={poster}
              alt=""
              loading="lazy"
              referrerPolicy="no-referrer"
              className="absolute inset-0 size-full object-cover"
            />
            <span className="relative flex size-14 items-center justify-center rounded-full bg-black/60 text-white backdrop-blur transition-transform group-hover:scale-105">
              <Play className="size-6 translate-x-0.5 fill-current" aria-hidden />
            </span>
          </button>
        )}
      </div>
      <ExternalLink
        href={payload.url}
        stopPropagation
        className="flex flex-col gap-0.5 p-3 transition-colors hover:bg-accent/50"
      >
        <span className="text-xs text-muted-foreground">{providerName}</span>
        {payload.title ? (
          <span className="line-clamp-2 text-sm font-semibold">{payload.title}</span>
        ) : null}
      </ExternalLink>
    </div>
  );
}

export function LinkPost({ post }: { post: Post }) {
  const lowData = useSettingsStore((s) => s.lowData);
  const payload = (post.payload ?? {}) as unknown as LinkPayload;
  if (!payload.url) return post.body ? <PostBody text={post.body} /> : null;

  const embed = parseVideoEmbed(payload.url);
  if (embed) {
    return (
      <div className="flex flex-col gap-2">
        {post.body ? <PostBody text={post.body} /> : null}
        <VideoEmbedCard embed={embed} payload={payload} />
      </div>
    );
  }

  const image = lowData ? null : httpsImage(payload.image);

  return (
    <div className="flex flex-col gap-2">
      {post.body ? <PostBody text={post.body} /> : null}
      <ExternalLink
        href={payload.url}
        stopPropagation
        className="flex flex-col overflow-hidden rounded-xl border transition-colors hover:bg-accent/50"
      >
        {image ? (
          // eslint-disable-next-line @next/next/no-img-element
          <img
            src={image}
            alt=""
            loading="lazy"
            referrerPolicy="no-referrer"
            className="aspect-[1.91/1] w-full bg-muted object-cover"
            onError={(event) => {
              event.currentTarget.style.display = "none";
            }}
          />
        ) : null}
        <span className="flex flex-col gap-1 p-3">
          <span className="flex items-center gap-1.5 text-xs text-muted-foreground">
            <Link2 className="size-3.5" aria-hidden />
            {domainOf(payload.url)}
          </span>
          <span className="text-sm font-semibold">
            {payload.title || payload.url}
          </span>
          {payload.description ? (
            <span className="line-clamp-2 text-sm text-muted-foreground">
              {payload.description}
            </span>
          ) : null}
        </span>
      </ExternalLink>
    </div>
  );
}
