"use client";

import { Megaphone, X } from "lucide-react";
import { useEffect, useState } from "react";

import * as api from "@/lib/api/client";
import type { AppStatus } from "@/lib/api/types";

const DISMISS_KEY = "sbh.maintenanceDismissed";

function dismissedMessage(): string | null {
  if (typeof window === "undefined") return null;
  try {
    return window.sessionStorage.getItem(DISMISS_KEY);
  } catch {
    return null;
  }
}

/**
 * Fetches the public /status endpoint on mount (fail-silent) and shows a
 * dismissible banner while an admin announcement / maintenance message is set.
 * Solid brand plum with white text (AAA contrast in light and dark mode) so
 * it stands out from the teal used for regular actions. Dismissal is
 * remembered for the browsing session (keyed on the message text, so a new
 * message re-surfaces).
 */
export function MaintenanceBanner() {
  const [message, setMessage] = useState<string | null>(null);
  const [dismissed, setDismissed] = useState(true);

  useEffect(() => {
    let cancelled = false;
    api
      .get<AppStatus | { data: AppStatus }>("/api/v1/status")
      .then((res) => {
        if (cancelled) return;
        // The endpoint returns the status object unwrapped; accept a
        // `{ data }` envelope too so a future resource wrapper can't
        // silently hide announcements again.
        const status = "data" in res ? res.data : res;
        const next = status.maintenance_message?.trim() || null;
        setMessage(next);
        setDismissed(next != null && dismissedMessage() === next);
      })
      .catch(() => {
        // Fail silent — the banner is non-essential.
      });
    return () => {
      cancelled = true;
    };
  }, []);

  function dismiss() {
    setDismissed(true);
    try {
      if (message) window.sessionStorage.setItem(DISMISS_KEY, message);
    } catch {
      // Storage unavailable — non-fatal.
    }
  }

  if (!message || dismissed) return null;

  return (
    <div
      role="status"
      className="flex items-start gap-3 bg-plum px-4 py-3 text-white shadow-sm"
    >
      <Megaphone className="mt-0.5 size-4 shrink-0" aria-hidden />
      <p className="min-w-0 flex-1 text-sm font-medium">{message}</p>
      <button
        type="button"
        aria-label="Dismiss"
        onClick={dismiss}
        className="-my-2 -mr-2 grid size-10 shrink-0 place-items-center rounded-full transition-colors hover:bg-white/15 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"
      >
        <X className="size-4" aria-hidden />
      </button>
    </div>
  );
}
