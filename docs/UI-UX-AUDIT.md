# UI/UX Audit — apps/web

`hallmark audit apps/web` · goal lens: **clean UI · friendly UX · content (image/video/text) as the star · readable & easy to navigate**

This is a **code-level** audit (reading the real components/tokens), not a pixel render. Findings cite `file:line`. Nothing was edited. A live visual pass can follow if a preview is stood up.

---

## Verdict first

The design system is **genuinely good** — this is not AI-slop, and most of it should be left alone. The gap between where it is and "content is the star" is not polish; it's **density and chrome**. The UI is well-crafted but *loud*: it surrounds every piece of content with a lot of competing interface. The highest-leverage work is **subtraction**, not addition.

### Keep (do not touch — these are strengths)
- **Media handling is excellent.** Reserved aspect ratios = zero layout shift (`image-post.tsx:77`, `video-post.tsx:34`), lazy loading, low-data mode, tap-to-play video (never autoplays), broken-image fallback (`media-image.tsx`), load-full-res-on-demand.
- **Tokens are disciplined & accessible.** AA-checked contrast with documented ratios, dark mode that swaps semantics only, named motion/easing/duration tokens, full `prefers-reduced-motion` coverage (`design-tokens.css`, `globals.css`).
- **Typography pairing is sound** — Poppins headings / Mulish body / Geist Mono (`globals.css:153`). Friendly, not a slop tell.
- **Responsive split is clean** — mobile top-bar/bottom-nav vs desktop sidebar, `overflow-x: clip` guard.

---

## Findings

### Major (real inconsistency / works against a core goal)

**M1 · Chrome out-shouts content** — `post-card.tsx` (header + action row)
Every post is wrapped in heavy chrome: avatar + name + verified tick + type badge + timestamp + topic chips + overflow menu *above*, and a vote pill + like + comment + repost + share row *below* (`post-card.tsx:73–120` is just the vote pair). The content — the thing the user came for — is the least visually dominant element in its own card.
**Fix:** demote the action row to muted, icon-only controls that gain weight on hover/focus; drop the persistent type badge except for genuinely ambiguous types; lighten dividers. Let media/text own the card.

**M2 · Home is "card soup"** — `src/components/home/` (~10 stacked cards)
`daily-brief`, `daily-challenge`, `connections`, `recent-wins`, `todays-lesson`, `todays-opportunities`, `hero-prompt`, `onboarding-checklist`, `quick-access`, `composer-bar` all render as equal-weight rounded cards. No focal point — the eye has nowhere to land, which is the opposite of "clean and easy to read."
**Fix:** one primary focal element (the brief or the composer), everything else compact/collapsible/rotating. Establish a clear 1-primary / N-secondary hierarchy instead of a vertical stack of peers.

**M3 · Primary navigation differs by platform** — `bottom-nav.tsx:26–32` vs `nav-items.ts:10`
Mobile bottom nav = **Home · Feeds · Events · Profile** (+ compose FAB). Desktop sidebar (`NAV_ITEMS`) = **Home · Discover · Notifications · Messages**. Only Home and Profile are shared. A user moving between phone and desktop gets a different mental model of "where things live."
**Fix:** reconcile the primary destination set across both shells (pick the 4–5 that matter, use them everywhere). Secondary destinations move to a consistent "More/Discover" grouping.

**M4 · Breadth without surfaced hierarchy** — ~50 routes, 4-item primary nav
Discover, Explore, Feeds, Map, Mentors, Courses, Masterclasses, Shop, Wellness, Wins, Leaderboard, Insights, Questions, Resources… lots of surface, discoverable mostly via `quick-access` tiles. Navigation leans on a tile grid rather than a legible IA.
**Fix:** define a **primary 4–5 / secondary grouped / tertiary in-context** tier. Ties directly to the earlier feature-flag question — when features are off, their nav entries and tiles should disappear, not sit dead.

### Minor (taste / readability nudges)

**m5 · Body text is 15px** — `post-body.tsx:24` (`text-[15px]`)
For a content-forward app, 16px is the comfortable reading floor. Bump body/post text to 16px and cap long text posts to a ~66ch measure so paragraphs don't run edge-to-edge.

**m6 · Links, mentions, hashtags all share one color** — `post-body.tsx:35,46,55` (all `text-primary` slate)
In a content-forward view, real links should *pop* with the teal accent rather than the slate used for everything. Differentiate affordances.

**m7 · Hashtags look clickable but aren't** — `post-body.tsx:53–58`
Styled `font-medium text-primary` (same as links) but render as inert `<span>`. False affordance. Either link them or reduce their visual weight until hashtag pages exist.

**m8 · Video letterboxes vertical clips** — `video-post.tsx:34` (fixed `16/9` + `object-contain`)
Portrait video gets pillarboxed. Single images already respect their real ratio (`image-post.tsx:79`); do the same for video using `media.width/height` so vertical content fills the frame and "pops."

**m9 · Multi-image grid forces 16/9** — `image-post.tsx:81`
Fine for most, but tall images in a 2-up get center-cropped hard. Consider ratio-aware heights for 2-image posts.

**m10 · Type badges are always-on chrome** — `post-card.tsx` (`TYPE_BADGES`)
A badge on every card is visual noise. Reserve for types a reader can't infer from the content itself.

---

## Suggested updates — mapped to your four goals, prioritized

**Goal: content is the star**
- **P1** — Lighten post-card chrome (M1): muted icon-only actions, hover/focus reveal, demote badges. Biggest single lever.
- **P1** — Ratio-aware video + larger body text (m8, m5): media fills its natural frame; text is comfortable to read.
- **P2** — Accent real links in teal (m6): content links pop without adding weight.

**Goal: clean, easy-to-read UI**
- **P1** — Break up Home card-soup (M2): one focal element, the rest compact. This is what will *feel* like "clean."
- **P2** — Tighten vertical rhythm: consistent section spacing, fewer border/shadow layers stacked together.

**Goal: easy to navigate**
- **P1** — Unify primary navigation across mobile & desktop (M3).
- **P2** — Define the nav hierarchy tiers and make feature-flagged items appear/disappear cleanly (M4).

**Goal: friendly UX**
- **P3** — Audit the eight interaction states on primary controls (already strong; verify buttons/inputs across hover/focus/active/disabled/loading/error/success).
- **P3** — Fix false affordances (m7) so nothing looks tappable that isn't.

---

## Count

**0 critical · 4 major · 6 minor**

Zero critical is the honest result: nothing here ships as slop. The work is refinement toward content-forwardness, not a rebuild. The system's bones are good — the win is taking interface *away* so the content can be the star.

---

### Next step options
1. **`hallmark redesign` the post card** (M1) — the highest-leverage single component, in place, preserving routes and behavior.
2. **`hallmark redesign` the Home screen** (M2) — establish the focal hierarchy.
3. **Reconcile navigation** (M3/M4) — a focused IA pass across both shells.
