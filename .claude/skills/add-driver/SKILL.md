---
name: add-driver
description: Add a config-driven service with a Null (no-op) and a real implementation, bound by config. Use when integrating an external capability (SMS, virus scan, verification, payments, AI) that must be swappable and safe-by-default when unconfigured. Follows the project's contract + Null/real + AppServiceProvider binding pattern.
---

# Add a swappable driver

The project integrates external capabilities behind a **contract**, with a
**Null implementation** (safe no-op used when nothing is configured) and a **real
driver**, selected by config and bound in `AppServiceProvider`. This keeps the
app bootable with zero third-party keys and makes drivers testable.

Reference examples already in the codebase: the virus scanner
(`VirusScanner` / `NullVirusScanner` / `ClamAvScanner`) and CIPC verification
(`CipcVerifier` / `NullCipcVerifier` / `HttpCipcVerifier` / `CipcApiVerifier`).

## 1. Contract — `app/Contracts/<Name>.php`
A small interface describing the capability and a result value object
(`app/Support/<Name>Result.php` or similar) so callers never touch a vendor SDK.

## 2. Implementations — `app/Services/<Area>/`
- `Null<Name>` — returns a safe, inert result (e.g. "not scanned", "unavailable").
  This is the **default** so an unconfigured deploy still works.
- `<Real><Name>` — the live integration. Read credentials from `config/services.php`
  (never `env()` directly outside config). Handle auth failure → degrade to an
  "unavailable" result, don't throw into the request path.

## 3. Config + binding
- Add the block to `config/services.php` (keys, base URL, timeouts).
- Bind in `AppServiceProvider::register()` by a config switch:
  ```php
  $this->app->singleton(<Name>::class, fn () =>
      config('services.<name>.driver') === 'real'
          ? new <Real><Name>((array) config('services.<name>'))
          : new Null<Name>());
  ```
- Document the env vars in `.env.prod.example`.

## 4. Tests
Pest feature tests with `Http::fake()` (or a fake implementation) covering:
verified/success, not-found/empty, and unavailable/unauthorized paths. Give
Pest helper functions **unique names** per file — global helpers collide across
test files and fatal with "cannot redeclare".

## 5. Wire callers
Type-hint the **contract** in controllers/services; the container injects the
bound implementation. Never new-up the real driver directly.
