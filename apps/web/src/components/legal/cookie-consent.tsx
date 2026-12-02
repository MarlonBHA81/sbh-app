"use client";

import Link from "next/link";

import { Button } from "@/components/ui/button";
import * as api from "@/lib/api/client";
import { useConsentStore } from "@/lib/stores/consent-store";

/**
 * Cookie consent banner (GDPR/POPIA). Shows until the visitor accepts or
 * rejects non-essential cookies. Strictly-necessary cookies are unaffected.
 * Rendered globally; self-hides once a choice is stored.
 */
export function CookieConsent() {
  const choice = useConsentStore((s) => s.choice);
  const hydrated = useConsentStore((s) => s.hydrated);
  const setChoice = useConsentStore((s) => s.setChoice);

  // Store the choice locally (gates cookies immediately) and, for a signed-in
  // user, persist an auditable server-side record (POPIA). The POST is
  // best-effort: it 401s silently for anonymous visitors, who are covered by
  // the local choice until they authenticate.
  const record = (value: "accepted" | "rejected") => {
    setChoice(value);
    api.post("/api/v1/me/consent", { choice: value }).catch(() => {});
  };

  // Wait for the persisted choice to hydrate to avoid an SSR/first-paint flash.
  if (!hydrated || choice !== null) return null;

  return (
    <div
      role="dialog"
      aria-label="Cookie consent"
      className="fixed inset-x-3 bottom-[calc(0.75rem+env(safe-area-inset-bottom))] z-50 mx-auto max-w-xl rounded-(--radius-card) border border-warmgray bg-card p-3 shadow-lg md:bottom-3 md:p-4"
    >
      {/* Phones: one short line so the notice doesn't bury the first screen. */}
      <p className="text-[13px] leading-snug text-text-primary md:hidden">
        We use essential cookies to keep you signed in; optional ones only with
        your consent.{" "}
        <Link href="/legal/cookies" className="text-teal-text underline">
          Cookie Policy
        </Link>
      </p>
      <p className="hidden text-sm leading-relaxed text-text-primary md:block">
        We use strictly-necessary cookies to keep you signed in, and — only with
        your consent — optional cookies to remember preferences and improve SBH.
        See our{" "}
        <Link href="/legal/cookies" className="text-teal-text hover:underline">
          Cookie Policy
        </Link>
        .
      </p>
      <div className="mt-2 flex gap-2 md:mt-3 md:flex-wrap">
        <Button className="h-11 flex-1 md:h-10" onClick={() => record("accepted")}>
          Accept all
        </Button>
        <Button
          variant="outline"
          className="h-11 flex-1 md:h-10"
          onClick={() => record("rejected")}
        >
          <span className="md:hidden">Essential only</span>
          <span className="hidden md:inline">Reject non-essential</span>
        </Button>
      </div>
    </div>
  );
}
