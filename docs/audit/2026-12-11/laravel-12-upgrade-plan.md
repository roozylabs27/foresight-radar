# Laravel 11 → 12 upgrade plan

2026-12-11. Status: **done** on branch `chore/laravel-12` (see Outcome at the end).

## Why

`composer audit` in CI fails on 31 `laravel/framework` advisories. Laravel 11 gets no patches for them; every fix is in 12.6x–12.77 or 13.x. The five advisories already ignored in `composer.json` (`audit.ignore`, `known-risks.md` R-08) are fixed in 12.60–12.71 too.

The most relevant to this app:

| Advisory | Why it matters here |
|---|---|
| X-Forwarded-Prefix not validated (PKSA-wc5q-4dzj-9kcd, PKSA-3hwq-8887-7jyg, PKSA-xdzw-wz88-g4fr) | `bootstrap/app.php` trusts every proxy (`trustProxies(at: '*')`) |
| Mass-assignment guard bypass (PKSA-qvhs-ry2j-51w5) | Models use `$fillable` |
| Validation bypasses: `in`, `exists`, `distinct`, nested `sometimes`, empty keys | Every form request |
| `Rule::exists()` / `Rule::unique()` `where()` values interpreted (PKSA-sr9t-nhyt-2gqs) | `TenantRule::exists()` builds on `Rule::exists()` |
| Temporary signed URL expiry bypass (PKSA-ttj4-387d-f4dg, PKSA-z7tc-rpn4-1cc2) | Invitations and email verification use signed routes |
| SQL injection in the Postgres grammar (PKSA-gzfy-jkc7-87gz) | Only if the app moves to Postgres; the email and `whereLike` work prepares for that |

## Target

**Laravel 12.77** (or the latest 12.x when the work starts). A dry run in a copy of the project resolves cleanly:

| Package | Now | After |
|---|---|---|
| laravel/framework | 11.57.0 | 12.77.0 |
| larastan/larastan (phpstan) | 2.11 (1.12) | 3.16 (2.4) |
| phpunit/phpunit | 10.5 | 11.x (decision 1) |
| nunomaduro/collision | 8.5 | 8.9 |
| laravel/sanctum | 4.x | 4.3.3, no change needed |
| spatie/laravel-permission | 6.x | 6.25, no change needed |
| inertiajs/inertia-laravel | 2.0.28 | unchanged |
| tightenco/ziggy | 2.x | 2.3, no change needed |
| anthropic-ai/sdk | 0.59 | unchanged |

Laravel 13 does not resolve yet: `laravel/tinker` 2.11 supports only up to 12. 13 can be a later step.

## Breaking changes in the official guide, checked against the code

Source: `laravel/docs` 12.x `upgrade.md`.

| Change | Impact here | How it was checked |
|---|---|---|
| `HasUuids` now produces UUIDv7 | None | No model uses `HasUuids`; UUIDs come from `Str::uuid()` in model events |
| Carbon 3 required | None | Already on Carbon 3.15 |
| `image` rule rejects SVG | None | No `image` rule in `app/` |
| Default `local` disk root moves to `storage/app/private` | None | `config/filesystems.php` sets `root => storage_path('app')` explicitly |
| `Schema::getTables()` and friends include all schemas | None | Not used |
| `mergeIfMissing()` dot notation | None | Not used |
| `Concurrency::run` keys | None | Not used |
| Duplicate route names: uncached routing now matches the first | None | `route:list` has 208 routes and no duplicate names |
| Container respects class property defaults | Unknown | Can't be found with grep; covered by the PHPUnit and e2e runs |
| `DatabaseTokenRepository`, `Blueprint`, `Grammar` constructors | None | Not instantiated in `app/` |

The guide also suggests comparing the `laravel/laravel` skeleton (11.x...12.x) for config changes. That step is part of the work, not this plan.

## Work, in order (one PR from `development`)

1. **Branch** off `development` (for example `chore/laravel-12`).
2. **composer.json**: set `laravel/framework` to `^12.0`, `larastan/larastan` to `^3.0`, `phpunit/phpunit` per decision 1, and `nunomaduro/collision` to `^8.6`. Run `composer update -W` inside `laravel_app` **as root** (`docker exec -u root`): the vendor files are owned by root in the container, and running as `www-data` left vendor half-installed on 2026-12-11.
3. **Remove the five `audit.ignore` entries** in `composer.json` that 12.x fixes, and update `known-risks.md` R-08. `composer audit` should then report 0.
4. **Larastan 3 / PHPStan 2**: regenerate or trim `phpstan-baseline.neon` (696 lines today). Fix new real findings instead of baselining them where that's cheap.
5. **PHPUnit**: three security test files still use doc-comment annotations (`LlmCredentialSafetyTest`, `OutboundRequestGuardTest`, `UserManagementTenantTest`). PHPUnit 11 deprecates them and 12 removes them, so move them to attributes (`#[Test]`, `#[DataProvider]`).
6. **Skeleton diff**: compare `config/*.php` and `bootstrap/app.php` with laravel/laravel 12.x and apply only what's relevant.
7. **Verify**: `composer verify` (full suite, about 20 minutes, under the new 3600 s limit), `npm run build`, `bash scripts/e2e/run.sh` (32 specs), a manual browser pass over login, invitations, signals ingestion and the nine scenario-planning steps, and `composer audit` with 0 advisories.
8. **Record** in `PROGRESS.md` and `feature_list.json`; open the PR to `main`.

## Decisions needed before starting

1. **PHPUnit 11 or 12?** The official guide asks for `^11.0`; the dry run picked 12.5. My recommendation is 11, to keep this PR to the framework change. 12 can follow on its own.
2. **Interim measure until the upgrade ships:** should the production nginx strip the `X-Forwarded-Prefix` header? That would close the three proxy-header advisories now. It needs a change on the VPS, outside this repository.
3. **CI until then:** `composer audit` blocks every PR, including the open one from `development`. Either the upgrade lands first, or the 31 advisories are temporarily added to `audit.ignore` with a pointer to this plan. The second option is a security exception and needs the owner's approval.

## Rollback

Same as any deploy: `docs/guidelines/deployment-and-rollback.md`. The upgrade has no migration, so a rollback means redeploying the previous commit.

## Outcome (2026-12-11)

- Laravel 12.77.0, Larastan 3.16 (PHPStan 2.4), PHPUnit 11.5.58, Collision 8.9. Decision 1: PHPUnit 11. Decisions 2 and 3 were not needed for this branch.
- `composer audit`: no advisories; the `audit.ignore` list is removed and R-08 is closed in `known-risks.md`.
- Larastan 3: 138 relation methods got `@return Relation<Related, $this>` generics (625 findings down to 50). The remaining 50 are new PHPStan 2 rules (34 unnecessary nullsafe accesses on the left of `??`, `method_exists` on `User`, Spatie and callback typing) and went into the regenerated baseline (250 entries).
- PHPUnit: two `@dataProvider` annotations moved to `#[DataProvider]`.
- Skeleton diff (laravel/laravel 11.x...12.x): no change needed. The cache and Redis prefix defaults were deliberately not adopted, because they would invalidate existing cache keys; logging still reads both `with` and `handler_with`.
- Verification: `composer verify` exit 0 (Pint 516 files, Larastan no errors, PHPUnit 792 passed / 8798 assertions, 1650 s in total), `npm run build` passed, `scripts/e2e/run.sh` 32 passed, plus a signed-in browser check on the dev stack (dashboard, radar, signals and driving-force search, members search, scenario-planning exercise).
