"use client";

import { ArrowLeft, Bell, MessageCircle } from "lucide-react";
import { useRouter } from "next/navigation";
import { useTranslations } from "next-intl";

import { HeaderIconButton } from "@/components/home/home-header";
import { useMessagesStore } from "@/lib/stores/messages-store";
import { useNotificationsStore } from "@/lib/stores/notifications-store";

/**
 * Reskin screen header: centered 18px Poppins SemiBold title between two
 * 40px circular buttons. The left one is Back on pushed screens; on bottom-nav
 * tabs (`back={false}`) there is nothing to go back to, so it becomes the
 * Messages shortcut with an unread dot. The right slot defaults to the bell.
 */
export function ScreenHeader({
  title,
  right,
  back = true,
}: {
  title: string;
  right?: React.ReactNode;
  /** False on bottom-nav tab roots: shows Messages instead of Back. */
  back?: boolean;
}) {
  const router = useRouter();
  const tn = useTranslations("nav");
  const unread = useNotificationsStore((s) => s.unreadCount);
  const unreadMessages = useMessagesStore((s) => s.unreadTotal);

  return (
    <div className="relative flex items-center justify-between gap-3">
      {back ? (
        <HeaderIconButton label="Back" onClick={() => router.back()}>
          <ArrowLeft className="size-5" aria-hidden />
        </HeaderIconButton>
      ) : (
        <HeaderIconButton
          label={tn("messages")}
          href="/messages"
          showDot={unreadMessages > 0}
        >
          <MessageCircle className="size-5" aria-hidden />
        </HeaderIconButton>
      )}
      <h1 className="absolute inset-x-12 text-center font-heading text-lg font-semibold text-text-primary">
        <span className="mx-auto block truncate">{title}</span>
      </h1>
      {right ?? (
        <HeaderIconButton
          label={tn("notifications")}
          href="/notifications"
          showDot={unread > 0}
        >
          <Bell className="size-5" aria-hidden />
        </HeaderIconButton>
      )}
    </div>
  );
}
