/**
 * Browser-side video poster capture (audit CB-4).
 *
 * Shared hosting has no ffmpeg, so the server can't extract a preview frame
 * or read a video's dimensions. The browser can: load the file into an
 * off-screen <video>, seek a little way in, draw the frame to a <canvas>, and
 * export a JPEG. The caller uploads it to POST /media/{ulid}/poster.
 *
 * Best-effort by design: resolves null (never throws) when the browser can't
 * decode the file (e.g. some .mov codecs) or it takes too long.
 */

export interface CapturedPoster {
  blob: Blob;
  width: number;
  height: number;
  durationSeconds: number | null;
}

/** Where to grab the frame: 1s in, or 10% in for very short clips. */
const SEEK_SECONDS = 1;
const TIMEOUT_MS = 15_000;
/** Longest edge of the captured frame; the server scales thumbs down anyway. */
const MAX_EDGE = 1280;

export function captureVideoPoster(file: File): Promise<CapturedPoster | null> {
  if (typeof document === "undefined") return Promise.resolve(null);

  return new Promise((resolve) => {
    const url = URL.createObjectURL(file);
    const video = document.createElement("video");
    let settled = false;

    const finish = (result: CapturedPoster | null) => {
      if (settled) return;
      settled = true;
      clearTimeout(timer);
      video.removeAttribute("src");
      video.load();
      URL.revokeObjectURL(url);
      resolve(result);
    };

    const timer = setTimeout(() => finish(null), TIMEOUT_MS);

    video.muted = true;
    video.playsInline = true;
    video.preload = "auto";

    video.addEventListener("error", () => finish(null), { once: true });

    video.addEventListener(
      "loadedmetadata",
      () => {
        const duration = Number.isFinite(video.duration) ? video.duration : 0;
        video.currentTime =
          duration > 0 ? Math.min(SEEK_SECONDS, duration * 0.1) : 0;
      },
      { once: true },
    );

    video.addEventListener(
      "seeked",
      () => {
        const { videoWidth: w, videoHeight: h } = video;
        if (!w || !h) return finish(null);

        const scale = Math.min(1, MAX_EDGE / Math.max(w, h));
        const canvas = document.createElement("canvas");
        canvas.width = Math.round(w * scale);
        canvas.height = Math.round(h * scale);
        const ctx = canvas.getContext("2d");
        if (!ctx) return finish(null);

        try {
          ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        } catch {
          return finish(null);
        }

        canvas.toBlob(
          (blob) =>
            finish(
              blob
                ? {
                    blob,
                    width: w,
                    height: h,
                    durationSeconds: Number.isFinite(video.duration)
                      ? Math.round(video.duration)
                      : null,
                  }
                : null,
            ),
          "image/jpeg",
          0.85,
        );
      },
      { once: true },
    );

    video.src = url;
  });
}
