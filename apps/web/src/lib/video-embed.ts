/**
 * Recognise YouTube and Vimeo URLs and build privacy-friendly embed details.
 *
 * Only the video id is taken from the user's URL, and it is checked against a
 * strict pattern before being placed into a fixed embed URL, so a stored link
 * can never inject an arbitrary iframe source.
 */

export interface VideoEmbed {
  provider: "youtube" | "vimeo";
  id: string;
  /** Player URL for the iframe (autoplays because it loads on tap). */
  embedUrl: string;
  /** Poster image shown before the tap. */
  thumbnailUrl: string;
}

const YOUTUBE_ID = /^[A-Za-z0-9_-]{11}$/;
const VIMEO_ID = /^\d{6,12}$/;

function youtubeId(url: URL, host: string): string | null {
  if (host === "youtu.be") return url.pathname.split("/")[1] ?? null;
  if (host === "youtube.com" || host === "m.youtube.com" || host === "youtube-nocookie.com") {
    if (url.pathname === "/watch") return url.searchParams.get("v");
    const [kind, id] = url.pathname.split("/").filter(Boolean);
    if (kind === "embed" || kind === "shorts" || kind === "live") return id ?? null;
  }
  return null;
}

function vimeoId(url: URL, host: string): string | null {
  if (host === "vimeo.com") {
    return url.pathname.split("/").filter(Boolean).find((seg) => VIMEO_ID.test(seg)) ?? null;
  }
  if (host === "player.vimeo.com") {
    const [kind, id] = url.pathname.split("/").filter(Boolean);
    return kind === "video" ? (id ?? null) : null;
  }
  return null;
}

export function parseVideoEmbed(raw: string | null | undefined): VideoEmbed | null {
  if (!raw) return null;
  let url: URL;
  try {
    url = new URL(raw.trim());
  } catch {
    return null;
  }
  if (url.protocol !== "https:" && url.protocol !== "http:") return null;
  const host = url.hostname.replace(/^www\./, "").toLowerCase();

  const yt = youtubeId(url, host);
  if (yt && YOUTUBE_ID.test(yt)) {
    return {
      provider: "youtube",
      id: yt,
      embedUrl: `https://www.youtube-nocookie.com/embed/${yt}?autoplay=1&rel=0&playsinline=1`,
      thumbnailUrl: `https://i.ytimg.com/vi/${yt}/hqdefault.jpg`,
    };
  }

  const vm = vimeoId(url, host);
  if (vm && VIMEO_ID.test(vm)) {
    return {
      provider: "vimeo",
      id: vm,
      embedUrl: `https://player.vimeo.com/video/${vm}?autoplay=1&dnt=1`,
      thumbnailUrl: `https://vumbnail.com/${vm}.jpg`,
    };
  }

  return null;
}
