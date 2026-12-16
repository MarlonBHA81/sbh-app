---
name: add-feature-flag
description: Add a super-admin-togglable feature flag end to end. Use when asked to put a feature behind a flag, make something toggleable from the admin panel, or gate a route/page by feature. Wires the registry, server gate, route middleware, and web client in one pass.
---

# Add a feature flag

Flags are config-driven: a registry in `config/features.php`, resolved by
`App\Support\Features` (which overlays `Setting` overrides on the defaults),
surfaced to the web client via `/api/v1/me`, and toggled from the Filament
"Feature flags" admin page. Do all four steps or the flag is half-wired.

## 1. Register it — `apps/api/config/features.php`
Add an entry under `flags` (pick an existing `group` or a new one):
```php
'<key>' => [
    'label' => 'Human Name',
    'description' => 'One line shown on the admin Feature flags page.',
    'default' => true,            // state when no admin override is set
    'group' => 'Home & content',  // layout grouping on the admin page
],
```

## 2. Gate the server
- In code: `App\Support\Features::enabled('<key>')`.
- On routes: apply the `feature:<key>` middleware (`EnsureFeatureEnabled`,
  returns **404** when off) in `apps/api/routes/api_v1.php`:
  ```php
  Route::middleware('feature:<key>')->group(function () { /* ... */ });
  ```

## 3. Gate the web client
- `useFeature('<key>')` from the features map (hydrated from `/api/v1/me`).
- Wrap a whole page/section in `FeatureGate` (`apps/web/src/components/shell/feature-gate.tsx`).
- Hide nav entries in `sidebar-nav.tsx` / tile grids by the same flag.

## 4. Verify
- API: a Pest test asserting the route 404s when the flag is off, 200 when on.
- Web: `pnpm --filter web lint && tsc && build` green.
- Toggle it in the admin panel and confirm the client reacts after a `/me` refresh.

## Gotchas
- Gate the **feature's own** routes/tiles, not a shared hub page (over-gating a
  general screen on a narrow flag breaks navigation).
- Default `true` ships the feature on; default `false` ships it hidden until an
  admin enables it.
