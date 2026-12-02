"use client";

import { ChevronRight, Megaphone } from "lucide-react";
import Link from "next/link";
import { useEffect, useState } from "react";

import { PostCard } from "@/components/post-types/post-card";
import { ExternalLink } from "@/components/ui/external-link";
import * as api from "@/lib/api/client";
import type { Post } from "@/lib/api/types";

export interface Announcement {
  id: number;
  title: string;
  body: string | null;
  link_url: string | null;
  link_label: string | null;
  ends_at: string | null;
  /** Highlighted post (typically an event), when the viewer may see it. */
  post: Post | null;
}

function AnnouncementLink({ href, label }: { href: string; label: string }) {
  const className =
    "inline-flex h-11 items-center gap-1 self-start rounded-full bg-plum px-4 text-sm font-medium text-white transition-opacity hover:opacity-90 focus-visible:ring-2 focus-visible:ring-plum focus-visible:ring-offset-2 focus-visible:outline-none";
  const content = (
    <>
      {label}
      <ChevronRight className="size-4" aria-hidden />
    </>
  );

  // In-app paths stay in the SPA; anything else opens as an external link.
  return href.startsWith("/") && !href.startsWith("//") ? (
    <Link href={href} className={className}>
      {content}
    </Link>
  ) : (
    <ExternalLink href={href} className={className}>
      {content}
    </ExternalLink>
  );
}

/**
 * Admin announcements pinned above every feed tab (Content → Announcements
 * in the admin). Renders nothing when none are live.
 */
export function PinnedAnnouncements({ refreshKey }: { refreshKey?: number }) {
  const [items, setItems] = useState<Announcement[]>([]);

  useEffect(() => {
    let cancelled = false;
    api
      .get<{ data: Announcement[] }>("/api/v1/announcements")
      .then((res) => {
        if (!cancelled) setItems(res.data);
      })
      .catch(() => {
        // Non-critical: the feed still works without announcements.
      });
    return () => {
      cancelled = true;
    };
  }, [refreshKey]);

  if (items.length === 0) return null;

  return (
    <section aria-label="Announcements" className="flex flex-col gap-3 pt-3">
      {items.map((a) => (
        <article
          key={a.id}
          className="overflow-hidden rounded-2xl border border-plum/30 bg-card shadow-sm"
        >
          <header className="flex items-center gap-2 bg-plum px-4 py-2 text-xs font-semibold tracking-wide text-white uppercase">
            <Megaphone className="size-4 shrink-0" aria-hidden />
            Announcement
          </header>
          <div className="flex flex-col gap-2 px-4 py-3">
            <h2 className="text-base leading-snug font-semibold">{a.title}</h2>
            {a.body ? (
              <p className="text-sm whitespace-pre-line text-muted-foreground">
                {a.body}
              </p>
            ) : null}
            {a.link_url ? (
              <AnnouncementLink
                href={a.link_url}
                label={a.link_label?.trim() || "Learn more"}
              />
            ) : null}
          </div>
          {a.post ? (
            <div className="border-t border-plum/20">
              <PostCard post={a.post} />
            </div>
          ) : null}
        </article>
      ))}
    </section>
  );
}
