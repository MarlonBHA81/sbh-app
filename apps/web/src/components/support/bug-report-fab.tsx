"use client";

import { Bug } from "lucide-react";
import { useState } from "react";

import { BugReportDialog } from "@/components/support/bug-report-dialog";
import { Button } from "@/components/ui/button";

/**
 * Always-visible "report a bug" button (like Claude Code's), floating in the
 * app shell so a member can flag a problem from any screen. Opens the existing
 * BugReportDialog, which captures page/context automatically.
 *
 * Desktop only (bottom-right). On phones the floating chrome is reserved for
 * the bottom nav; "Report a bug" lives in the account menu (avatar) instead.
 */
export function BugReportFab() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button
        type="button"
        size="icon"
        variant="outline"
        aria-label="Report a bug"
        title="Report a bug"
        onClick={() => setOpen(true)}
        className="fixed right-5 bottom-5 z-40 hidden size-11 rounded-full bg-card text-muted-foreground shadow-lg md:inline-flex"
      >
        <Bug className="size-5" aria-hidden />
      </Button>
      <BugReportDialog open={open} onOpenChange={setOpen} />
    </>
  );
}
