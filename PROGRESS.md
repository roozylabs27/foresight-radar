# Project Progress — Foresight Radar

## Current Verified State (updated 2026-11-14, session 101)

- **Repository:** `https://github.com/roozylabs27/foresight-radar`
- **Current branch:** `development`
- **Last commit:** `1908f68`, pushed to `development`: Phase 5 groups 2–3 and the CI-gated deploy. `7b9b75c` holds group 1 and the audit docs.
- **Production runs `7b9b75c`:** the old workflow deployed that `development` push. This was confirmed from the production bundle. `1908f68` did not deploy, because it carries the new workflow. The server's working copy is on `development`.
- **Uncommitted:** the Phase 6 docs (the checklist, report §8, backlog, this file).
- **Verification on the working tree (2026-11-12, Phase 6):**
  - Pint and Larastan L5 (whole code base) pass.
  - PHPUnit **628 passed** (7,581 assertions, 1,288 s).
  - ESLint 0 errors / 57 warnings; `npm run build` passes; npm audit 0 critical (4 moderate, 6 high).
  - Local MySQL: three parallel G1 confirms log one decision.
  - Dev DB has 38 users.
- **Readiness decision:** **CONDITIONALLY READY** (`docs/audit/production-readiness-checklist.md` §6).
- **Conditions before the first organisation:**
  1. Merge `development` to `main`, and let the new CI-gated deploy run (the first PRD-01 dry run); check `~/foresight-backups`.
  2. Validate live AI on production (Gemini was overloaded on 2026-11-12).
  3. Deploy the log rotation and the `ops:failed-jobs` alert (done in code, session 93), and set `OPS_ALERT_EMAIL`.
  4. Remove the "[QA PROD]" and "[SMOKE TEST]" test data.
- **Before more organisations:** enforce the CSP (report-only since session 93), cross-organisation checks on production, a staging server.
- **Current blocker:** none. The user reviews and commits.
- **Known issues:**
  - The ESLint warnings are debt.
  - No browser e2e for the exercise pages (AUD-19).
  - `composer verify` hits Composer's 1,200 s process timeout on this host; run `php artisan test` directly.
- **Highest-priority next task:** merge PR #27 and the session 101 closure work, let CI (with browser E2E) and the gated deploy run, then the VPS owner runs `docs/production-readiness/vps-owner-handoff.md` blocks 1-7. Release gate: NO-GO until that evidence exists (session 101).

---

## Completed

- [x] **Enhance AuthSplitLayout Visual Depth & Light/Dark Theme Adaptation (2026-10-26)**
  - **User Request:** "@[c:\laragon\www\foresight-radar\resources\js\Components\auth\AuthSplitLayout.jsx] bg-night bisa ditambahkan something biar tidak flat warna saja, dan sesuaikan untuk dark dan light theme"
  - **Implementation Details:**
    1. **Architectural Polar Radar Backdrop (`HorizonRadarBackdrop` in [`AuthSplitLayout.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Components/auth/AuthSplitLayout.jsx)):**
       - Replaced the flat solid `bg-night` surface with a multi-layered domain-authentic Horizon Scanning Radar composition:
         - Subtle radial illumination (`bg-primary/12`, `bg-scan/12`) and a radial-masked technical coordinate grid.
         - Precision SVG polar radar (`600x600` viewBox) with concentric Horizon 1 / Horizon 2 / Horizon 3 rings, orthogonal & diagonal polar axes, a 45° radar sweep sector + sweep vector line, and plotted foresight signal nodes across horizons.
         - Added Horizon Telemetry pills (`H1 Short Term`, `H2 Mid Term`, `H3 Long Term`) above the carousel.
    2. **Light & Dark Theme Adaptation ([`AuthSplitLayout.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Components/auth/AuthSplitLayout.jsx) & [`AuthCarousel.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Components/auth/AuthCarousel.jsx)):**
       - **Light Theme:** Uses a soft horizon gradient (`from-[#eef4fc] via-[#e5effb] to-[#d8e6f8]`), crisp navy typography (`text-foreground` / `text-muted-foreground`), cobalt/teal radar rings (`text-primary/25`), and `bg-primary` active carousel indicator.
       - **Dark Theme:** Uses deep midnight radar gradient (`dark:bg-night dark:from-[#071326] dark:via-[#050b16] dark:to-[#0a1b34]`), ice-white typography (`dark:text-on-night`), cyan scan radar rings (`dark:text-scan/25`), and `dark:bg-scan` active carousel indicator.
  - **Verification Evidence:**
    - `npm run build`: PASS (`built in 44.10s`, 0 errors).
    - Chrome DevTools MCP (`http://127.0.0.1:8080/login`): Verified both Light Mode and Dark Mode rendering via `ThemeToggle` switch and screenshots.

- [x] **Standardize Invite Member Modal & Organization Settings Form Architecture (2026-10-26)**
  - **User Request:** "button kirim undangan dan batal mepet adjust jarak, dan select belum pakai @[resources/js/Components/ui/select.jsx] dan check kenapa form ini berbeda dari form di page lain, belum ada form required asteriks"
  - **Root Cause Analysis:**
    1. **Button Spacing:** `Members.jsx` used `<DialogFooter className="gap-2 sm:gap-0">`, where `sm:gap-0` removed the `8px` (`gap-2`) gap between "Batal" and "Kirim Undangan" on desktop screens.
    2. **Dropdown Component:** `Members.jsx` used a raw native HTML `<select>` element instead of Radix/shadcn `<Select>`, `<SelectTrigger>`, `<SelectValue>`, `<SelectContent position="popper">`, `<SelectItem>` from [`resources/js/Components/ui/select.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Components/ui/select.jsx).
    3. **Form Architecture & Required Asterisk (`*`):** Other forms across the application (`UserManagement/User/Form.jsx`, `DrivingForce/Form.jsx`, `Profile/Partials/*.jsx`) use [`FormDialog.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Components/FormDialog.jsx), [`FormField.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Components/FormField.jsx) + `fieldControlProps`, and `useDialogForm` (`react-hook-form` + `zod`). `FormField` automatically renders `<span aria-hidden="true" className="-ml-1 text-destructive">*</span>` when `required={true}` (default), whereas `Members.jsx` and `Organization.jsx` used raw `<Label>` tags without `FormField`.
  - **Implementation Details:**
    1. Refactored [`Members.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/Members.jsx) Invite Member modal to use `<FormDialog>`, `<FormField>`, `fieldControlProps`, `useDialogForm` (`zod` + `Controller`), and `<Select>` from `resources/js/Components/ui/select.jsx`.
       - `Alamat Surel (Email)` (`required={true}` -> red `*` asterisk).
       - `Nama Lengkap` (`required={false}` -> optional, no asterisk).
       - `Peran Akses` (`required={true}` -> red `*` asterisk + Radix `<Select>`).
       - `<FormDialog>` footer restores `gap-2` (`8px`) spacing between "Batal" and "Kirim Undangan".
    2. Refactored [`Organization.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/Organization.jsx) to use `<FormField>` with `required={true}` on `Nama Organisasi / Perusahaan` (red `*` asterisk) and `required={false}` on `Domain Email Resmi` and `URL Workspace Slug`.
    3. Updated [`UserSeeder.php`](file:///c:/laragon/www/foresight-radar/database/seeders/UserSeeder.php) to ensure `default-org` tenant is created and assigned to seeded users on fresh database seeds.
  - **Verification Evidence:**
    - `npm run build`: PASS (`built in 3m 7s`, 0 errors).
    - `docker exec laravel_app php artisan test tests/Feature/Settings/TenantManagementTest.php tests/Feature/Settings/MembersUiContractTest.php tests/Feature/Settings/TenantInvitationLifecycleTest.php`: PASS (27 passed, 231 assertions).
    - `docker exec laravel_app ./vendor/bin/pint --test`: PASS (292 files, 0 issues).
    - Chrome DevTools MCP (`http://127.0.0.1:8080/settings/members` & `/settings/organization`): Verified `gapBetweenButtonsPx: 8`, `hasShadcnSelectTrigger: true`, `hasRequiredAsterisk: true` on `Alamat Surel (Email)*`, `Peran Akses*`, and `Nama Organisasi / Perusahaan*`, and 0 console errors.

- [x] **Standard DataTable in Member Management & Unified Settings Sidebar in Profile (2026-10-25)**
  - **User Request:** "component tablenya samakan dengan page lain yang di http://127.0.0.1:8080/settings/members dan page http://127.0.0.1:8080/profile ikuti sample yg lain seperti /settings/llm /settings/organizations belum ada sidebarnya"
  - **Implementation Details:**
    1. **Standardized Member DataTable ([`Members.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/Members.jsx)):**
       - Replaced raw HTML table with platform standard `<DataTable>` from [`resources/js/Components/DataTable.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Components/DataTable.jsx).
       - Integrated standard [`SearchInput`](file:///c:/laragon/www/foresight-radar/resources/js/Components/SearchInput.jsx) with Enter/clear debounce matching `DrivingForce` and `Signals` pages.
       - Wired TanStack table pagination state (`pageIndex`, `pageSize`, `rowCount`) directly with Inertia server-side navigation and page size selection (`[10, 20, 50]`).
       - Converted pending invitations list to standard `<DataTable>` with unified typography and actions.
    2. **Unified Settings Sidebar in Profile ([`Profile/Edit.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Profile/Edit.jsx)):**
       - Migrated `/profile` from standalone `AuthenticatedLayout` to [`SettingsLayout.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Layouts/SettingsLayout.jsx) with `activeTab="profile"`.
       - Structured layout with executive Profile Overview banner (user initials avatar, name, email, role badge, organization badge) followed by modular cards: Profile Information, Password Security, and Account Danger Zone.
       - Seamless navigation between `Mesin AI`, `Organisasi & Workspace`, `Anggota & Undangan Tim`, and `Profil & Akun`.
    3. **Automated Quality Verification:**
       - PHPUnit: 9/9 tests in `TenantManagementTest.php` passing cleanly.
       - PHPUnit: 5/5 tests in `ProfileTest.php` passing cleanly.
       - Frontend Build: `npm run build` compiled without errors.
       - Chrome DevTools MCP: verified live DOM on `/settings/members` (standard DataTable, rows=10, pagination controls) and `/profile` (`hasSettingsSidebar: true`, active sidebar item). 0 console errors.

- [x] **Member Table Pagination & Removal of Redundant Global User Management (2026-10-25)**
  - **User Request:** "berarti tidak perlu ada user management lagi, dan buat pagination untuk data http://127.0.0.1:8080/settings/members"
  - **Implementation Details:**
    1. **Removal of Redundant Global User Management from Navigation:**
       - Removed `{ key: "user_management" }` from [`resources/js/Layouts/AuthenticatedLayout.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Layouts/AuthenticatedLayout.jsx), completely removing the legacy global user management menu from the application sidebar.
       - Centralized team and user governance within tenant-scoped [`/settings/members`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/Members.jsx).
    2. **Robust Backend Pagination & Search Filtering:**
       - Updated [`TenantMemberController.php`](file:///c:/laragon/www/foresight-radar/app/Http/Controllers/Settings/TenantMemberController.php) to support `search`, `per_page` (10, 20, 50), and page navigation using Laravel's `LengthAwarePaginator->through()`.
       - Filter members dynamically by name or email within the active tenant workspace.
    3. **Executive Frontend Pagination & Filter Toolbar:**
       - Added live keyword search input with clear button in [`resources/js/Pages/Settings/Members.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/Members.jsx).
       - Added per-page select dropdown (`10 / hal`, `20 / hal`, `50 / hal`).
       - Built accessible pagination footer bar with "Menampilkan X-Y dari Z anggota", previous/next controls, and page indicator.
    4. **Automated Quality Verification:**
       - PHPUnit: 9/9 tests passing in [`tests/Feature/Settings/TenantManagementTest.php`](file:///c:/laragon/www/foresight-radar/tests/Feature/Settings/TenantManagementTest.php) (including `test_user_can_filter_members_by_search_keyword`).
       - Pint: PASS (0 code style errors).
       - Larastan Level 5: `[OK] No errors`.
       - Chrome DevTools MCP: verified live navigation across pages (`?page=2`), search keyword filtering (`?search=Fajar`), and confirmation that "User Management" is absent from sidebar navigation. 0 console errors.

- [x] **Organization Workspace Settings & Team Member Invitation Management (2026-10-25)**
  - **User Request:** "untung setting tenant dimana belum ada ya? dan member2 nya serta buat invitation member"
  - **Implementation Details:**
    1. **Database Foundation (`tenant_invitations` table):**
       - Created [`database/migrations/2026_10_25_000004_create_tenant_invitations_table.php`](file:///c:/laragon/www/foresight-radar/database/migrations/2026_10_25_000004_create_tenant_invitations_table.php) with columns `tenant_id`, `email`, `name`, `role`, `token`, `invited_by`, `expires_at`, `accepted_at`.
       - Created [`app/Models/TenantInvitation.php`](file:///c:/laragon/www/foresight-radar/app/Models/TenantInvitation.php) with `BelongsToTenant` trait and expiration verification methods.
       - Added `invitations()` relation to [`app/Models/Tenant.php`](file:///c:/laragon/www/foresight-radar/app/Models/Tenant.php).
    2. **Backend Controllers & 1-User-1-Tenant Policy:**
       - Created [`OrganizationController.php`](file:///c:/laragon/www/foresight-radar/app/Http/Controllers/Settings/OrganizationController.php): displays organization profile and resource metrics (`members`, `sources`, `signals`, `driving_forces`, `scenarios`), and allows organization admins to update workspace profile.
       - Created [`TenantMemberController.php`](file:///c:/laragon/www/foresight-radar/app/Http/Controllers/Settings/TenantMemberController.php):
         - `index`: lists tenant members with roles and pending invitations.
         - `invite`: enforces `max_users` capacity and strict 1-User-1-Tenant policy (rejects email registered in another tenant), generating invitation token and temporary credentials.
         - `updateRole`: updates member role (`admin`, `bod`).
         - `removeMember`: removes member from tenant (with anti-self-removal check).
         - `cancelInvite`: cancels pending invitation.
    3. **Frontend UI Architecture (React 19 / Inertia 2.0 / Radix UI / Tailwind CSS v4):**
       - Updated [`SettingsLayout.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Layouts/SettingsLayout.jsx) with unified sidebar navigation items (`Mesin AI & Reasoning`, `Organisasi & Workspace`, `Anggota & Undangan Tim`, `Profil & Akun`).
       - Created [`Organization.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/Organization.jsx): executive metrics cards, plan details, and organization profile form.
       - Created [`Members.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/Members.jsx): team member table, Radix `Dialog` invitation modal, role dropdown actions, and pending invitation list.
    4. **Standards & Compliance:**
       - Zero `auth()` helper (strictly `Auth::...`).
       - Zero `SparklesIcon` / Anti-AI Slop (strictly semantic icons: `Building2Icon`, `UsersIcon`, `UserPlusIcon`, `ShieldCheckIcon`).
       - Zero `curl` verification (strictly Chrome DevTools MCP with DOM evaluation and screenshots).
    5. **Automated Quality Verification:**
       - PHPUnit: 8/8 tests passing in [`tests/Feature/Settings/TenantManagementTest.php`](file:///c:/laragon/www/foresight-radar/tests/Feature/Settings/TenantManagementTest.php).
       - Pint: 0 code style errors (`vendor/bin/pint --test`).
       - Larastan Level 5: `[OK] No errors` (`vendor/bin/phpstan analyse --memory-limit=2G`).
       - Chrome DevTools MCP: live DOM inspection and visual screenshot verification on `/settings/organization` and `/settings/members` with 0 console errors.

- [x] **Active AI Provider Prioritization on Settings Page (2026-10-25)**
  - **User Request:** "untuk provider yg aktif urutan pertama http://127.0.0.1:8080/settings/llm"
  - **Implementation Details:**
    1. **Backend Service Sorting ([`UserLlmSettingService.php`](file:///c:/laragon/www/foresight-radar/app/Services/Llm/UserLlmSettingService.php#L125-L135)):**
       - Implemented `usort()` on `$catalog` in `getProvidersCatalog()` to place the provider with `'is_active' => true` at index `0`.
    2. **Frontend Defense-in-Depth ([`LlmSettings.jsx`](file:///c:/laragon/www/foresight-radar/resources/js/Pages/Settings/LlmSettings.jsx#L7-L13)):**
       - Sorted `providers` array in React component so that active provider card is rendered as the first card in the grid.
    3. **Automated Verification:**
       - Added `test_active_provider_is_sorted_first_in_providers_catalog` in [`UserLlmSettingsTest.php`](file:///c:/laragon/www/foresight-radar/tests/Feature/Settings/UserLlmSettingsTest.php).
       - Full 8/8 tests in `UserLlmSettingsTest.php` passing.
       - Production frontend asset build `npm run build` passing.
       - Commit: `2aa1be2` on `feat/multi-tenant-isolation`.

- [x] **Strict Multi-Tenant Architecture & Defensive Scoping Engine (2026-10-25)**
  - **User Request:** "design 1 user belongs to 1 tenant only", "pertimbangkan juga masalah security dan isolation each tenant", "proceed tapi buat branch baru dulu untuk pengerjaan ini jangan di development, kalau sudah selesai dan saya review baru merge ke development".
  - **Feature Overview & Implementation Details:**
    1. **Dedicated Branching:** Created branch `feat/multi-tenant-isolation` branched off clean `development`.
    2. **Database Foundation & Safe Backfill:**
       - Created `tenants` table (`uuid`, `name`, `slug`, `domain`, `status`, `plan`, `max_users`, `storage_quota_mb`, `llm_monthly_token_quota`, `settings`).
       - Added direct `users.tenant_id` foreign key (NULL only for platform superusers/developers).
       - Added `tenant_id` column and composite indexes to all domain tables: `sources`, `signals`, `driving_forces`, `driving_force_ratings`, `driving_force_rating_histories`, `cross_impacts`, `scenarios`, `scenario_quadrants`, `user_llm_settings`.
       - Created `tenant_llm_settings` table for corporate encrypted API keys, model parameters, and token quota tracking.
       - Backfilled existing database records into `Default Organization` (`id = 1`) with zero downtime.
    3. **Defensive Eloquent Scoping & Anti-Tampering Engine:**
       - Created `App\Services\TenantContext` singleton managing active tenant identity with lazy resolution.
       - Created `App\Scopes\TenantScope` global scope automatically applying `WHERE tenant_id = ?`. If an authenticated request lacks tenant context, defensive starvation (`WHERE 0 = 1`) is triggered to prevent cross-tenant data leakage.
       - Created `App\Traits\BelongsToTenant` trait with anti-tampering guards: automatically stamps `tenant_id` on model creation, and rejects attempts to create records with mismatching tenant IDs by throwing `TenantSecurityException`.
    4. **Middleware & Inertia Integration:**
       - Created `App\Http\Middleware\EnforceTenantContext` registered in `bootstrap/app.php` inside the `web` pipeline.
       - Validates active tenant status (suspends blocked accounts with 403 Forbidden).
       - Lazy-shared active tenant information via Inertia closure in `HandleInertiaRequests.php` (`auth.tenant`), ensuring zero query overhead on JSON API data endpoints.
    5. **Background Queue Job Context Preservation:**
       - Updated `ExtractSignals` and `GenerateScenarioNarrative` background jobs to restore and bind `TenantContext` upon execution in queue worker processes.
    6. **Frontend Executive Branding:**
       - Updated `AuthenticatedLayout.jsx` and `UserMenu` to display organization badge with `Building2Icon` next to user profile.
    7. **Automated Security Quality Verification:**
       - Created `tests/Feature/TenantIsolationTest.php` with 6 exhaustive negative isolation and authorization tests.
       - Laravel Pint: 275 files PASS (0 style issues).
       - Larastan Level 5: `[OK] No errors`.
       - Vite Build: `npm run build` completed cleanly in 1m 26s.
       - Commit: `91aed3c` on branch `feat/multi-tenant-isolation`.

- [x] **Signal Knowledge Graph Topology in Visualization Workspace (2026-10-25)**
  - **User Request:** Opsi 2 (Signal Knowledge Graph) — Memetakan kluster ratusan sinyal dari dokumen terhadap Driving Force di menu Visualization.
  - **Feature Overview:**
    1. **Dedicated Menu & Route:** Added `/visualization/knowledge-graph` under VISUALIZATION in the sidebar with `NetworkIcon`.
    2. **Multi-tier Network Assembly (`KnowledgeGraphService.php`):**
       - Queries `Source` (origin hub), `Signal` (satellite evidence), and `DrivingForce` (primary strategic hub).
       - Generates directed edges: `Source -> Signal` (extraction provenance) and `Signal -> DrivingForce` (causal support).
       - Automatically calculates topological degree centrality to scale node radii ($18$ to $36$px).
    3. **Interactive Physics-based Canvas Simulation (`KnowledgeGraph.jsx`):**
       - Custom n-body Coulomb repulsion, Hooke spring attraction, center gravity, and kinetic damping with 60 FPS animation loop.
       - Dimension-based color coding adhering to STEEP-V standards with high contrast.
       - Interactive controls: search box, STEEP-V dimension filter dropdown, review status toggle group (`Semua`, `Accepted`, `Pending`), document origin toggle (`Sertakan Dokumen`), dynamic entity & link counter badge.
       - Pan, zoom, node drag-and-drop, and floating HUD inspector card on node click/hover with link to candidate review queue.
    4. **Automated Test & Code Quality:**
       - Added `tests/Feature/Visualization/KnowledgeGraphTest.php` with 4 test cases verifying authentication, authorization, Inertia rendering, and JSON data schema.
       - Verified in real browser via Chrome DevTools MCP: clean canvas render, inspector HUD functioning, 0 runtime errors.


- [x] **Interactive Causal Loop & System Dynamics Network Graph View in Cross-Impact (2026-10-25)**
  - **Feature Overview:**
    1. **View Toggle in Cross-Impact Panel (`CrossImpact.jsx`):** Allows analysts and executives to seamlessly switch between the traditional **`Matriks` (Grid Table)** and the new **`Network Graph` (Jejaring Sistemik)**.
    2. **High-Performance Interactive SVG Network Graph (`CrossImpactNetworkGraph.jsx`):**
       - **Circular Topology & Node Layout:** Automatically places all APPROVED Driving Forces along a circular coordinate space with dimension-coded borders (`DimensionChip`), central index numbers, and responsive radial labels.
       - **Curved Directed Bézier Edges:** Connects forces based on matrix scores. Bidirectional edges curve independently using perpendicular normal offsets to avoid overlaps.
       - **Polarity & Weight Visualization:** Green/emerald arrows indicate amplifying influence (`+`), red/rose arrows indicate suppressing influence (`−`), with stroke width directly proportional to influence magnitude ($1$ to $3$).
       - **Causal Loop Synchronization:** When a feedback loop (Reinforcing `R` or Balancing `B`) is selected in the lower panel, loop edges glow with pulse animations while non-loop edges dim to 0.08 opacity.
       - **Quick Filters & Edge/Node Inspector:** Top toolbar with quick filters (`Semua`, `Memperkuat +`, `Menekan −`, `Kuat |≥2|`). Hovering or clicking on a Driving Force highlights its inbound/outbound ego network and displays a floating HUD card with Vester active, passive, and net influence metrics.
  - **Verification Evidence:**
    - Chrome DevTools MCP: Navigated to `http://127.0.0.1:8080/visualization/cross-impact`, toggled between `Matriks` and `Network Graph`. Tested node selection on "TKDN Regulation", verified floating HUD card renders with Vester metrics (`Aktif: 4 · Pasif: 0 · Net: +4`), and confirmed visual fidelity without errors.
    - PHPUnit: `tests/Feature/Reasoning/CrossImpactTest.php` 5 passed (58 assertions).
    - Laravel Pint: 260 files passed with 0 style issues.
    - Vite Build: `npm run build` completed cleanly in 42s.


- [x] **Contextual Executive Tooltips Across Signal Ingestion & Review Interface (2026-10-24)**
  - **User Request:** Add tooltips explaining foresight concepts, provenance metrics, and form fields that could confuse users.
  - **Implementation Details:**
    1. **Table Column Headers (`Index.jsx`):**
       - Added `HeaderWithTooltip` component across table headers: `Signal Title & Evidence`, `Taxonomy & Origin`, `Assessment & Confidence`, `Status`, and `Action`.
       - Headers stop propagation when tooltips are interacted with so TanStack sorting triggers aren't accidentally fired.
    2. **Assessment & Confidence Metrics (`Index.jsx`):**
       - **Provider Badge (`ProviderBadge`):** Differentiates between `Aturan` (heuristic offline fallback when AI server is unreachable) and AI engines (`Google Gemini` / `Claude` with model name).
       - **Confidence Score:** Explains 0–100% confidence level based on source text alignment and factual consistency.
       - **Est. Impact & Uncertainty:** Tooltips explain scale 1–10 (1 = minimal impact/predictable, 10 = transformative/highly unpredictable).
    3. **Evidence Verification & Taxonomy (`Index.jsx`):**
       - **Quote Status:** Clarifies "Kutipan terverifikasi" (100% verbatim sentence match in raw document) vs "Kutipan tidak ditemukan".
       - **Taxonomy Chips & Time Horizons:** Explains STEEP-V dimensions and Time Horizons (Short Term < 1 yr, Mid Term 1–3 yrs, Long Term > 3 yrs).
       - **Inspect Modal:** Tooltip on `Content SHA-256 Hash` explaining cryptographic tamper-proof provenance.
    4. **Ingest Form Fields (`IngestForm.jsx`):**
       - Added `LabelWithTooltip` on all 5 form fields: `Document / Article Title`, `Publisher / Source Organization`, `Source URL (Optional)`, `Publication Date`, and `Raw Content / Document Text`.
       - Explains why raw text is required (AI verbatim extraction & SHA-256 fingerprint) while URL is saved strictly as metadata.
  - **Verification Evidence:**
    - Chrome DevTools MCP: Navigated to `http://127.0.0.1:8080/signals`, hovered over table header info icons, badges, and form inputs. Tooltip popovers verified rendering smoothly with high contrast, proper z-index, and clear Indonesian explanations.
    - PHPUnit: `tests/Feature/SignalIngestionTest.php` 14 passed (102 assertions).
    - Laravel Pint: 260 files passed with 0 style issues.
    - Vite Build: `npm run build` succeeded with code 0.


- [x] **Persistence of Floating Ingestion Progress Across Page Refresh and Navigations (2026-10-24)**
  - **Problem Solved:** When a user started signal ingestion and refreshed the browser (or navigated between pages), the bottom-right `FloatingIngestionProgress` widget previously flashed or disappeared because state was held only in transient React memory.
  - **Implementation Details:**
    1. **Dual-Layer Persistence Engine (`IngestionContext.jsx`):**
       - Integrated `localStorage` persistence under `foresight_active_extractions`.
       - On page mount/refresh, `getInitialActiveExtractions()` immediately restores ongoing processes from `localStorage` merged with server props, guaranteeing zero flicker and zero disappearance during browser reload.
       - Added mount & window focus synchronization with `GET /signals/extractions/active` via API to ensure latest backend status.
       - Kept active extractions alive until confirmed completed or explicitly dismissed.
    2. **Backend Query Hardening (`HandleInertiaRequests.php` & `SignalIngestionController.php`):**
       - Updated extraction queries in `HandleInertiaRequests.php`, `SignalIngestionController::activeExtractions()`, and `SignalIngestionController::index()` to include sources where `created_by = $user->id` or null (for developers/admins).
    3. **Live Verification with Real Gemini LLM & Queue Worker:**
       - Ingested new source: *"Pengembangan Robotika Otonom dan AI Fisik 2026"*.
       - Refreshed browser at `/signals` while job was `queued`/`processing`. Widget remained visible and active.
       - Navigated to `/dashboard` and executed hard browser refresh. Widget remained firmly visible at bottom-right showing active status.
       - Background queue completed extraction in 55 seconds using Google Gemini (`gemini-3.8-flash`).
       - Widget updated to show `2 sinyal berhasil ditemukan`, toast fired, and header `NotificationBell` showed badge `1` with item details.

- [x] **Global Ingestion Progress Widget & Header Notification Bell (2026-10-24)**
  - **Feature Overview:**
    1. **Bottom-Right Floating Widget (`FloatingIngestionProgress.jsx`):** Automatically appears in the bottom-right corner across all authenticated pages whenever document extractions are running in the background. Shows live status (`queued` -> `processing` -> `completed`), spinning loader, title, and can be minimized to a floating pill.
    2. **Header Notification Bell (`NotificationBell.jsx`):** Positioned in the header navigation directly next to `LanguageSwitcher`. Displays a badge counter for unread completed/failed extractions. Clicking the bell opens a popover detailing completed extractions (with signal counts, timestamps, and direct link to `/signals`).
    3. **Global Ingestion Context (`IngestionContext.jsx`):** Shared provider handling background polling, Sonner toast notifications upon completion, and persistence of notification history in `localStorage`.
    4. **Backend Integration:**
       - Added `Route::get('/signals/extractions/active', ...)` in `routes/web.php` and `SignalIngestionController::activeExtractions()`.
       - Shared `active_extractions` in `HandleInertiaRequests.php` for seamless multi-page continuity.
  - **Verification Evidence:**
    - Chrome DevTools MCP verified: `NotificationBell` renders in header next to `LanguageSwitcher` on `/dashboard`, opens cleanly on click with empty state and notification item handling.
    - PHPUnit: `tests/Feature/SignalIngestionTest.php` 14/14 tests passing (102 assertions).
    - Larastan Level 5: `[OK] No errors`.
    - Laravel Pint: 260 files formatted cleanly (`PASS`).
    - Vite build: completed cleanly in 48s.

- [x] **Pure SaaS Multi-Language Support (ID & EN) with Zero-URL / Session & Cookie Persistence (2026-10-24)**
  - **Architecture Decision:** Implemented Native Lightweight `I18nProvider` + hook `useTranslation()` (Option B): zero extra npm packages, 100% React 19 / Inertia 2.0 compatible, no state duplication, no URL mutation, and no database user coupling.
  - **Backend (Laravel 11):**
    - Middleware `App\Http\Middleware\SetAppLocale`: Resolves locale from session `locale` -> cookie `app_locale` -> header `X-Locale` -> fallback default `id`. Sets `app()->setLocale()` and `Carbon::setLocale()`.
    - Plain Cookie Exclusion: Added `app_locale` to `bootstrap/app.php` encryptCookies exception so JavaScript can read/write cookie seamlessly without AES payload decrypt mismatch.
    - Route & Controller `POST /locale`: Validates locale against `['id', 'en']`, stores in session, attaches persistent cookie `app_locale`, and redirects back.
    - Inertia Shared Props: `HandleInertiaRequests` shares `locale` (`id` | `en`) and `supported_locales` dictionary metadata to all Inertia pages.
    - Backend Translations: Configured `lang/id/messages.php`, `lang/en/messages.php`, and `lang/id/validation.php`.
    - Automated Regression Guard: `Tests\Feature\Locale\LocaleManagementTest` (4 tests, 15 assertions — 100% PASS).
  - **Frontend (React 19 / Inertia):**
    - Root Global Provider: Wrapped Inertia page components in `resources/js/app.jsx` inside `<I18nProvider>`, ensuring nested layouts (e.g. `SettingsLayout.jsx`) and all pages have immediate access to context before execution.
    - Defensive Context Fallback: Hardened `resources/js/context/I18nContext.jsx` with nested provider deduplication and a safe fallback object in `useTranslation()`, eliminating any possibility of uncaught fatal errors when called outside context.
    - Locales: `resources/js/locales/id.json` and `resources/js/locales/en.json` (organized by `common`, `nav`, `settings`, `profile`, `signals`, `auth`).
    - Component: `resources/js/Components/LanguageSwitcher.jsx` (accessible dropdown with executive `GlobeIcon`, check indicators, and zero sparkles).
    - Live Verification with Chrome DevTools MCP:
      - Verified `http://127.0.0.1:8080/settings/llm` loads with zero console exceptions.
      - Verified switching language between ID and EN dynamically updates page title, breadcrumbs, sidebar navigation, and settings categories in real-time.

- [x] **Unified Accessible Breadcrumb Navigation Across All Authenticated Pages (2026-10-24)**
  - **Audit Findings:** Previously, breadcrumbs only existed on 2 pages (`SettingsLayout.jsx` and `Profile/Edit.jsx`) through duplicated hardcoded markup. All 14 other authenticated pages had zero breadcrumbs.
  - **Shared Component Created:** `resources/js/Components/Breadcrumb.jsx` following W3C WAI-ARIA breadcrumb pattern (`<nav aria-label="Breadcrumb">`, `<ol>`, `<li>`, `aria-current="page"`, `aria-hidden="true"` separators, Lucide `HouseIcon` / `ChevronRightIcon`, and responsive truncation).
  - **Layout Auto-Resolution:** Added `resolveBreadcrumbs()` to `resources/js/Layouts/AuthenticatedLayout.jsx`:
    - Automatically derives breadcrumbs for all standard pages from sidebar navigation mappings (`NAV_ITEMS`) and `page.url`.
    - Automatically suppresses breadcrumbs on root `/dashboard`.
    - Supports explicit custom breadcrumb trails via `breadcrumbs={[{ label, href }]}` (e.g. multi-level `Pengaturan > Mesin AI & Reasoning` and `Profil Pengguna`).
    - Dedicated clean placement bar below header with `border-b border-border/50 bg-muted/20`.
  - **Verification Evidence:**
    - Chrome DevTools MCP verified on `/time-horizon`: renders `Dashboard > Time Horizon`.
    - Chrome DevTools MCP verified on `/signals`: renders `Dashboard > Signal Ingestion`.
    - Chrome DevTools MCP verified on `/settings/llm`: renders `Dashboard > Pengaturan > Mesin AI & Reasoning`.
    - Chrome DevTools MCP verified on `/visualization/cross-impact`: renders `Dashboard > Cross-Impact`.
    - Chrome DevTools MCP verified on `/dashboard`: breadcrumb bar gracefully suppressed on home.
    - Production Vite Build: `npm run build` completed cleanly in 5m 28s.

- [x] **User LLM Settings & Multi-Provider Gateway (2026-10-23)**
  - **Feature Spec & Migration:** `user_llm_settings` table (`database/migrations/2026_10_23_000001_create_user_llm_settings_table.php`), `UserLlmSetting` model with encrypted `api_key` (`Crypt::encryptString`) and masked display (`••••••••abcd`).
  - **Curated Model Options:**
    - Google Gemini: `gemini-3.8-flash` (Recommended), `gemini-2.5-pro`, `gemini-2.5-flash`, `gemini-2.0-flash`, `gemini-1.5-pro`.
    - Claude (Anthropic): `claude-sonnet-5-5` (Recommended), `claude-opus-5-5`, `claude-3-7-sonnet-latest`, `claude-3-7-sonnet-20250219`, `claude-3-5-sonnet-latest`, `claude-3-5-haiku-latest`.
    - OpenAI ChatGPT: `gpt-4o` (Recommended), `gpt-4o-mini`, `o3-mini`, `o1`, `gpt-4.5-preview`, `chatgpt-4o-latest`.
    - OpenRouter / Custom: `openrouter/auto`, `deepseek/deepseek-r1`, `anthropic/claude-3.7-sonnet`, `meta-llama/llama-3.3-70b-instruct` + custom text input.
  - **Single Active Provider Rule:** Enforced atomically via `UserLlmSettingService::activateProvider()` using `DB::transaction()` to ensure exactly one provider is active per user.
  - **Live Connection Test:** `POST /settings/llm/test` executes non-destructive test prompt (`generateJson`) with active or temporary API key.
  - **Dynamic Resolver:** `LlmClientResolver` integrates into `SignalExtractionService` and `ScenarioNarrativeService`, seamlessly falling back to system `.env` client when no user provider is configured.
  - **Frontend UI & Clean Architecture:** Built strictly with `shadcn/ui` + `radix-ui` + Tailwind CSS v4 in `resources/js/Pages/Settings/LlmSettings.jsx`, `resources/js/Components/Settings/ProviderCard.jsx`, and `resources/js/Components/ui/card.jsx`. Navigation added to desktop sidebar and user avatar dropdown in `AuthenticatedLayout.jsx`.
  - **Quality Gates:**
    - `Tests\Feature\Settings\UserLlmSettingsTest`: 7/7 tests passing (48 assertions).
    - `Tests\Feature\Llm\ScenarioNarrativeBenchmarkTest`: 3/3 tests passing.
    - `Tests\Feature\Llm\SignalExtractionBenchmarkTest`: 4/4 tests passing.
    - Pint: 250 files clean.
    - Larastan Level 5: 144 files clean, 0 errors.
    - TypeScript: 0 errors (`tsc --noEmit`).
    - Vite Build: `public/build/assets/LlmSettings-*.js` bundled cleanly.

- [x] **Audit Remediation Execution: Phases 0, 1, 2 & 3 (2026-10-23)**
  - **Phase 0 (`tests/Feature/Audit/PhaseZeroRemediationTest.php` — 5/5 PASS):**
    - `REL-001`: Aligned `.github/workflows/ci.yml` to `php-version: '8.3'`, added `development` branch trigger and `npm run typecheck`, and added TypeScript `tsc --noEmit` gate to `verify.sh`.
    - `SEC-001`: Replaced `$request->all()` mass assignment in `DrivingForceController::create()` and `update()` with `$request->validated()`, enforcing `'status' => 'PENDING'`, `'created_by' => auth()->id()`, and `$driving_force->updated_by = auth()->id()`.
    - `SEC-004`: Disabled unauthenticated public `/register` by default (`config('auth.allow_registration', false)`) and added `throttle:6,1` middleware to `POST /register`.
    - `REL-002`: Added `->withTrashed()` to `DrivingForce` user relations (`created_by_user`, `pic_user`, `updated_by_user`), made `UserResource`, `ApprovalItemsResource`, `ClosedItemsResource`, `StatusActionResource`, and `OverallStatusResource` null-safe (`?->`), and replaced `roles->pluck('name')[0]` in `UserController::index()` with `$user?->hasRole(...)`.
  - **Phase 1 (`tests/Feature/Audit/PhaseOneRemediationTest.php` — 6/6 PASS):**
    - `PERF-001`: Clamped `pageSize` to `[1, 100]` across all 9 paginated endpoints (`DrivingForceService::resolvePageSize()`, `RegisteredListController`, `SignalIngestionController`, `User::filter()`).
    - `PERF-002`: Eliminated 5+ N+1 queries per row in `ApprovalItemsResource`, `ClosedItemsResource`, and `StatusActionResource` via eager loading in `DrivingForceService` (reducing `/approval-items/fetch-data` query count for 10 rows from `56` queries down to `8` queries).
    - `PERF-003`: Excluded `sources.raw_content` (`LONGTEXT`) from eager-loaded `source` relations across `SignalIngestionController`, `DrivingForceService`, and `ForesightReportingService`.
    - `SEC-003`: Enforced creator/admin ownership check on `SignalIngestionController::extraction()` and blocked mutations on `CLOSED` driving forces (`422`) in `TimeHorizonController`, `RatingUrgencyController`, and `StatusActionController`.
    - `SEC-005`: Removed redundant direct permission duplication (`syncPermissions`) on user creation and cleared stale direct permissions (`syncPermissions([])`) on role change in `UserController`.
    - `REL-003` & `REL-004`: Moved `$signal->review_status !== 'PENDING'` inside `DB::transaction()` after `lockForUpdate()` in `SignalIngestionController::review()`, wrapped `CrossImpactService::score()` in `DB::transaction()`, and implemented `ShouldBeUnique` + idempotent `failed()` on `ExtractSignals`.
  - **Phase 2 & Phase 3 (`tests/Feature/Audit/PhaseTwoThreeRemediationTest.php` — 4/4 PASS):**
    - `REL-005`: Ordered `ForesightReportingService::getRegisteredListQuery()` by `dimension_id ASC` and replaced `lazy(100)` (`forPageAfterId`) in `RegisteredListController::export_data()` so exported rows remain contiguously grouped by dimension.
    - `PERF-004`: Deduplicated `Dimension::orderBy('id')` queries across `ReasoningEngineService` and `RatingHistoryAnalyticsService` (`3` queries -> `1` query per `/dashboard/reasoning-data` request).
    - `PERF-005` & `SEC-006`: Added `sanitizeSpreadsheetCell()` against spreadsheet formula injection (`=`, `+`, `-`, `@`, `\t`, `\r`), converted `xlsx` (`429.02 kB`) to a dynamic `await import("xlsx")` inside `OverallStatus.jsx`, and code-split `OverallStatus`, `PrioritizingChart`, and `Radar` tabs on `Dashboard.jsx`.
    - `SEC-007` & `REL-006`: Minimized Inertia shared `auth.user` payload in `HandleInertiaRequests`, added baseline `throttle:120,1` middleware to authenticated routes in `routes/web.php`, and included both `'message'` and `'errors'` keys in `HandlesApiErrors`.

- [x] **Comprehensive Performance, Security, Robustness & Reliability Audit (2026-10-23)**
  - **Deliverables Generated (`docs/audits/` & `docs/audit/`):**
    - `PERFORMANCE_AUDIT.md` (`7` findings: `PERF-001` to `PERF-007`)
    - `SECURITY_AUDIT.md` (`7` findings: `SEC-001` to `SEC-007`)
    - `ROBUSTNESS_RELIABILITY_AUDIT.md` (`6` findings: `REL-001` to `REL-006`)
    - `AUDIT_SUMMARY.md` (Executive summary, baseline verification table, master register of `20` confirmed findings: `0` Critical, `7` High, `9` Medium, `4` Low)
    - `AUDIT_REMEDIATION_PLAN.md` (Phased execution plan across Phases 0–3 with test requirements and rollback plans)
    - `AUDIT_FINDINGS.json` (Validated machine-readable findings catalog)
  - **Key High-Severity Findings Identified:**
    - `SEC-001` (High): Mass assignment in `DrivingForceController::create()` (`$request->all()`) allows injecting `status: "APPROVED"` on creation, bypassing approval governance; `update()` allows spoofing `updated_by`.
    - `REL-001` (High): `.github/workflows/ci.yml` provisions `php-version: '8.2'` instead of `'8.3'`, triggers on `develop` instead of `development`, and omits `npm run typecheck`.
    - `REL-002` (High): Unhandled null dereferences in `UserResource` (`roles[0]`) and `ApprovalItemsResource` / `ClosedItemsResource` (`pic_user->name` without `withTrashed()` or `?->`) cause HTTP 500 crashes when a PIC user is soft-deleted or a roleless user exists.
    - `PERF-001` (High): Unbounded `pageSize` across all 9 paginated endpoints allows memory/CPU exhaustion (`?pageSize=100000`).
    - `PERF-002` (High): 5+ N+1 queries per row (`50+` extra queries per 10-row page) in `ApprovalItemsResource`, `ClosedItemsResource`, and `StatusActionResource`.
    - `PERF-003` (High): Unconstrained eager-loading of `sources.raw_content` (`LONGTEXT` up to 60 KB/doc) in Signal, Driving Force, Radar, and Prioritizing endpoints.
    - `SEC-002` (High): Unpatched Prototype Pollution/ReDoS in client-side `xlsx@0.18.5` (`288 kB` chunk) and non-strict `email` rule CRLF advisory (`CVE-2026-48019`) on `laravel/framework` `11.57.0`.

- [x] **Runtime Modernization: PHP 8.3, Laravel 11.57, TypeScript, React 19 & Inertia 2.0**
  - **Evidence:** `cccd667` (`feat(upgrade): upgrade runtime to PHP 8.3, Laravel 11.57, and configure TypeScript`), `f938219` (`feat(frontend): upgrade to React 19 and Inertia 2.0`).
  - **Runtime & Security:** Upgraded Docker container to `php:8.3-fpm` (PHP 8.3.36) to permanently patch PHP RCE CVE-2024-4577. Pinned Symfony components to `^7.0` with `"config": { "platform": { "php": "8.3.36" } }`.
  - **Laravel 11 Skeleton:** Migrated kernel & exception handling architecture to fluent `bootstrap/app.php` with Spatie permission middleware and custom Inertia status error rendering (403, 404, 500). Fixed SQLite in-memory foreign key prerequisites in approval/closed item tests.
  - **TypeScript:** Configured `tsconfig.json` for React 19 with bundler module resolution, added `foresight.ts` domain types, and established `"typecheck": "tsc --noEmit"` gate (0 errors).
  - **Frontend Modernization:** Upgraded `react` & `react-dom` to `^19.0.0` (19.3.1) and `@inertiajs/react` to `^2.0.0` (2.3.29). Streamlined `ThemeProvider` to use direct React 19 Context provider syntax `<ThemeContext value={...}>`.
  - **Live Browser Verification (Chrome DevTools MCP):** Verified `/login`, theme switching (light/dark mode toggle), Inertia 2 form authentication, `/visualization/foresight-radar`, and `/scenarios` (2x2 matrix with evidence citations) with zero console errors and zero warnings.
  - **Verification Quality Gate:**
    - Pint: 238 files PASS (0 style issues).
    - Larastan Level 5: 137 files clean (0 errors).
    - PHPUnit: 244 tests passed (2,440 assertions).
    - TypeScript: 0 errors (`npm run typecheck`).
    - Vite Build: 4,731 modules transformed cleanly in 1m 47s.
    - Playwright Smoke: 1/1 passed in Chromium (16.66s).
    - NPM Audit: 0 critical vulnerabilities.

- [x] **Harness Phase 6: Propagated Cross-Impact What-If Simulation (FEAT-012 Enhancement)**
  - **Evidence:** `1f56dee` (`feat(simulation): implement propagated cross impact scenario simulation`), `917437f` (`feat(ui): add cross impact propagation toggle and ripple trace to scenario simulation`).
  - **Verification:** `tests/Feature/Reasoning/ScenarioSimulationPropagationTest.php` passes (2 tests, 12 assertions), regression `ScenarioSimulationTest.php` passes (3 tests, 8 assertions), full suite 244 passed / 2,422 assertions.

- [x] **Harness Phase 5: Synthetic Foresight Generator & Theory Reconciliation Harness (FEAT-018)**
  - **Evidence:** `5a7a936` (`feat(harness): implement deterministic synthetic foresight generator`), `25c3f95` (`feat(harness): implement kmeans clustering, silhouette evaluator, and pca transformer`), `0581d88` (`feat(harness): implement theory reconciliation domain verifier`), `55c39c9` (`feat(harness): add clustering benchmark command and end-to-end evaluation suite`).
  - **Verification:** `tests/Unit/Harness/*` (3 suites, 13 tests, 1,319 assertions), `tests/Feature/Harness/SyntheticClusteringBenchmarkTest.php` (2 tests, 16 assertions), and `php artisan harness:eval-clustering` pass with 100% success. Full test suite: 242 passed, 2,410 assertions.

- [x] **Harness Phase 1: Baseline Quality Gate & Axis Null-Safety**
  - **Evidence:** `3036291` (`fix(scenario): retain historical axis data on soft-delete and guard narrative generation`), `3e7bbe3` (`feat(scenario): enforce ownership policy and prevent duplicate narrative generation`).
  - **Verification:** `tests/Feature/ScenarioHarnessTest.php` passes (8 tests, 23 assertions).

- [x] **Harness Phase 2: Signal Extraction Queue & API Error Standardization**
  - **Evidence:** `034445f` (`fix(signals): improve extraction queue recovery and retry idempotency`), `42f3070` (`refactor(api): standardize error response envelope using HandlesApiErrors`), `7ab98d1` (`style(codebase): format PHP files according to Laravel Pint standards`).
  - **Verification:** `tests/Feature/SignalIngestionTest.php` and Pint code style checks pass with zero violations.

- [x] **Harness Phase 3: Static Analysis (Larastan Level 5) & CI E2E Integration**
  - **Evidence:** `34359ee` (`ci(harness): integrate Larastan Level 5 and unified verification contract`), `4a4a8fe` (`test(llm): add offline benchmark evaluation harness for signal extraction`), `fbefa91` (`ci(e2e): configure headless e2e smoke testing in github actions`).
  - **Verification:** `docker exec laravel_app composer verify` executes Pint, PHPStan Level 5, and PHPUnit; `tests/Feature/Llm/SignalExtractionBenchmarkTest.php` passes.

- [x] **Harness Phase 4: Atomic Pessimistic Locking & Scenario Narrative Benchmark Suite**
  - **Evidence:** `4bc878d` (`feat(scenario): add atomic queue locking and narrative benchmark evaluation harness`), `fb2c333` (`chore(e2e): add smoke test shortcut script`).
  - **Verification:** `tests/Feature/Llm/ScenarioNarrativeBenchmarkTest.php` passes with 4-quadrant synthesis, citation veracity, hallucination rejection, and template fallback.

- [x] **Harness Foundation: Subsystems & Repositories Artifacts**
  - **Evidence:** `init.sh` (Safe environment initialiser), `verify.sh` (Standard verification engine), `feature_list.json` (Structured feature registry with 17 active capabilities), `AGENTS.md` (Canonical agent instructions with session start/end protocols).
  - **Verification:** `bash init.sh` passes 5/5 checks; `bash verify.sh --quick` passes Pint, Larastan, Vite build, and NPM audit.

---

## In Progress

*No active in-progress tasks. Audit deliverables and Phases 0–3 remediation slices are complete and verified.*

---

## Blocked

*No blocked features. FEAT-020 unblocked 2026-10-30 (TENANT-005 and INVITE-006 fixed); remaining audit items are Low / Informational, see `docs/audit/TENANT_INVITATION_READINESS_AUDIT.md` §10.*

---

## Verification History

| Date / Commit | Gate / Check | Result | Evidence / Details |
|---|---|:---:|---|
| 2026-10-21 (`3036291`) | Scenario Axis Null-Safety | **PASS** | `ScenarioHarnessTest` verified soft-delete snapshot retention |
| 2026-10-21 (`3e7bbe3`) | Scenario Ownership Policy | **PASS** | `ScenarioPolicy` enforced on destroy, update, and narrative queueing |
| 2026-10-21 (`034445f`) | Signal Extraction Stale Recovery | **PASS** | Stale jobs older than retry window automatically recover |
| 2026-10-21 (`34359ee`) | Larastan Static Analysis | **PASS** | Level 5 analysis clean across 131 files with baseline configuration |
| 2026-10-21 (`4a4a8fe`) | Extraction Benchmark Suite | **PASS** | Offline verification with `FakeLlmClient` tests quote validity |
| 2026-10-21 (`4bc878d`) | Atomic Concurrency Locking | **PASS** | `lockForUpdate` prevents duplicate narrative jobs |
| 2026-10-22 (`fb2c333`) | Full Test Suite | **PASS** | 227 tests, 1,075 assertions passed (0 failures) |
| 2026-10-22 (`4dbd313`) | Foundation Artifacts Commit | **PASS** | `AGENTS.md`, `PROGRESS.md`, `init.sh`, `verify.sh`, `feature_list.json` committed clean |
| 2026-10-22 (`55c39c9`) | Full Test Suite (FEAT-018) | **PASS** | 242 tests, 2,410 assertions passed (0 failures) |
| 2026-10-22 (`1f56dee`) | Full Test Suite (FEAT-012 Enhancement) | **PASS** | 244 tests, 2,422 assertions passed (0 failures) |
| 2026-10-22 (`HEAD`) | `verify.sh --quick` Automated Suite | **PASS** | Pint: 238 files (PASS), Larastan L5: 137 files (PASS), Vite: 4,086 modules / 3m 16s (PASS), NPM Audit: 0 critical (PASS) |
| 2026-10-23 (`83f532a`) | Full Audit Baseline Verification | **PASS** | Pint: 238 files PASS; Larastan L5: 137 files PASS; PHPUnit: 244 passed (2,440 assertions, 421.83s); `tsc --noEmit`: 0 errors; Vite build: 4,731 modules (1m 47s); Playwright smoke: 1/1 PASS (16.66s) |
| 2026-10-23 (`HEAD`) | Audit Remediation Phases 0–3 Unified Gate | **PASS** | Pint: 241 files PASS; Larastan L5: 137 files PASS; PHPUnit: 259 passed (2,503 assertions, 195.86s); `tsc --noEmit`: 0 errors; Vite build: 4,728 modules (1m 27s); NPM Audit: 0 critical |
| 2026-10-26 (`3d25019`) | Tenant/Invitation Audit Baseline | **PASS** | Pint 280 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 290 passed (2,680 assertions, 407.11s); Vite build 1m 29s; npm audit 0 critical (3 moderate, 5 high) |
| 2026-10-26 (`3d25019`) | Tenant/Invitation Reproduction Suite | **FAIL (expected)** | `tests/Audit/TenantInvitationReadinessAuditTest.php`: 16 failed / 4 passed (34 assertions, 135.10s); each failure proves one finding |
| 2026-10-26 (uncommitted) | P0 Remediation (INVITE-001/002, TENANT-004) | **PASS** | `composer verify`: Pint 283 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 300 passed (2,707 assertions, 509.05s); `npm run build` PASS (4m 18s); `tests/Audit` 9 failed / 4 passed (remaining P1/P2 findings) |
| 2026-10-26 (uncommitted) | TENANT-001 Remediation | **PASS** | `composer verify`: Pint 284 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 304 passed (2,728 assertions, 201.45s); `tests/Audit` 8 failed / 4 passed (remaining P1/P2 findings) |
| 2026-10-26 (uncommitted) | TENANT-003 Remediation | **PASS** | `composer verify`: Pint 285 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 308 passed (2,733 assertions, 445.59s); `tests/Audit` 7 failed / 4 passed (remaining P1/P2 findings) |
| 2026-10-26 (uncommitted) | INVITE-003/004/005/007/009 Remediation | **PASS** | `composer verify`: Pint 289 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 321 passed (2,851 assertions, 196.26s); `npm run build` PASS (1m 4s); `tests/Audit` 4 failed / 4 passed (remaining P2 findings) |
| 2026-10-26 (uncommitted) | UX-001 + E2E-001..004 | **PASS** | `composer verify`: Pint 290 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 326 passed (2,902 assertions, 359.43s); `npm run build` PASS (1m 18s); browser check PASS; `tests/Audit` 3 failed / 4 passed |
| 2026-10-26 (uncommitted) | TENANT-002 Remediation | **PASS** | `composer verify`: Pint 292 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 332 passed (2,914 assertions, 241.99s); `tests/Audit` 2 failed / 4 passed (TENANT-005, INVITE-006) |
| 2026-10-30 (uncommitted) | TENANT-005 + INVITE-006 Remediation | **PASS** | `composer verify` exit 0: Pint PASS, Larastan L5 PASS, PHPUnit 342 passed (2,952 assertions, 428.15s); `tests/Feature/Settings` + `tests/Audit` 56 passed (audit suite 6/6); `npm run build` not run (no frontend change) |
| 2026-11-12 (uncommitted) | Backlog round: AUD-14, 15, 16, 18, 21, 22, 23, 24, 26 | **PASS** | New tests seen red first: `UserManagementTenantTest` (2 failed: user created without organisation; operator without workspace not refused). `QueuedJobTenantContextTest` new handler test passes (12 handlers). User-related tests 21 passed; job context tests 7 passed. **Full PHPUnit: 626 passed (7,502 assertions, 709.38s).** Pint `--test` PASS; Larastan on `UserController` no errors. `npm run lint`: 0 errors, 57 warnings (was 108). `npm run build` PASS. `bash -n verify.sh` OK; CI YAML parses. Browser (logged in, built-in pane): sidebar shows User Management under Governance and no Scenarios entry; User Management table loads (fetch-data 200); /settings/ai redirects to /settings/llm; Knowledge Graph loads 42 entities from /data (200); Signals, Settings, Dashboard (What-if tab) and Cross-Impact render with no failed requests and no JavaScript errors |
| 2026-11-12 (uncommitted) | AUD-18: ESLint for resources/js | **PASS** | `npm run lint` (ESLint 9.39.5, react 7.37.5, react-hooks 7.1.1, jsx-a11y 6.10.2): first run 7 errors / 120 warnings over 219 files; errors fixed (rules-of-hooks in `I18nProvider`, missing `axios` import in `use-comments.js`, regex escape), deprecated `label-has-for` off, now **0 errors, 108 warnings**, exit 0. `bash -n verify.sh` OK; CI YAML parses. `npm run build` PASS (3m 49s). Browser: login page renders translated text, no hook errors in the console (session expired, so pages behind login not rechecked). Not run: PHPUnit (no PHP change) |
| 2026-11-12 (uncommitted) | AUD-13: AI extraction run recorded with its signals | **PASS (targeted)** | New test seen red first (run was `completed` with no signals), then passed. `tests/Feature/Llm` + `SignalIngestionTest`: 117 passed (729 assertions, 151.04s). Pint PASS; Larastan on `SignalExtractionService` no errors; queue restarted. Not run: full suite after this change |
| 2026-11-12 (uncommitted) | Audit U7: journeys + final verify | **PASS** | `ForesightExerciseJourneyTest` 1 passed (177 assertions), `TenantIsolationJourneyTest` 1 passed (82 assertions); no app change needed (three test assumptions corrected: axis forces use pole conditions; observations are open before participants exist; the Dashboard page is a shell and its data endpoint refuses another organisation's scope). **Full PHPUnit: 622 passed (7,473 assertions, 585.30s).** Pint `--test`: one line-ending issue fixed, then PASS (477 files). Larastan full: no errors. `npm run build` PASS (1m 9s). `npm audit --audit-level=critical`: 0 critical (4 moderate, 6 high, partly in the `e2e` runner's dependencies). Not run: browser e2e (`npm run test:e2e:smoke`, agentic runner needs a model and credentials); `npm run typecheck` (checks no JSX, AUD-18) |
| 2026-11-11 (uncommitted) | Audit U6: propagation into Steps 7–9; G7 needs G6 | **PASS** | 6 new tests run red first (6 failed, 15 existing passed). After: `StrategicResponseTest` 21 passed (2 older tests needed the G6 step). **Full PHPUnit: 620 passed (7,214 assertions, 1,885.95s)**, covering U4–U6; Pint `--test` PASS (438 files). Larastan: 5 type findings (missing `@property` for the new columns, a mixed-model collection merge) fixed, rerun no errors, affected tests rerun 3 passed. `npm run build` PASS (1m 41s). Dev DB: migration `2026_11_11_000004` applied; 38 users. Browser: Step 7 shows the banner line "Langkah 7–9 yang perlu ditinjau" and the "Perlu ditinjau" tag (dev implication flagged temporarily, then cleared). Note: the host was slowed by another project's long `pytest` run and OneDrive sync (CPU ~94%); one earlier run was stopped and rerun, not counted |
| 2026-11-11 (uncommitted) | Audit U5: explainable scenario relevance | **PASS (targeted)** | 4 relevance tests run red first (4 failed), then passed. `tests/Feature/ScenarioPlanning`: 176 passed, 1 failed (an older test read the renamed `relevance.observations`; updated to `relevance.counted`, rerun passed). Pint PASS; Larastan on `EarlyWarningIndicatorService` no errors; `npm run build` PASS (1m 56s). Browser: dev exercise shows each quadrant's reading, counts and reasons, and the "Hitungan, bukan probabilitas" label. Not run: full suite after U5; relevance on report/compare (not added) |
| 2026-11-11 (uncommitted) | Audit U4: server-side threshold engine | **PASS (targeted)** | New tests run red first: `ThresholdEvaluatorTest` 3 + 5 in `EarlyWarningIndicatorTest` (incl. the rewritten crossing test) = 8 failed. After: `tests/Unit` + `tests/Feature/ScenarioPlanning` **216 passed (4,786 assertions, 500.93s)**. Pint PASS; Larastan on the changed files: 1 finding (match without default) fixed, rerun no errors; `npm run build` PASS (1m 35s). Dev DB: migration `2026_11_11_000003` first failed on MySQL (default index name > 64 chars), partial objects removed, fixed migration applied; 38 users. Browser: indicator dialog shows operator/value/note (value enabled only with an operator); observation dialog of a qualitative indicator shows the flag with the note hint; nothing saved. Not run: full suite after U4; the numeric preview in the browser (needs a saved numeric threshold) |
| 2026-11-11 (uncommitted) | Audit U3: Step 6 inside the exercise, narrative revisions, exercise rights | **PASS** | **Full PHPUnit: 604 passed (6,932 assertions, 2,511.95s)**, covering U2 and U3. Targeted before that: `ScenarioNarrativeReviewTest` (6 new) + `WorkspaceTest` + `Llm/ScenarioTest` + `ScenarioFrameworkTest` 53 passed. The new tests were not cleanly seen red (the first run picked up the code mid-run). Pint PASS; `npm run build` PASS (3m 12s); migration `2026_11_11_000002` applied to the dev DB; dev DB 38 users. Browser: Step 6 page renders the exercise's 4 quadrants, stepper links to it; two edits via the UI stored one revision shown in Riwayat narasi; test text and revision then removed and the quadrant's stale flag restored. Not run: AI generation in the browser (real provider call), other-organisation check (U7) |
| 2026-11-11 (uncommitted) | Audit U2: stale job states, atomic claims, migration safety, dimension delete lock | **PASS (targeted)** | 8 new extraction tests run red first (7 failed), then `SignalExtractionRecoveryTest` + `LlmSignalExtractionTest` + `tests/Feature/Taxonomy` (incl. new `DimensionMigrationSafetyTest`, 5) + `ExternalIndicatorSourceTest` (2 new) + `DimensionSettingsTest`: **62 passed (538 assertions, 169.45s)**. The indicator and migration tests were written together with the fix and not seen red. Pint PASS (107 files); Larastan on the changed files: 1 finding fixed, rerun no errors; affected tests rerun after that fix: 22 passed. Dev DB 38 users, no pending sources or fetches. Browser: `/signals` and an exercise's indicator page load (Inertia props carry the fetch state; `/signals/extractions/active` 200). Not run: full PHPUnit suite, `npm run build` (no frontend change), a full `down()` with schema changes, MySQL row-lock behaviour |
| 2026-11-11 (uncommitted) | Audit U1: docs tracked, audit deliverables, harness corrections | **PASS (docs only)** | No PHP/JSX changed, so PHPUnit and build not re-run for U1. `git check-ignore` confirms the deck, PDFs and screenshots under `docs/` stay ignored; 74 Markdown/JSON + 1 HTML + 1 CSS become trackable; secret pattern scan of `docs/**/*.md\|json` found nothing. `tests/e2e/auth.e2e.ts` and `accessibility-labels.e2e.ts` rewritten from the missing `/register` to `/forgot-password`, **not executed** (agentic e2e runner) |
| 2026-11-11 (`1a89e0c`) | Audit baseline before U1 | **PASS** | Pint 463 files PASS; Larastan L5 full analysis no errors; PHPUnit 583 passed (6,678 assertions, 823.60s); dev DB 38 users |
| 2026-11-11 (uncommitted) | Report scope: FIRM or Key Focal Issue (plan Part A) | **PASS** | `ReportScopeTest` red first (6 failed), then 7 passed (138 assertions); Pint PASS on 8 files; Larastan L5 `[OK] No errors` on the 7 changed PHP files; `ReportScopeTest` + `ForesightReportingServiceTest` + `RatingDataChainTest` + `VisualizationAuthorizationTest` + `DateRangeValidationTest` + `InformationDisclosureTest` + `PhaseOneRemediationTest` + `PhaseTwoThreeRemediationTest` + `WorkspaceTest` 32 passed (437 assertions); dev DB still 38 users; `npm run build` PASS (2m 57s, then rebuilt after the tracker fix); full suite not run; local browser check done |
| 2026-11-11 (uncommitted) | AI-only ingestion of external sources | **PASS** | New tests red first (4 failed), then green; Pint PASS; Larastan L5 `[OK] No errors` on `SignalExtractionService`, `SignalIngestionController`, `ExtractSignals`; `LlmSignalExtractionTest` + `SignalIngestionTest` + `SignalExtractionRecoveryTest` + `OpenAiCompatibleClientTest` + `RateLimitingTest` + `SignalClassificationTest` + `PromptComplianceTest` + `SignalExtractionBenchmarkTest`: 75 passed, 1 failed (the benchmark test asserting the old keyword fallback), updated, then `SignalExtractionBenchmarkTest` 4 passed; dev DB still 38 users; `npm run build` PASS (3m 46s); full suite not run; local browser check done (retry not clicked) |
| 2026-11-11 (uncommitted) | Matrix row 4.7 pole validation and AI pole critique | **PASS** | New tests red first (3 failed), then 3 passed (68 assertions); Pint PASS on 8 files (import order fixed in the test); Larastan L5 `[OK] No errors` on the 7 changed PHP files; `ScenarioFrameworkTest` + `CriticalUncertaintyTest` + `Llm/ScenarioTest` + `ScenarioHarnessTest` + `PromptComplianceTest` 70 passed (653 assertions, 718.28s); dev DB still 38 users; `npm run build` PASS (2m 3s); full PHPUnit 563 passed (6,356 assertions, 980.92s), dev DB still 38 users; local browser: page renders, critique and warning not seen (local framework is approved) |
| 2026-11-11 (uncommitted) | R4.2 follow-up: AI proposes the signal class at extraction | **PASS** | New tests red first (`test_ai_proposes_the_signal_class_without_confirming_it` failed; the two guard tests already passed); Pint PASS on 7 files; Larastan L5 `[OK] No errors` on the 4 changed services; `LlmSignalExtractionTest` + `PromptComplianceTest` + `OpenAiCompatibleClientTest` + `SignalClassificationTest` + `SignalIngestionTest` 63 passed (447 assertions, 157.25s); dev DB still 38 users; `npm run build` PASS (3m 31s); full PHPUnit 560 passed (6,288 assertions, 1907.36s, including the frozen-time throttle test), dev DB still 38 users; local browser check done |
| 2026-11-10 (uncommitted) | Roadmap R4.2 signal horizon and wild card | **PASS** | Pint PASS; Larastan L5 clean on `Signal`, `SignalIngestionController`, `EarlyWarningIndicatorService`, `EarlyWarningIndicatorController`; `SignalClassificationTest` 3 passed (36 assertions); with `EarlyWarningIndicatorTest` + `LlmSignalExtractionTest` 38 passed (567 assertions, 137.73s); dev DB still 38 users; `npm run build` PASS; migration `2026_11_10_000003` applied to the dev DB; local browser check done; full PHPUnit (2026-11-11) 557 passed, 1 failed (6,266 assertions, 6959.02s), dev DB still 38 users. The failure is `TenantMemberAuthorizationTest::test_invites_are_throttled_per_inviter` (302 instead of 429): the host was very slow (that test alone took 539.49s and failed again), so its 11 invites spread over several minutes and the 10-per-minute limit window reset; it passed in the 555-test run of session 68 and is unrelated to R4.2. Fixed: the test now calls `$this->freezeTime()` (the test cache store is `array`, which follows Carbon time); Pint PASS on the file; `TenantMemberAuthorizationTest` 18 passed (63 assertions, 166.56s); full suite not rerun |
| 2026-11-10 (uncommitted) | Roadmap R4.1 preferred future and backcasting | **PASS** | Pint 452 files PASS; Larastan L5 clean on changed files; `BackcastingTest` 3 passed (125 assertions); `ScenarioReportTest` + `WorkspaceTest` 6 passed (289 assertions); full PHPUnit 555 passed (6,231 assertions, 1075.70s), dev DB still 38 users; `npm run build` PASS; migration `2026_11_10_000002` applied to the dev DB (38 users intact); local browser check done |
| 2026-11-10 (uncommitted) | Roadmap R3.6 external indicator data sources | **PASS** | Pint PASS; Larastan L5: 1 error (`sortBy(0)` in `previousValue()`) fixed; a scoped rerun on the changed PHP files is clean; `ExternalIndicatorSourceTest` + `EarlyWarningIndicatorTest` 20 passed (476 assertions, Http::fake), after the Larastan fix `ExternalIndicatorSourceTest` 4 passed (94 assertions); full PHPUnit 552 passed (6,102 assertions, 1239.55s), dev DB still 38 users; `npm run build` PASS (2m 54s); migration `2026_11_10_000001` applied to the dev DB (38 users intact); browser check not done |
| 2026-11-09 (uncommitted) | Roadmap R3.5 printable exercise report | **PASS** | Pint 414 files PASS; Larastan L5: 1 error (array offset in `gates()`) fixed; the full rerun timed out in a parallel worker, a scoped rerun on the three changed PHP files is clean; `ScenarioReportTest` 3 passed (88 assertions); `WorkspaceTest` + `ScenarioReportTest` 13 passed (328 assertions); full PHPUnit 548 passed (6,008 assertions, 1406.17s), dev DB still 38 users; `npm run build` PASS (3m 39s); no migration; browser check not done |
| 2026-11-09 (uncommitted) | Roadmap R3.1 AI focal issue refinement | **PASS** | Pint 411 files PASS; Larastan L5: first run reported 1 error that a rerun did not reproduce, rerun clean; `FocalIssueSuggestionTest` + `ProjectTest` 12 passed (123 assertions, FakeLlmClient); full PHPUnit 545 passed (5,920 assertions, 1994.84s), dev DB still 38 users; `npm run build` PASS (3m 55s); migration `2026_11_09_000008` applied to the dev DB (38 users intact); browser check not done |
| 2026-11-09 (uncommitted) | Roadmap R2.8 slice 2 consistency review | **PASS** | Pint 406 files PASS; Larastan L5 clean; `ScenarioComparisonTest` + `ScenarioConditionTest` + `StalenessTest` + condition suggestion tests 24 passed (493 assertions); full PHPUnit 542 passed (5,883 assertions, 824.31s) covering both R2.8 slices; `npm run build` PASS (2m 53s); migration `2026_11_09_000007` applied to the dev DB (38 users intact); browser check not done |
| 2026-11-09 (uncommitted) | Roadmap R2.8 slice 1 comparison page | **PASS (partial)** | Pint 404 files PASS; Larastan L5 clean; `ScenarioComparisonTest` 3 passed (72 assertions); full PHPUnit suite not run; `npm run build` PASS; no migration; browser check not done |
| 2026-11-09 (uncommitted) | Roadmap R2.7 statement typing and citation rows | **PASS** | Pint 426 files PASS; Larastan L5 clean (after one fix); `ScenarioTest` + `StalenessTest` + `ScenarioFrameworkTest` 41/42 then `StalenessTest` 7 passed after the fix (FakeLlmClient); full PHPUnit 534 passed, 2 failed (2244.17s): `ScenarioNarrativeReviewTest:246` still expected `scenario-v2` (assertion updated to v3), and the `TenantMemberAuthorizationTest` invite throttle got 302 instead of 429 (likely timing on the slow full run); both classes rerun alone, 24 passed (173 assertions); dev DB still 38 users; `npm run build` PASS (1m); migration `2026_11_09_000006` applied to the dev DB (38 user rows intact); browser check not done |
| 2026-11-09 (uncommitted) | Roadmap R2.6 slice 4 AI signal matching | **PASS** | Pint 424 files PASS; Larastan L5 clean; `EarlyWarningIndicatorTest` 16 passed (382 assertions, FakeLlmClient); full PHPUnit 533 passed (5,694 assertions, 1515.41s) covering all R2.6 slices, dev DB still 38 users afterwards; `npm run build` PASS (1m 8s); migration `2026_11_09_000005` applied to the dev DB; browser check blocked (framework in draft) |
| 2026-11-09 (uncommitted) | Roadmap R2.6 slice 3 AI indicators | **PASS (partial)** | Pint 420 files PASS; Larastan L5 clean; `EarlyWarningIndicatorTest` 14 passed (330 assertions, FakeLlmClient); full PHPUnit suite not run; `npm run build` PASS (3m 52s); migration `2026_11_09_000004` applied to the dev DB; browser check blocked (framework in draft) |
| 2026-11-09 (uncommitted) | Roadmap R2.6 slice 2 AI responses | **PASS (partial)** | Pint PASS (1 file fixed); Larastan L5 clean; `StrategicResponseTest` 15 passed (364 assertions, FakeLlmClient); full PHPUnit suite not run; `npm run build` PASS (1m 43s); migration `2026_11_09_000003` applied to the dev DB; browser check blocked (step 8 locked) |
| 2026-11-09 (uncommitted) | Roadmap R2.6 slice 1 AI implications + generic check | **PASS (partial)** | Pint 412 files PASS; Larastan L5 clean; implication + condition tests 20 passed (418 assertions); full PHPUnit suite not run; `npm run build` PASS (2m); migration `2026_11_09_000002` applied to the dev DB; browser check blocked (step 7 locked) |
| 2026-11-09 (uncommitted) | Roadmap R2.5 slice 3 AI pole and name suggestions | **PASS** | Pint 407 files PASS; Larastan L5 clean; `ScenarioFrameworkTest` 14 passed (216 assertions, FakeLlmClient); full PHPUnit 524 passed (5,481 assertions, 2795.41s) covering all R2.5 slices, dev DB still 38 users afterwards; `npm run build` PASS (7m 8s); migration `2026_11_09_000001` applied to the dev DB; browser check not completed (login kept resetting) |
| 2026-11-08 (uncommitted) | Roadmap R2.5 slice 2 distinctness check | **PASS (partial)** | Pint PASS; Larastan L5 clean after fixing `groupBy(0)` (CI reported it too; now a callback); `ScenarioConditionTest` 11 passed (233 assertions); full PHPUnit suite not run; `npm run build` PASS (61m 30s, loaded machine); no migration; browser check blocked (step 5 locked) |
| 2026-11-08 (uncommitted) | Roadmap R2.5 slice 1 AI condition drafts | **PASS (partial)** | Pint PASS (1 file fixed); Larastan L5 clean after 1 fix; `ScenarioConditionTest` 10 passed (200 assertions, FakeLlmClient); full PHPUnit suite not run; `npm run build` PASS (4m 8s); migration `2026_11_08_000005` applied to the dev DB; browser check blocked (dev framework withdrawn to draft by the user's accepted AI candidates) |
| 2026-11-08 (uncommitted) | Roadmap R2.4 slice 2 AI candidate forces | **PASS** | Pint PASS (1 file fixed); Larastan L5 clean; `ProjectDrivingForceTest` 12 passed (174 assertions, FakeLlmClient); full PHPUnit 519 passed (5,340 assertions, 2320.37s) covering both R2.4 slices, dev DB still 38 users afterwards; `npm run build` PASS (3m 18s); migration `2026_11_08_000004` applied to the dev DB; browser: panel, candidate from a SQL row, discard; no real provider call |
| 2026-11-08 (uncommitted) | Roadmap R2.4 slice 1 AI score suggestions | **PASS (partial)** | Pint PASS (1 import order fixed); Larastan L5 clean; `ProjectAssessmentTest` 15 passed (197 assertions, FakeLlmClient); full PHPUnit suite not run; `npm run build` PASS (4m 39s after the label fix); migration `2026_11_08_000003` applied to the dev DB; browser: button, suggestion box from a SQL row, discard; no real provider call |
| 2026-11-08 (uncommitted) | Roadmap R2.3 slice 3 threshold review trigger | **PASS** | Pint 390 files PASS; Larastan L5 clean; indicator + staleness tests 19 passed (377 assertions); full PHPUnit 515 passed (5,218 assertions, 2887.23s) covering all R2.3 slices, dev DB still 38 users afterwards; no frontend change, no build; browser: banner after a crossing observation, dev data restored |
| 2026-11-08 (uncommitted) | Roadmap R2.3 slice 2 relevance view | **PASS (partial)** | Pint 390 files PASS; Larastan L5 clean; `EarlyWarningIndicatorTest` 11 passed (262 assertions); full PHPUnit suite not run; `npm run build` PASS (4m 28s); no migration; browser: empty state and counts after one observation |
| 2026-11-08 (uncommitted) | Roadmap R2.3 slice 1 observation log | **PASS (partial)** | Pint PASS (2 files fixed); Larastan L5 clean; `EarlyWarningIndicatorTest` 9 passed (195 assertions); full PHPUnit suite not run; `npm run build` PASS (6m 46s); migration `2026_11_08_000002` applied to the dev DB after the index-name fix; browser: record and delete |
| 2026-11-08 (uncommitted) | Roadmap R2.2 slice 3 comments | **PASS** | Pint PASS (2 import orders fixed); Larastan L5 clean (after typing `CommentController::target` and adding a match default; 3 errors before); `tests/Feature/ScenarioPlanning` 114 passed (1,823 assertions, 187s); full PHPUnit 510 passed (5,064 assertions, 537.51s) covering R2.1 and all R2.2 slices, dev DB still 38 users afterwards; `npm run build` PASS (1m 30s); migration `2026_11_08_000001` applied to the dev DB; browser: add, count, resolve, delete |
| 2026-11-07 (uncommitted) | Roadmap R2.2 slice 2 decision log | **PASS (partial)** | Pint 383 files PASS; Larastan L5 `[OK] No errors` (after fixing one nullsafe call on `created_at`); response + uncertainty + framework + project tests 43 passed (598 assertions, 71s); full PHPUnit suite not run; `npm run build` PASS (1m); migration `2026_11_07_000002` applied to the dev DB; browser: panel empty state, no console errors |
| 2026-11-07 (uncommitted) | Roadmap R2.2 slice 1 participants | **PASS (partial)** | Pint PASS (2 files fixed); Larastan L5 `[OK] No errors`; participant + assessment + project tests 26 passed (293 assertions, 200s); full PHPUnit suite not run; `npm run build` PASS (1m 52s); migration `2026_11_07_000001` applied to the dev DB; browser: viewer read-only, coordinator add and remove |
| 2026-11-07 (uncommitted) | Roadmap R2.1 multi-assessor scoring | **PASS (partial)** | Pint 376 files PASS; Larastan L5 `[OK] No errors` (first run aborted when Docker Desktop stopped; rerun clean); `ProjectAssessmentTest` 13 passed (143 assertions, 2927s on a loaded machine); full PHPUnit suite not run; `npm run build` PASS (12m 3s); no migration; browser as BOD viewer: own score, spread, withdraw |
| 2026-11-03 (uncommitted) | Roadmap R2.9 response condition dependencies + test DB guard | **PASS** | Pint 375 files PASS; Larastan L5 `[OK] No errors`; `StrategicResponseTest` + `ScenarioConditionTest` + `StalenessTest` 24 passed (425 assertions); full PHPUnit 499 passed (4,816 assertions, 1696.00s) on sqlite, dev DB still 38 users afterwards; `npm run build` PASS (8 known sourcemap warnings); migration `2026_11_03_000001` applied to the restored dev DB; browser: link, card, warning and keep |
| 2026-11-03 (local, `/docs` gitignored) | Roadmap R3.4 superseded product docs | **NOT RUN** | Docs only: no code changed, so Pint / Larastan / PHPUnit / build not run; referenced files and classes checked by `ls` / `grep` |
| 2026-11-03 (uncommitted) | LLM connection test error detail (Gemini 503) | **PASS** | Pint PASS (1 file fixed); Larastan L5 `[OK] No errors`; `OpenAiCompatibleClientTest` 12 passed; PHPUnit 497 passed (4,749 assertions, 903.26s); live connection test with the saved Gemini setting OK (5,073 ms); backend only |
| 2026-11-02 (uncommitted) | Roadmap R3.3 `auth()` helper cleanup + policy guard | **PASS** | Pint PASS (1 import order fixed); Larastan L5 `[OK] No errors`; PHPUnit 495 passed (4,742 assertions, 443.60s); backend only |
| 2026-11-02 (uncommitted) | Scenario roadmap R0.6 origin and review convention | **PASS** | Pint PASS (1 file fixed); Larastan L5 `[OK] No errors`; PHPUnit 494 passed (4,741 assertions, 502.07s) — build ran before the suite, not during; `npm run build` PASS; migration `2026_11_02_000003` applied to the dev DB (quadrants backfilled); browser: one provider badge per AI quadrant, review badge, response "Usulan" |
| 2026-11-02 (uncommitted) | Scenario roadmap R1.12 AI generation runs | **PASS** | Pint 370 files (2 import orders fixed); Larastan L5 `[OK] No errors`; PHPUnit 494 passed (4,735 assertions, 284.06s); migration `2026_11_02_000002` applied to the dev DB; backend only, no build needed |
| 2026-11-02 (uncommitted) | R1.2 description length; radar markers by Status of Action, FIRM disc, marker spacing; 12-month default period | **PASS** | Pint 368 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 489 passed (4,711 assertions, 401.00s); `npm run build` PASS; an earlier full run had 1 failure (`ProjectTest` confirm focal issue) caused by running `npm run build` during the suite (Vite manifest rewritten mid-test) — the test passes alone and in the clean rerun; browser (light and dark): no marker overlap, FIRM disc clear |
| 2026-11-02 (uncommitted) | Scenario roadmap R1.3 signals aggregate into forces + force merge | **PASS** | Pint 368 files (1 fixed); Larastan L5 `[OK] No errors` (one collection value type fixed); PHPUnit 488 passed (4,700 assertions, 1459.82s — container was slow); `npm run build` PASS (5m 18s); migration `2026_11_02_000001` applied to the dev DB; browser: merge dialog validation and target list (cancelled, no dev data merged), review form force name field and validation (cancelled) |
| 2026-11-02 (uncommitted) | Scenario roadmap R1.11 workspace stepper + grouped navigation | **PASS** | Pint 365 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 483 passed (4,656 assertions, 646.43s); `npm run build` PASS (2m 57s); browser (signed in again with the seeded local test account after the session expired): grouped sidebar, overview card (next step 5, last gate G5 by Roozy), stepper on step 4, all page requests 2xx/304 (earlier 401/502 console entries came from the expired session and a PHP-FPM reload) |
| 2026-11-01 (uncommitted) | Scenario roadmap R1.10 staleness flags | **PASS** | Pint 364 files (1 fixed); Larastan L5 `[OK] No errors` (one nullable `fresh()` fixed); PHPUnit 480 passed (4,455 assertions, 424.52s); `npm run build` PASS; migration `2026_10_31_000011` applied to the dev DB; browser: sample framework flagged via tinker (a real score change would also withdraw the sample's G3–G5), banner with reason and affected quadrant, keep cleared it, 0 console errors |
| 2026-11-01 (uncommitted) | Scenario roadmap R1.9 early warning indicator register | **PASS** | Pint 361 files (1 fixed); Larastan L5 `[OK] No errors` (one collection value type fixed); PHPUnit 473 passed (4,364 assertions, 378.16s); `npm run build` PASS; migration `2026_10_31_000010` applied to the dev DB (import found no narrative strings); browser: indicator with four directions saved, source shown, 0 console errors |
| 2026-11-01 (uncommitted) | Scenario roadmap R1.8 strategic responses + fit + robustness (G7) | **PASS** | Pint 354 files (2 fixed); Larastan L5 `[OK] No errors`; PHPUnit 466 passed (4,232 assertions, 528.88s); `npm run build` PASS; migration `2026_10_31_000009` applied to the dev DB after shortening an index name over MySQL's 64-char limit (SQLite tests did not catch it; the empty half-created tables were dropped first); browser: response with partial fit created, approval refused with both reasons, 0 console errors |
| 2026-10-31 (uncommitted) | Scenario roadmap R1.7 challenges & opportunities | **PASS** | Pint 347 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 459 passed (4,102 assertions, 535.53s); `npm run build` PASS; migration `2026_10_31_000008` applied to the dev DB (import found no narrative text to convert); browser: empty-title error kept in dialog, opportunity with linked condition saved, 0 console errors |
| 2026-10-31 (uncommitted) | Scenario roadmap R1.6 narrative prompt v2 + review states (G6) | **PASS** | Pint 342 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 452 passed (3,968 assertions, 474.83s); `npm run build` PASS; migration `2026_10_31_000007` applied to the dev DB; browser: review badge, mark reviewed, reset to draft on the legacy Gemini scenario, exercise step list, 0 console errors; no live LLM call made |
| 2026-10-31 (uncommitted) | Scenario roadmap R1.5 conditions + predetermined elements | **PASS** | Pint 340 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 446 passed (3,858 assertions, 462.65s); `npm run build` PASS; migration `2026_10_31_000006` applied to the dev DB; browser: force-behaviour validation kept in dialog, assumption + pole conditions added, reorder, completion count, 0 console errors |
| 2026-10-31 (uncommitted) | Scenario roadmap R0.5 framework + G5; route throttle keys; Cross-Impact hover fix | **PASS** | Pint 335 files (1 import order fixed); Larastan L5 `[OK] No errors`; PHPUnit 439 passed (3,739 assertions, 529.78s); `npm run build` PASS; migration `2026_10_31_000005` applied to the dev DB; browser: framework create, duplicate name error in dialog, rename + summary, approve, steps 1–4 done, `/scenarios` shows the framework, network graph hover stable, 0 console errors |
| 2026-10-31 (uncommitted) | Scenario roadmap R0.4 critical uncertainties + G4; tooltip sweep; frontend state fixes | **PASS** | Pint 330 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 427 passed (3,569 assertions, 474.30s) — run before the last frontend-only fixes; `npm run build` PASS (2m 51s) after them; migration `2026_10_31_000004` applied to the dev DB; browser: tooltips on matrix and Cross-Impact, propose/validate/approve flow with acknowledgement |
| 2026-10-31 (uncommitted) | Scenario roadmap R1.1 exercise scores + matrix + G3 | **PASS** | Pint 324 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 416 passed (3,463 assertions, 363.64s); `npm run build` PASS (1m 39s); migration `2026_10_31_000003` applied to the dev DB (backfilled 3 library scores); browser: matrix classes and score dialog |
| 2026-10-31 (uncommitted) | Scenario roadmap R0.2 exercise driving forces + G2 | **PASS** | Pint 318 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 406 passed (3,385 assertions, 449.83s); `npm run build` PASS (1m 30s); migration `2026_10_31_000002` applied to the dev DB; browser: library search and add (3 forces), edit influence note, agree list, steps 3–9 open |
| 2026-10-31 (uncommitted) | Scenario roadmap R0.1 + R1.13 project & focal issue | **PASS** | Pint 312 files (1 style issue auto-fixed); Larastan L5 `[OK] No errors`; PHPUnit 395 passed / 1 failed (3,281 assertions, 526.90s) — the failure was a date bug in `TenantLlmQuotaTest` (`subMonth()` overflows on 31 Oct), fixed with `subMonthNoOverflow()` and that file re-run 9/9; `npm run build` PASS (59.53s; 8 pre-existing sourcemap warnings from `ui/` files); migration `2026_10_31_000001` applied to the dev DB; browser: create dialog validation, project created, confirm opened steps 2–9 |
| 2026-10-30 (uncommitted) | Scenario roadmap R0.3 taxonomy | **PASS** | Pint 305 files PASS (after auto-fixing two style issues); Larastan L5 `[OK] No errors`; PHPUnit 387 passed (3,196 assertions, 706.89s); `npm run build` PASS (3m 23s); migration `2026_10_30_000002_align_dimension_taxonomy` applied to the dev DB; browser: radar shows 11 sectors, Driving Force list shows 11 categories in order |
| 2026-10-30 (uncommitted) | AI guardrails R1.14 + R2.10 | **PASS** | Pint 302 files PASS; Larastan L5 `[OK] No errors`; PHPUnit 381 passed (3,176 assertions, 341.96s); `npm run build` PASS (1m 18s); `llm:compliance` live mode not run (opt-in, spends tokens) |
| 2026-10-30 (uncommitted) | TENANT-006..010 + INVITE-008 + G24 Remediation | **PASS** | Pint 300 files PASS; Larastan L5 `[OK] No errors` (run directly: the earlier `composer verify` hit Composer's 1200s process timeout during Larastan while `npm run build` ran in parallel); PHPUnit 364 passed (3,075 assertions, 398.74s); `npm run build` PASS (1m 29s); migration `2026_10_30_000001_create_tenant_llm_usages_table` applied to the dev DB; browser check of Settings → Organization AI panel PASS |
| 2026-10-30 (`25888b8`, docs only) | Scenario Planning Methodology Audit | **NOT RUN** | No application code changed, so `init.sh` / `composer verify` / `npm run build` were not executed. Docs cross-checked: matrix row priorities match roadmap mapping (94 rows); status counts recomputed by script |

---

## Session Log

### 2026-12-11 — Session 104 (UI polish pass: unslop, light slop only)

Completed (frontend only, no behaviour change, uncommitted for review):
- Sentence case instead of uppercase tracked labels (sidebar groups, brand taglines, settings, scenario planning, report, knowledge graph); sidebar group spacing kept at 12 above / 4 below so the 16-item admin nav fits 900px without scrolling.
- `font-bold` → `font-semibold` across `resources/js`; italic removed from empty states and notes (kept on verbatim quotes).
- Dashboard card category pills replaced by quiet `PanelMeta` text (`Components/Panel.jsx`); panel icons muted. "Perlu Mitigasi Segera" stays the one alert pill.
- Auth side panel: flat `bg-secondary` / `dark:bg-night`; blurred blobs, masked grid and radar core glow removed; radar art kept.
- Motion: decorative `animate-pulse` removed (cross-impact loop edges, ingestion icon, status-action dot); the running-job bar uses a real indeterminate animation (`.progress-indeterminate` in `app.css`, teal `scan` = live); `transition-all` / `hover:scale-110` replaced by named transitions; SVG glow filter removed from highlighted edges.
- Off-grid sizes snapped to the 4px scale (`min-w-[150px]`→`min-w-38`, `h-[290px]`→`h-72`, etc.); `tabs` `p-[3px]` kept as an in-control nudge.

Verification:
- `npm run lint`: 0 errors, 0 warnings.
- `npm run build`: passed (1 m 11 s).
- Browser (1440×900, http://localhost:8080 after `docker compose up -d`): login page, Dashboard (light and dark), Foresight Radar, Signal Ingestion and Cross-Impact render correctly; no console errors on signed-in loads; sidebar fits without scrolling (scrollHeight = clientHeight = 836). Scenario Planning quadrant views checked: Develop Scenarios (step 5), Narratives (6), Challenges & Opportunities (7), Compare and Report — pole labels and "Sumbu A/B" read in sentence case, no clipping, no console errors.
- `bash scripts/e2e/run.sh` (Playwright, workflows A–F, isolated stack): 32 passed in 10.4 m, exit 0.
- Progress bar checked live on the isolated e2e stack: with the worker stopped and one source held in `processing`, the floating widget shows `.progress-indeterminate` (1.4 s infinite, teal `rgb(11,143,138)`), its transform moving between about −111 px and 332 px; the icon is teal with no pulse. Stack torn down afterwards. (Re-run note: one cold-start `page.goto` timeout in `auth.spec.js` on a fresh stack; 12/12 passed on re-run.)
- Keyword-extraction wording: `SignalExtractionService::progress()` now returns `uses_ai` (same driver check as `extract()`); the floating widget says "Aturan kata kunci sedang memindai dokumen (tanpa AI)…" for the heuristic driver, the AI text for the LLM driver, and a neutral line for older stored items without the flag. New test `test_progress_says_whether_ai_or_keyword_rules_read_the_document`. `php artisan test tests/Feature/Llm/SignalExtractionRecoveryTest.php`: 13 passed (34 assertions, 534 s); Pint on both PHP files: pass; Larastan on the service: no errors.
- Tooltip colours: `ui/tooltip.jsx` used the inverted shadcn style (`bg-foreground`), so tooltips looked dark in light mode and titles inside Signals tooltips (`text-foreground`) were dark on dark. Now `bg-popover text-popover-foreground` with a border and shadow. Checked in the browser on /signals: light `rgb(255,255,255)` / `rgb(11,27,51)`, dark `rgb(15,26,45)` / `rgb(233,238,247)`. `npm run lint` 0 problems; `npm run build` passed (2 m 42 s).
- `docker exec laravel_app composer verify` (2026-12-11): Pint pass (516 files), Larastan no errors, but PHPUnit was cut off by Composer's default 1200 s process timeout after 423 tests (all passing), exit 1 after 2088 s. Re-ran PHPUnit alone without the Composer limit: `docker exec laravel_app php -d memory_limit=1536M artisan test` → 792 passed (8798 assertions), 1193 s, exit 0. The suite now runs very close to the 1200 s Composer limit, so `process-timeout` in `composer.json` was raised from 1200 to 3600 (user decision, 2026-12-11).
- CI audits (2026-12-11, after opening the PR): updated guzzlehttp/guzzle 7.18.0, league/commonmark 2.10.12, nesbot/carbon 3.15.2 and `npm audit fix` (cross-spawn critical, follow-redirects, qs); `npm audit --audit-level=critical` passes; full PHPUnit 792 passed (510 s). `composer update` as www-data left vendor half-installed (vendor files are root-owned in the container); fixed with `docker exec -u root laravel_app composer install`. Still blocking: 31 laravel/framework advisories with no 11.x fix. Upgrade plan: `docs/audit/2026-12-11/laravel-12-upgrade-plan.md` (Laravel 12.77 resolves cleanly; three owner decisions listed there).
- Laravel 12 upgrade (branch `chore/laravel-12` off `development`): Laravel 12.77.0, Larastan 3.16, PHPUnit 11.5; `composer audit` clean, R-08 closed. Relation generics added for Larastan 3, baseline regenerated (250). `composer verify` exit 0 (792 passed), build passed, e2e 32/32, signed-in browser check passed. Details: `docs/audit/2026-12-11/laravel-12-upgrade-plan.md`. Next: merge `chore/laravel-12` into `development`, then the open PR to `main` passes `composer audit`.
- Not run: `composer verify` / PHPUnit (no PHP changes).

Next: review the diff and commit the polish pass (frontend only).

### 2026-11-30 — Session 103 (transient AI retry, failed-assist recovery, SSE for extraction and external fetch)

Request (via a peer session for the user): retry transient AI errors only, a recoverable failed state in the UI, and SSE instead of polling for signal extraction and World Bank fetch. The legacy `/scenarios` page is untouched.
- **Retry:**
  - `LlmException::isTransient()` (timeout, overloaded, rate_limited, 5xx, connection errors);
  - `LlmRetry` window, plus the `RetriesTransientLlmFailures` trait on the 9 suggest/match jobs, `GenerateScenarioNarrative` and `ExtractSignals`. It sets `tries = 3`, releases after 30 s and then 60 s, and requeues the status; the sync queue never retries;
  - services rethrow a transient error inside the window after recording the AI run, instead of marking it failed.
- **Recovery:**
  - `POST scenario-planning/{project}/ai-status/{kind}/dismiss` (`manage-scenario`) through `SuggestionRecovery::dismiss()` (conditional update, failed only);
  - `SuggestionControl` shows the error, "Diminta {waktu}" (taken from `suggestion_started_at`, which is when the assist was requested, not the exact failure time), "Coba lagi" and "Tutup".
- **SSE:**
  - `GET signals/extractions/stream?ids=` (`view-signal`; own sources, or admin; tenant-scoped; max 20 ids; ends when nothing is pending; 503 when no slot is free);
  - the exercise status stream now carries `fetch` (external indicator `fetch_status`);
  - `IngestionContext`, `Signals/Index` `ExtractionProgress` and `ExternalFetchControl` use the streams, and fall back to polling.
- **Tests:** `tests/Unit/LlmExceptionTransientTest`, `tests/Feature/ScenarioPlanning/AiTransientRetryTest`, `tests/Feature/Signals/ExtractionStreamTest`, and `AiStatusStreamTest` (the `fetch` key). They were written before the implementation but first run after it, so they were not seen red.
- **Verification** (Docker through Kiri, context `kiri`, stack on :8085):
  - ESLint 0 warnings; `npm run build` OK; Pint on the changed files (host) fixed line endings only.
  - Larastan L5 on the changed jobs, services and controllers (in `laravel_app`): `[OK] No errors`.
  - New and affected tests: **36 passed** (73 assertions, 77.71 s).
  - Full PHPUnit: **784 passed** (8,770 assertions, 611.64 s).
  - PHP-FPM reloaded, `laravel_queue` restarted, dev DB has 38 users.
- **Browser check** (built-in browser, `localhost:8085`, seed admin):
  - The demo exercise's focal assist was set to failed temporarily. The alert shows the error, "Diminta 30 Nov 2026, 22.13", "Coba lagi" and "Tutup".
  - "Tutup" POSTs `ai-status/focal/dismiss` (200, about 1.5 s on this stack), the alert disappears, and the DB status and error are null. The state was restored afterwards (`suggestion_started_at` null again).
  - The exercise stream's first `status` event (about 1.7 s through nginx) carries the 9 assists, `narrative` and `fetch` (1 external indicator, `completed`).
  - The extraction stream for a completed source sends `status` and then `end` at once.
  - Reloading the page produced no failed request.
  - Not checked in the browser: a live transient retry against a real provider, and a pending extraction or fetch following the stream to completion (covered by PHPUnit only).
- Committed by the user's request: `748653c` (feature and tests), `38367af` (feature paper), `3b17c28` (this entry).
- **CI `composer audit` failure (2026-11-30):** five Symfony advisories published 2026-11-25:
  - http-kernel CVE-2026-133743;
  - mailer CVE-2026-133751 and CVE-2026-133755;
  - routing CVE-2026-133746 and CVE-2026-133754.

  Fixed by `composer update 'symfony/*' --with-dependencies` inside the existing constraints: http-kernel and http-foundation 7.4.25, mailer and routing 7.4.24, plus the related Symfony and contracts patch releases and egulias/email-validator 4.0.5. Only `composer.lock` changed.
  - `vendor/` in the container is owned by root, so `composer install` was run as root.
  - `composer audit` now exits 0; the 5 ignored Laravel 11 advisories are unchanged (known-risks.md R-08).
  - Full PHPUnit after the update: **784 passed** (8,770 assertions, 445.74 s). PHP-FPM reloaded; queue and scheduler restarted.
- **CI browser E2E D2 failure (2026-11-30), caused by this session's retry:**
  - The scripted `[e2e-fail]` client throws `overloaded`, which is now transient. The assist only failed after retries 30 s and 60 s apart, beyond the test's 60 s wait.
  - The failed state shows "Coba lagi" instead of the ask button, which the test still looked for.
  - Fix:
    - retry delays from `ops.ai_retry_delays` (`AI_RETRY_DELAYS`, default `30,60`); `docker/e2e/e2e.env` sets `1,2`;
    - D2 now checks the automatic-retry note, the failure, "Diminta …", "Coba lagi", and "Tutup" bringing the ask button back.
  - Verification:
    - `test_the_retry_delays_come_from_the_configuration` seen red, then `AiTransientRetryTest` 12 passed;
    - `bash scripts/e2e/run.sh`: **32 passed** (4.1 min), D2 in 20.7 s;
    - Pint and Larastan (`app/Jobs`) OK; `npm run lint` OK.
  - `npx eslint tests/browser/ai.spec.js` reports `URL` no-undef on line 37. That line existed before this change, and `tests/browser` is outside the lint scope.

### 2026-11-16 — Session 102 (AI status via Server-Sent Events instead of short polling)

User request: replace short polling of AI calls with SSE for a better UX. Decision: short, capped SSE with a polling fallback.
- **Why capped:** PHP-FPM has 20 workers (`pm.max_children`), and an open stream holds one.

- **Server:**
  - `GET scenario-planning/{project}/ai-status/stream` (`AiStatusStreamController`, `App\Services\Llm\AiStatusStream`), `can('view-scenario')`, organisation-scoped binding;
  - events: a `retry` hint, `status` at the start and on every change (the 9 `{kind}_suggestion_status` plus the framework's `generation_status`), `: ping` every ~10 s, `end` after `ops.sse.max_seconds` (25 s); the browser reconnects;
  - at most `ops.sse.max_streams` (6) streams at once through self-expiring cache locks; above that, 503 with `Retry-After` and the page polls;
  - `X-Accel-Buffering: no`.
- **Browser:**
  - `lib/ai-status-stream.js` (`watchAiStatus`) and `hooks/use-ai-status-stream.js`;
  - `SuggestionControl` (all 9 assists) reloads only when a status changes; narratives (`use-exercise-narratives`) load the result once when the generation is no longer pending;
  - on failure: the old polling.
  - Signal extraction (`IngestionContext`) and external fetch still poll (not exercise jobs).
- **Tests:**
  - `AiStatusStreamTest` 5 passed: headers, events, end, organisation isolation, permission, 503 at the cap;
  - Pint (1 quote fixed), Larastan no errors, ESLint 0 warnings, build OK;
  - Browser E2E on the isolated stack: ai + recovery-ux 8/8; D1 now asserts the page opens `/ai-status/stream` with `text/event-stream` (3/3).
- **nginx check (dev stack = production setup), in the browser:** the `status` event arrived at 1.05 s (not buffered until the end), `end` at 26 s, then the EventSource reconnects (`readyState` 0).
- **Regression caught by the full suite:** the stream called `set_time_limit(max_seconds + 15)`. In tests that is 15 s, and the limit outlived the request, killing later tests ("Maximum execution time of 15 seconds exceeded").
  - Removed: FPM has `max_execution_time = 300`, `usleep` does not count, and the stream ends itself.
  - Full PHPUnit after the fix: **753 passed**, 0 failed (8,714 assertions, 603 s); ESLint 0 warnings.
- **Not committed.**

### 2026-11-14 — Session 101 (final production readiness closure and go-live verification)

Brief: "Final Production Readiness Closure & Go-Live Verification". User decisions:
- VPS commands are run by the user;
- browser E2E uses Playwright with Chromium.

- **State found:**
  - `main` `bb4fa31` (session 100 merged as `134ba1a`); CI #120 and Deploy #58 green;
  - production serves the `bb4fa31` frontend (bundle check), `/up` 200;
  - PR #27 (`d71ec32`, ESLint gate) open, checks green, not merged;
  - Deploy #58's SSH log could not be read in the browser pane (R-15).
- **SSRF / DNS rebinding closed:**
  - `App\Support\Net\OutboundGuard`, injectable `DnsResolver` / `SystemDnsResolver`, `OutboundTarget`, `UnsafeOutboundUrl`;
  - every DNS answer must be public (IPv4/IPv6 and the IPv4-in-IPv6 forms); one bad answer rejects the host;
  - the connection is pinned to the checked IP (`CURLOPT_RESOLVE`; TLS still checks the name);
  - no redirects; https/443 only; 5 MB cap;
  - `guard_outbound` on every client from user or organisation settings; `PublicHttpsUrl` delegates to the guard;
  - tests: `OutboundGuardTest` (unit), `OutboundRequestGuardTest`; `FakeDnsResolver` bound in `TestCase`; mutation check passed.
- **Alerts:**
  - `php artisan ops:alert --test | "<message>"`: synchronous, masked recipient, logged failures without loops;
  - the backup script mails its failures through it;
  - `OpsAlertTest` 4 passed.
- **verify-production.sh:**
  - section 10 verdicts (PASS / WARN / FAIL / SKIP): database boundaries without printing secrets, alert configuration, backup crons and off-server copy, `/up`, `.env` mode, disk and memory;
  - exit 1 on FAIL;
  - git failure → SKIP (a false PASS found by a local dry run).
- **Browser E2E (new):**
  - `playwright.config.js`, `tests/browser` (auth, exercise-journey, ai, recovery-ux: 32 tests);
  - isolated stack `docker-compose.e2e.yml` + `docker/e2e/e2e.env` (throw-away values), `E2eSeeder`, `scripts/e2e/run.sh`;
  - `E2eScriptedLlmClient`, bound only when `APP_ENV=e2e` (`E2eScriptedClientGuardTest`);
  - CI job `browser-e2e`;
  - stack fixes: CLI opcache, MySQL `--skip-name-resolve`, shared storage volume, Git Bash path conversion.
- **Bugs found by the browser E2E and fixed:**
  - the G1 reason was never sent (`Show.jsx` `visit` dropped data);
  - the narrative editor wiped typing on background refreshes (`QuadrantCard.jsx`, `useEffectEvent`);
  - network failures were silent (global Inertia `exception` toast);
  - the exercise dialog discarded unsaved input (`ProjectForm` `onDirtyChange`, `useProjectDialog` `dirty`).
- **CI and deploy:**
  - `permissions: contents: read` in CI;
  - actions on Node 24 (checkout/setup-node v7, upload-artifact v6), runners `ubuntu-24.04`.
  - The blocking `composer audit` caught a new Laravel advisory (`PKSA-yxbx-3c9s-cjt9`, Concurrency); reviewed (unused, CLI-only) and listed.
  - No ruleset protects `main` (R-14).
- **Verification (final tree, developer machine):**
  - PHPUnit **746 passed** (8,690 assertions, 558 s); Larastan whole code base: no errors (300 s); Pint PASS (506 files);
  - ESLint 0 warnings; build OK; npm audit 0 critical; composer audit exit 0;
  - **browser E2E 32/32** on a fresh isolated stack (`scripts/e2e/run.sh`, exit 0, 469 s);
  - shell syntax OK; dev DB 38 users, 0 pending; FPM reloaded, queue restarted.
- **Production:**
  - VPS block 1 handed over (no output yet);
  - blocks 2–7 in `docs/production-readiness/vps-owner-handoff.md` need the merged code.
- **Docs:** production-readiness matrix (RR-01..RR-23), final verification report, runbook (queue, scheduler recovery, E2E), known risks (R-01, R-02, R-13, R-14, R-15 block GO), VPS handoff, AGENTS.md, feature_list note.
- **CI follow-up (2026-11-16):**
  - `main` `7ffa45f` (PR #27 merged) failed CI twice:
    - `composer audit` on the new advisory `PKSA-yxbx-3c9s-cjt9`; the reviewed exception is in the uncommitted `composer.json`;
    - `browser-e2e`: Docker could not mount `docker/e2e/e2e.env` over `/var/www/.env`, because a fresh checkout has no `.env` and the code mount is read-only.
  - Fix: `scripts/e2e/run.sh` creates an empty `.env` placeholder when none exists.
  - Reproduced the CI error with a minimal read-only mount (fails without `.env`, works with the placeholder; the container reads `e2e.env`).
  - Local re-run: `bash scripts/e2e/run.sh` 32 passed (exit 0, 907 s); `composer audit` exit 0.
  - Both fixes reach CI once committed.
- **Second CI run (`browser-e2e` started, 26 passed, F1 failed, C9 flaky):**
  - Cause: the tests click 3-4 times faster in CI, so one test user exceeded the per-user limits `throttle:120,1` / `throttle:60,1,visualization`.
  - F1: the redirect after login answered 429, so the URL stayed on `/login`.
  - C9: the reload after saving answered 429, so no "Setujui" button.
  - Fix: named limiters `app` and `visualization` in `RouteServiceProvider`, read from `config/ops.php` `rate_limits` (defaults 120 and 60 unchanged); `docker/e2e/e2e.env` sets 6000.
  - `RateLimitingTest` 2 new tests, red then green (5/5); Pint PASS; `route:list` shows `ThrottleRequests:app` / `:visualization`.
  - The local Docker Desktop was very slow after its restart, so the full E2E re-run is left to CI.
- **Release gate: NOT PRODUCTION READY — NO-GO** until the VPS owner evidence exists (verification run, MySQL credentials, alert delivery, scheduled and off-server backup) and `main` is protected.
- **Not committed.**

### 2026-11-13 — Session 100 (production readiness remediation and final verification)

Brief: "Production Readiness Remediation & Final Verification" (phases 0–11). Deliverables are in `docs/production-readiness/`: readiness matrix, final verification report, deployment and recovery runbook, known risks.

- **Baseline:**
  - `main` `81fa161` (PR #25) has the same tree as `development` `de6765d`; no open PRs; CI #118 and Deploy #57 green.
  - Full PHPUnit on the baseline: **641 passed, 0 failed** (8,499 assertions, 943 s). The failure noted after session 99 does not reproduce.
- **Fixed, with tests:**
  - **SEC-PR-01, Critical.** The AI connection test sent the platform key to any base URL a user typed (reproduced: 200 from the attacker URL). Fixed in the controller and `LlmClientResolver`.
  - **SEC-PR-02.** SSRF through the AI base URL; new rule `PublicHttpsUrl`.
  - **SEC-PR-03.** An organisation admin could demote or remove a platform operator; `UserPolicy` is now checked.
  - **PI-07.** New `driving_force_ratings.assessed_at` (migration `2026_11_13_000004`, backfilled from the rating history, else `created_at`). All FIRM reports filter on it and the dashboard trend groups on it; "Periode penilaian" has an explanation.
  - **Ops and deploy:**
    - backup lock, space check, checksum;
    - CI-proof gate for manual deploys and push-only `workflow_run`;
    - `post-deploy-check.sh` and the release log;
    - `verify-production.sh` additions.
  - **Dependencies:** 20 Symfony packages updated (8 advisories). The 4 Laravel 11 advisories are listed with reasons, and CI's composer audit now blocks.
- **Tests:**
  - New: `LlmCredentialSafetyTest` (12), `FirmAssessmentPeriodTest` (6), 1 member test.
  - Fixture `ReasoningEngineTest` now backdates `assessed_at` too; assertions unchanged.
- **Verification (final tree):**
  - Full PHPUnit **660 passed, 0 failed** (8,568 assertions, 507 s). The run before the fixture fix was 659 / 1.
  - Larastan whole code base: No errors (337 s). The run before typing the closure had 1 error.
  - Pint: PASS (493 files).
  - ESLint: 0 errors, 57 warnings. Build: passed.
  - npm audit: 0 critical. composer audit: exit 0.
  - Backup script: concurrent runs, tamper, lock timeout and low disk tested in WSL against the dev DB.
  - Dev DB migrated (27 ratings backfilled, 2 moved period, 1 without history); 38 users; FPM reloaded; queue restarted.
- **Production, read-only, browser:**
  - `/up` 200; security headers live (CSP report-only);
  - `.env` / `.git` / logs 404; HTTPS with a valid certificate; session cookie HttpOnly.
  - `verify-production.sh` was not run (it needs the VPS owner).
- **Local browser (user signed in):** the Foresight Radar filter shows "Periode penilaian" with the explanation tooltip; `/visualization/foresight-radar/get-data` returns 200 with 26 forces for the default period; no request on the page fails (the console's 401s came from before sign-in).
- **Not done:**
  - browser E2E A–F;
  - the new deploy gate and post-deploy check are not exercised until the next deploy.
- **Readiness decision:** **CONDITIONALLY READY** (matrix §Gate).
  - Owner actions: R-01 alert mail, R-02 backup cron and off-server copy, R-13 MySQL default credentials, plus running `verify-production.sh`.
  - Engineering: R-04 browser E2E, R-05 CSP enforce, R-06 DNS pinning, R-08 Laravel 12.
- **CI annotations (follow-up, same day):** ESLint 57 warnings → **0**.
  - Config: the jsx-a11y recommended options were being dropped (bare "warn"), which reported correctly labelled checkboxes; the options are now kept, with `depth` and `Input`/`Textarea` as controls (11 false positives).
  - Tooltip badges and the locked stepper step are now `<button>`s instead of `span tabIndex`; `aria-disabled` only on locked steps. Sort-header info icon is a real button. Empty table cells got screen-reader text; `CardTitle` renders its children.
  - `autoFocus` removed where Radix already focuses the first dialog field; kept with a reasoned exception on the sign-in, forgot-password and confirm-password pages and the date picker.
  - 21 hook warnings: 17 dialogs and 1 polling effect use `useEffectEvent` (React 19.3), so the form still resets only when another item opens; `CommentButton`, `ScenarioSimulation` and `use-exercise-narratives` list or inline their real dependencies.
  - Workflows: `actions/checkout@v7`, `actions/setup-node@v7` (Node 24), runners pinned to `ubuntu-24.04`.
  - Enforced: `npm run lint` is `eslint resources/js --max-warnings=0` (user decision), so CI and `verify.sh` fail on any new warning; AGENTS.md updated. Checked: lint exit 0 on the code; a probe with one warning (stdin, no file) exits 1.
  - Verified: `npm run lint` 0 problems; build passes (the 8 Radix sourcemap messages predate this); browser: score dialog shows each force's own values, stepper step 1 not marked disabled, robustness badge keeps its style and tooltip, no console errors.
- **Not committed.**

### 2026-11-13 — Session 99 (product integrity remediation, Phase 1 group 2: PI-03, PI-02, PI-06, gate rationale)

User decisions (all the recommended options): PI-06 offers every firm force except REJECTED/CLOSED; PI-02 confirms library scores per force; the gate reason is optional and required on a warning override; PI-03 withdraws G6/G7 automatically.

- **PI-03:**
  - `StalenessService::frameworkReopened` (both G5 paths: reopen, and withdrawal through an axis) withdraws approved narratives (G6) and responses (G7) row by row, so each is logged. It also flags narratives that have text.
  - `reviewQuadrant('approved')` and response approval refuse a stale artefact (422) until it is edited / kept.
  - Responses page shows `errors.stale`.
  - Test red → green.
- **PI-02:**
  - G3 is refused while an included force still has an unreviewed library copy (`origin=library`, `updated_by` null).
  - New route `assessment.library` ("Pakai nilai library") keeps the copy with the reviewer recorded; origin stays `library`; no migration.
  - Props `libraryPending` / `spreadCount`; the G3 button names the pending count; the dialog mentions wide spreads.
  - 2 tests red → green. 18 fixtures that reached G3 on library copies now press the button over HTTP (`Tests\Support\KeepsLibraryScores`).
- **PI-06:**
  - `library()` and `add()` exclude REJECTED and CLOSED.
  - New `DrivingForceObserver` flags each exercise link (migration `2026_11_13_000002`: `project_driving_forces.stale_since/stale_reason`), and an axis framework, when the firm force's keyword/description/dimension changes, it is rejected or closed, or it is soft-deleted. A merge tombstone is skipped (merge flags its own).
  - Saving the link clears the flag; step 2 shows "Perlu ditinjau".
  - 2 tests.
  - Not done: showing the firm value next to copied scores.
- **Gate rationale (#13):**
  - Migration `2026_11_13_000003`: `project_decisions.artefact_type/artefact_id/rationale`.
  - The scoped `App\Support\DecisionContext` takes the optional reason from the G1, G2, G3, G4 (approve/withdraw), G5 (approve/reopen), G6 review, G7 (approve/reject) and status requests. It is required when `acknowledge_dependency` overrides the G4 warning.
  - `GateDecisionObserver` writes the artefact and the reason; exercise status changes are logged as `ST` (G1 also logs `ST active`).
  - Backcasting stores its reason too.
  - Frontend:
    - `ConfirmDialog withRationale` adds "Alasan (opsional)", used in the G1, G2, G3, G5, G7 and status dialogs;
    - `ApproveUncertaintyDialog` has a reason field, required once the warning is acknowledged;
    - the decision log shows "Alasan".
  - 3 tests; the decision-log test now expects `ST active`.
  - Not done: opening the artefact from the log; no reason field on the G6 review button.
- **Verification:**
  - Pint (whole code base) fixed style; Larastan whole code base: No errors.
  - ESLint 0 errors / 57 warnings (unchanged); `npm run build` passed.
  - Full PHPUnit: **640 passed, 1 failed** (8,478 assertions, 571 s). The failure was `test_every_gate_decision_is_logged_with_its_actor` expecting no `ST active`. After updating it, StrategicResponseTest gave 25 passed. The full suite was not rerun after that fix.
  - Dev DB migrated (2 migrations), 38 users; FPM reloaded; queue restarted.
  - Browser (local):
    - step 3 of the local exercise shows "Pakai nilai library" on its 2 library copies (`libraryPending` 2). That exercise passed G3 before this rule, so the copies stay as they are until reviewed.
    - The "Arsipkan" dialog shows "Alasan (opsional)"; it was closed without archiving.
    - No new console errors; the 401s in the log predate the navigation.
- **Not committed.**

### 2026-11-13 — Session 98 (product integrity remediation, Phase 1 group 1: PI-01, PI-09, PAD-2, PI-10)

- **PI-01:** the exercise status can no longer be set through PUT `scenario-planning.update` (request rule and service assignment removed); only `scenario-planning.status` / G1 change it. Test red (PUT status=monitoring changed the status) → green.
- **PI-09:**
  - `EarlyWarningIndicatorService::complete()`: step 9 is done when owned, accepted, active indicators with 4 directions **together tell both axes apart** (`AXIS_PAIRS`, `axesTold()`).
  - `relevance()` counts accepted, discriminating indicators only.
  - `SignalMatchService` dates AI-matched observations by the source's `published_at`, else the signal's capture date.
  - The step 9 next-action copy says so; `docs/methodology/scenario-relevance.md` updated.
  - Tests: 3 red → green; the PRD-06 test (helper `completeStepNine`) and the journey test (second indicator for axis A, owners) updated.
- **PAD-2 (/scenarios archive):**
  - Routes `scenarios.store`, `scenarios.update`, `scenarios.suggest-axes` removed, together with `ScenarioRequest`, `ScenarioController::store/update/suggestAxes`, and `ScenarioService::suggestAxes/resolveAxes`.
  - `ScenarioPolicy` refuses every change to a stand-alone scenario (no exercise); exercise frameworks keep the exercise policy.
  - `Report/Scenarios.jsx` (540 → 370 lines) is a read-only archive with a link to Scenario Planning.
  - Tests: `Llm/ScenarioTest` runs the 18 narrative-engine tests on an approved exercise framework, plus one archive test. ScenarioHarnessTest is updated (archive cannot be deleted; the exercise owner deletes a draft framework; no edit route). TenantAwareExistsRules drops the removed endpoint; ScenarioFrameworkTest expects 405. The `scenarios.e2e.ts` spec checks the archive.
- **PI-10 (stuck exercise AI jobs):**
  - Migration `2026_11_13_000001`: `suggestion_started_at` JSON, set by a model `saving` hook when any of the 9 `*_suggestion_status` becomes queued.
  - `App\Services\Llm\SuggestionRecovery` marks one past `StaleJob`'s window as failed ("Proses AI terhenti…") with a conditional update, and releases its unique lock. It runs from the new `RecoverLostAiSuggestions` middleware (web group, after binding, GET with an exercise).
  - `uniqueFor = StaleJob::lockSeconds()` on the 9 jobs.
  - Tests: 2 red → green.
- **Verification:**
  - Pint (whole code base) passed.
  - Dev DB migrated (38 users); FPM reloaded; queue restarted.
  - ESLint 0 errors / 57 warnings (unchanged); build passed.
  - Targeted suites green: EarlyWarningIndicator 25, Journey 1, Project 10, Llm/Scenario 19, ScenarioHarness 8, TenantAwareExistsRules 4, ScenarioFramework 17, ScenarioNarrativeReview 12, Staleness 7, ProjectAssessment (PI-10 tests).
  - Full PHPUnit: **633 passed (7,671 assertions)**, 625 s. Larastan on the whole code base: No errors (463 s).
  - Browser (local, owner signed in):
    - `/scenarios` shows the archive note with a link to Scenario Planning, 2 archived scenarios, and no write buttons.
    - On the local exercise both indicators tell the axes apart but have **no owner**, so step 9 is now `in_progress` (was `done`) and "Mulai pemantauan" is gone (only "Arsipkan").
    - Follow-up done the same day:
      - `EarlyWarningIndicatorService::stepNineGaps()` lists what keeps step 9 open: no accepted indicator with 4 directions; indicators without an owner (named); each axis not yet told apart, with its poles. `complete()` uses the same rule, so the page and the stepper agree; an extra unowned indicator no longer blocks a step that is otherwise done.
      - The indicators page shows it in `StepNineGaps.jsx` (page 151 → 147 lines).
      - Test `test_the_indicators_page_lists_what_keeps_step_nine_open` red → green; EarlyWarningIndicatorTest 26 passed; Journeys + WorkspaceTest 5 passed.
      - Pint --test and Larastan (changed files) clean; ESLint clean; build passed.
      - Browser: the local exercise shows "Langkah 9 belum selesai" naming both unowned indicators and axes A (Slow ↔ Fast) and B (Unfavorable ↔ Favorable); no console errors.
- **Not committed.**

### 2026-11-13 — Session 97 (product capability and feature integrity audit, audit only)

- **Baseline:** `main` `46e22d4` = `development` `82a26a6` (identical trees), clean working tree. Production now serves the PR #21 headers: CSP-RO, Permissions-Policy, no versions, no `X-Powered-By` (browser check after the `46e22d4` deploy); OPS-01 is live.
- **Method:**
  - Four read-only investigations in parallel: environmental intelligence and FIRM analytics; the nine-step method; AI, monitoring and decision support; platform, navigation and collaboration.
  - Key claims re-checked directly in the code: status bypass; library copies counted at G3; G6/G7 surviving withdrawal; no notifications; `frequency` unused; relevance indicator filter; `observed_at`; rating `created_at` period; library status filter; no organisation creation; coordinator role.
  - No application code changed; no tests run in this session (the last full suite was 628 green on 2026-11-12).
- **Deliverables in `docs/audit/product-integrity/`:**
  - `product-capability-inventory.md` (≈70 capabilities: A/B/C/D/AI/P);
  - `product-feature-integrity-report.md` (PI-01..PI-20, AI integrity, FIRM vs exercise, orphan table);
  - `product-workflow-traceability.md` (Mermaid diagrams for the domain and workflows A–E, evidence-chain table);
  - `product-methodology-integrity.md` (per step and per mechanism);
  - `product-gap-roadmap.md` (3 phases, acceptance criteria, sizes, executive assessment, maturity, direction).
- **Main findings:** no P0. The P1 items:
  - status bypass through PUT update (PI-01), left by the PRD-06 change of 2026-11-12;
  - G3 passes on library-copied scores (PI-02);
  - G6/G7 survive upstream withdrawal and stale artefacts can be approved (PI-03);
  - monitoring never notifies a person (PI-04);
  - the narrative → implication evidence chain breaks (PI-05);
  - silent drift between the firm library and the exercise (PI-06);
  - FIRM period filter on rating `created_at` (PI-07, needs a product decision);
  - legacy `/scenarios` still writable (PI-08);
  - weak step 9 completion and relevance (PI-09);
  - stuck exercise AI jobs (PI-10).
- **Assessment:** scenario planning platform with an evidence library; method coherent in structure, partial in substance; monitoring is a register (maturity 2); coherence 2.
- **`feature_list.json` not changed:** its "passing" means tests pass. The audit statuses live in the inventory and are not test evidence of a change.
- **Decision PI-07 (product owner):** the FIRM period means "rated in the period". The implementation must use the latest rating activity, not `created_at`, because re-ratings update the same row.
- **Architecture decisions** (`docs/audit/product-integrity/product-architecture-decisions.md`):
  - PAD-2: `/scenarios` becomes a read-only archive.
  - PAD-3: the Dashboard tabs are kept as they are.
  - PAD-4: one firm-lifecycle board replaces the 5 governance pages.
  - PAD-5: the Knowledge Graph is simplified (filters, scope, own permission).
  - Still open: participant roles; firm forces allowed in an exercise; the analyst role; organisation provisioning.
- **Next:** targeted remediation, Phase 1 (roadmap items 1, 4, 5, 6 first; then 3, 2, 7 with 13; item 8 as decided in PAD-1).

### 2026-11-13 — Session 96 (Deploy #55 failed; backups run on production)

- **On production, by the owner:** the backup dir is now 700 and the files 600; the empty `db-20261112-123050-9ae54b4` was removed. `backup-database.sh scheduled` → `db-20261113-054035-scheduled.sql.gz` (28,179 B, 2 s); `--check` OK. **Cron not installed yet.**
- **Deploy #55 (`257b3b1`) failed** after `view:cache`, at the new inline 4b/4c block; no output between them, so the exact line is unknown.
  - The new backup step ran inside the deploy: `db-20261112-182635-9530561`, 28,142 B.
  - Migrate: nothing to migrate.
  - Production is half-deployed: no FPM reload or queue restart, and the security headers are still missing (browser check). No PHP app code changed since `9530561`.
- **What was tried:** emulating appleboy `script_stop` per-line checks. The `else` hypothesis was disproved (the else branch did not exit in the emulation). A `\` continuation does break under per-line checks.
- **Fix (uncommitted):**
  - New `scripts/ops/apply-runtime-config.sh`: `set -e`, a running-container guard, PHP reload or recreate, `compose run` nginx test, nginx reload or recreate, hash re-check (exit 1 on mismatch).
  - `deploy.yml` calls it in one line. The step has no multi-line `else` and no `\` continuations (scan: 0 risky lines; `openssl` joined into one line).
  - Runbook §3 updated.
- **Verification:**
  - `bash -n` OK and the YAML parses.
  - Guard: with Docker Desktop unreachable, the script printed "container laravel_app is not running … nothing applied", exit 1.
  - **After Docker Desktop restarted (local), all paths tested:**
    1. Same files: PHP-FPM reload, `compose run` `nginx -t` ok, nginx reload, both hashes match, `nginx live config: 2`, `expose_php` Off, exit 0.
    2. nginx differs (forced with `NGINX_HOST_FILE`): `laravel_nginx` recreated and back up. The final check reported `ERROR: nginx config differs`, exit 1 — expected, because the variant file is not the mounted one; this proves a mismatch is never reported as success.
    3. Normal run again: exit 0.

    Browser check of `localhost:8080/login`: 200, `Server: nginx`, no `X-Powered-By`, CSP-RO and Permissions-Policy present.
- **Next:** commit and merge, and watch the deploy print `[4b/5]`, `[4c/5]`, `nginx live config: 2` and `matches the repository`. Then check the production headers in the browser and install the cron job (runbook §4b).

### 2026-11-13 — Session 95 (OPS-02/03 tooling: scheduled and off-server backups)

- New `scripts/ops/backup-database.sh`, the single backup script; `deploy.yml` now calls it instead of the inline dump.
  - App credentials from `.env`; dir 700 / files 600 / `umask 077`.
  - `.partial` until "Dump completed"; log with size, sha256 and duration.
  - Age retention: 14 days, minimum 3 valid dumps, only after success.
  - Optional verified rclone off-server copy (`OFFSITE_REMOTE`); `--check` for age and completeness (`MAX_AGE_HOURS` 26); optional `BACKUP_PING_URL`.
  - Optional owner settings in `~/.config/foresight-backup.env`.
- Runbook §4b: cron lines (daily 01:15 WIB = 18:15 UTC; check every 6 h), off-server options (rclone `crypt` recommended, provider snapshots, scheduled pull), restore from the off-server copy, dead man's switch.
- **Verification (local Docker, scratch dir):** 9 scenarios passed:
  1. success, 3 s;
  2. `--check` OK;
  3. invalid label refused;
  4. failure: exit 1, 1 valid + 1 `.partial`;
  5. the next success removed the `.partial`;
  6. retention: 7 → 3 (the 4 dumps aged 20 days removed);
  7. off-server set without rclone: exit 1, local dump kept;
  8. stale 30 h: `--check` exit 1;
  9. empty dir: `--check` exit 1.

  Also: `bash -n` OK, deploy YAML parses. Test files removed.
- **Not done (needs the owner):** install the cron job on the VPS; choose and configure off-server storage. Then run the script by hand once and restore the off-server copy in the recovery stack (runbook §5).

### 2026-11-13 — Session 94 (production verification and recovery rehearsal)

- **Access, as decided by the product owner:**
  - The owner ran the read-only `scripts/ops/verify-production.sh` on the VPS and pasted the output.
  - Production signed-in checks were not done (no session in the panel). GitHub step logs were not read (no sign-in).
- **Production state:**
  - Server on `main` `2d202e7` (= CI #105, Deploy #53 via `workflow_run`), clean tree, no pending migrations.
  - 5 containers Up; disk 14 %; DB 55 InnoDB tables, 4 MB.
  - `ops:failed-jobs` runs hourly; daily logs active; 0 failed jobs.
- **OPS-01 (P1, verified):** the PR #21 nginx and PHP config never went live.
  - Single-file bind mounts keep the old inode after `git merge` (host vs container hashes differ; Permissions-Policy 2 vs 0). Production still sends `X-Powered-By` and the nginx version, with no CSP or Permissions-Policy.
  - Fix in `deploy.yml`: hash compare, `docker compose run --rm --no-deps -T nginx nginx -t`, recreate on difference, print the live count. Tested locally.
- **Backups:**
  - Latest `db-20261112-152935-d34343a.sql.gz` (28,141 B, sha256 `f60b0158…`) is complete and consistent.
  - Findings: files world-readable (OPS-04); the failed 20 B dump of #51 is kept (OPS-05); backups only at deploy (OPS-02, P1); no off-server copy (OPS-03, P1).
  - `deploy.yml` now uses `chmod 700`/`600`, `umask 077`, and writes `.partial` before renaming. Tested locally: a failed dump exits 2 and leaves only `.partial`.
- **Recovery rehearsal (isolated, local):**
  - New `docker-compose.recovery.yml`, `docker/recovery/recovery.env` and `scripts/ops/restore-rehearsal.sh`.
  - The production backup was copied by the owner with `scp` (host key checked) and its checksum matched.
  - Restore 12.6 s; 55/55 tables; 63 migrations; 165 foreign keys with 0 orphans; counts equal live production.
  - Restored app: 37/37 critical pages 200 with a recovery-only account.
  - Previous release `d34343a` (worktree): served in 19 s, 37/37 pages 200.
  - Runbook restore (app user) over a populated DB: 20.8 s.
  - Alert flow end to end: error log plus mail to the test address, no payload.
  - Tooling defects found and fixed (OPS-14): `php artisan serve` read the dev `.env`; the project reads `CACHE_DRIVER`.
  - Afterwards the stack, volume, worktree, the backup copy and the test files were removed.
- **Docs:**
  - New: `docs/audit/production-verification-report.md`, `backup-integrity-report.md`, `recovery-rehearsal-report.md`, `docs/guidelines/production-operations-runbook.md`.
  - `deployment-and-rollback.md`: restore with the app user (OPS-06).
  - Checklist §7 (statuses) and backlog OPS-01..14.
- **Assessment:** RECOVERY VERIFIED, not yet operationally ready.
- **Not committed.** Needs the owner:
  1. Commit and merge, then watch the deploy apply OPS-01 (log line `nginx live config: 2 …`).
  2. On the server: `chmod 700 ~/foresight-backups && chmod 600 ~/foresight-backups/db-*.sql.gz`, and delete the 20 B file.
  3. Set `OPS_ALERT_EMAIL`.
  4. Decide on scheduled and off-server backups, monitoring, and RPO/RTO targets.

### 2026-11-12 — Session 93 (PRD-04 logging and failed-job alert, PRD-03 security headers)

- **PRD-04 logging:**
  - `config/logging.php`: `stack` uses `LOG_STACK` (default `daily`), with `LOG_DAILY_DAYS` (default 14). `.env.example` documents both.
- **PRD-04 failed-job alert:**
  - New command `ops:failed-jobs` (`app/Console/Commands/CheckFailedJobs.php`), scheduled hourly in `routes/console.php`.
  - It logs the last hour's failed jobs as one error (job names and counts, no payloads) and mails a summary when `OPS_ALERT_EMAIL` (`config/ops.php`) is set.
  - Test: `tests/Feature/Reliability/FailedJobsAlertTest.php`, 4 tests, red before (no command) and green after.
- **PRD-03:**
  - `docker/nginx/default.conf`, both server blocks: `Permissions-Policy`, `Content-Security-Policy-Report-Only`, `server_tokens off`, `fastcgi_hide_header X-Powered-By`.
  - `docker/php/local.ini`: `expose_php = Off`.
  - `deploy.yml`: `nginx -t` and `nginx -s reload` after the FPM reload, because `compose up` does not reload a changed mounted config.
- **Verification:**
  - Pint passed; Larastan on the command: no errors; `schedule:list` shows `0 * * * * ops:failed-jobs`.
  - `nginx -t` passed locally, then nginx reload and an `laravel_app` restart.
  - Browser (login page): CSP-Report-Only and Permissions-Policy present, `Server: nginx` without a version, no X-Powered-By, no CSP report in the console. Authenticated pages were not checked (the local session expired).
  - Reliability and Security test folders: 72 passed (259 assertions, 186 s).
- **Not committed, not deployed.** On production: do not pin `LOG_STACK=single` in `.env`, and set `OPS_ALERT_EMAIL` plus a working mailer for mail alerts.

### 2026-11-12 — Session 92 (first CI-gated deploy: backup step failed, fixed)

- **What happened:** the first `deploy.yml` run after merging to `main` (`88bc5fd`) passed the CI gate, fast-forwarded the server and ran `composer install`. The dump then failed: `mysqldump: Got error: 1045: Access denied for user 'root'@'localhost'`. `script_stop` ended the deploy **before `migrate`**, the caches, the PHP-FPM reload and the queue restart. No migration was pending (none since `9ae54b4`).
- **Production after the failed run:** the new code files and frontend bundle are in place, but PHP-FPM still serves the previous bytecode and route cache (`opcache.validate_timestamps=0`) until a deploy completes.
- **Fix (`deploy.yml`):** the dump reads `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` from the server's `.env`, passes the password as `MYSQL_PWD`, and connects over TCP to 127.0.0.1. It uses `--single-transaction --no-tablespaces --triggers` and checks the "Dump completed" last line. The cause: `MYSQL_ROOT_PASSWORD` only applies when the volume is created and does not match production.
- **Verification:**
  - YAML parses.
  - The `.env` parser was tested on plain, double-quoted and single-quoted values.
  - The same mysqldump flags on local MySQL produced a complete dump and passed the check; a user without rights failed with exit 2, so the deploy would stop.
- **Not committed.** Runbook, checklist (O1 PASS, O2 open until a re-run writes a dump) and backlog updated.
- **Next:** commit and push to `main`. Watch the deploy: the backup line should show `Database backup: ~/foresight-backups/...`, followed by `Nothing to migrate`, the FPM reload and the queue restart.

### 2026-11-12 — Session 91 (production readiness validation, Phase 6: re-verification and decision)

- **Commands and evidence:**
  - `docker exec laravel_app composer verify`: Pint PASS and Larastan "No errors" on the whole code base. PHPUnit was stopped by Composer's 1,200 s process timeout with no failure up to `ProjectTest`.
  - `docker exec laravel_app php artisan test`: **628 passed (7,581 assertions)**, 1,288 s.
  - `npm audit --audit-level=critical`: exit 0; 4 moderate, 6 high.
  - ESLint and build were already green after the last frontend change.
- **Concurrency re-run (SEC-14):** local MySQL, signed in as Roozy. A fresh "[QA] Paralel G1" exercise got three simultaneous G1 confirms; all three answered with a redirect, and one "G1 approved" was logged (two before PRD-11). The exercise was soft-deleted; 38 users.
- **Production state:** runs `7b9b75c` (fix group 1, deployed by the old `development` trigger). Confirmed from `/build/manifest.json` and the bundles: the PRD-14 hint is present, while the group 2–3 UI and the status route are absent.
- **Not done:** production behaviour re-checks and the live AI re-check (production session expired).
- **Deliverables:** `docs/audit/production-readiness-checklist.md` (new), report §8 with the decision, backlog statuses.
- **Decision:** CONDITIONALLY READY (conditions in the checklist §6).

### 2026-11-12 — Session 90 (production readiness validation, Phase 5 fix group 3: product decisions PRD-10, 06, 07, 01)

- **Decisions (product owner, 2026-11-12, all recommended options):**
  - PRD-10: contributor required for observations;
  - PRD-06: the coordinator sets monitoring / archived;
  - PRD-07: "ahead" label, and an unedited template is not "started";
  - PRD-01: deploy from `main` after CI, with a database backup.
- **PRD-10:** `ScenarioPlanningProject::recordsObservationsFrom()` guards the observation store, confirm, delete (own) and `canRecord`. Comments and individual scores keep `acceptsInputFrom`. `test_observation_rules`: red before (302), green after.
- **PRD-06:** `POST scenario-planning/{project}/status` with `ScenarioPlanningProjectService::changeStatus` (active ↔ monitoring after step 9 ↔ archived). Overview buttons with confirmation in `ExerciseStatusControl.jsx`; `Show.jsx` is 144 lines. The G1 flash now names step 2 (PRD-17 leftover).
- **PRD-07:** `steps()` returns `ahead`; `StepList` shows "lebih dulu dari langkah sebelumnya"; an unedited template does not start step 6. Tests red before, green after.
- **PRD-01:** `deploy.yml` runs on `workflow_run` of the CI gate (main, success only), deploys the exact tested SHA with `merge --ff-only`, and dumps MySQL to `~/foresight-backups` before `migrate`. Runbook in `docs/guidelines/deployment-and-rollback.md`; AGENTS.md notes it. The YAML parses; it has **not run on GitHub or the server yet**.
- **Verification:**
  - Test runs, all passing:

    | Test file | Result |
    |---|---|
    | `EarlyWarningIndicatorTest` | 24 passed |
    | `ScenarioNarrativeReviewTest` | 12 passed |
    | `ProjectTest` | 9 passed |
    | `WorkspaceTest` | 3 passed |
    | Journeys (run before the PRD-07 change) | 2 passed |
  - Pint passed; ESLint 0 errors / 57 warnings; `npm run build` passed.
  - Local browser:
    - step 9 shows the "lebih dulu" label;
    - step 6 (template only) shows `available`;
    - "Mulai pemantauan" → confirmation → Pemantauan, then "Aktifkan kembali" → Aktif (local data restored).
  - Larastan on the 5 changed PHP files: No errors. Full suite not run.
- **Next:** Phase 6 — the full suite, a parallel G1 re-run on MySQL, the readiness checklist and the final assessment; the first CI-gated deploy as the PRD-01 dry run.

### 2026-11-12 — Session 89 (production readiness validation, Phase 5 fix group 2: PRD-17, 18, 19, 20)

- **PRD-17:** G1 dialog and overview name "langkah 2 (driving forces)", G2 dialog and note "langkah 3 (skor)" (`Show.jsx`, `DrivingForces.jsx`); G5 "5–9" was already correct.
- **PRD-18:** confirmation dialogs before G5 (`Framework.jsx`, still 148 lines) and G7 (`ResponseCard.jsx`).
- **PRD-19:** `FormDialog` prop `dirty` asks "Buang perubahan?" (new `DiscardChangesDialog`); new hook `hooks/use-draft.js`. Wired into the response, indicator, implication, condition and observation dialogs and the quadrant narrative sheet (`QuadrantCard.jsx`).
- **PRD-20:** Signals page, ingest form and review form labels and validation messages in Indonesian. The sidebar entry and page `<title>` are unchanged. Toast after adding forces: no change, because the controller already flashes and `flash-toast.js` shows it; the E2E observation was probably missed.
- **Verification:**
  - ESLint 0 errors / 57 warnings (unchanged); `npm run build` passed.
  - Local browser (Roozy, exercise "Elektrifikasi Kendaraan 2030"):
    - response dialog with typed text → Batal and Escape show "Buang perubahan?", "Lanjut mengisi" keeps the text, "Buang" closes;
    - G7 "Setujui" shows the confirmation (cancelled, nothing approved);
    - Signals tabs, headers, ingest labels and submit text are Indonesian, with no console errors.
  - **Not checked in the browser:** G1, G2 and G5 dialogs (the local exercise has passed them; reopening G5 would flag downstream work) and the add-forces toast. No PHP changed, so PHPUnit was not re-run.
- **Next:** decisions on PRD-01, 06, 07, 10; then Phase 6 (full suite, parallel G1 re-run on MySQL, checklist, assessment).

### 2026-11-12 — Session 88 (production readiness validation, Phase 5 fix group 1: PRD-11, PRD-16, PRD-14)

- **PRD-11:** new `App\Support\RowLock::run()` (transaction + `lockForUpdate` + reload) around G1 `ScenarioPlanningProjectService::confirm`, G2 `ProjectDrivingForceService::confirm`, G3 `ProjectAssessmentService::confirm`, G6 `ScenarioNarrativeService::reviewQuadrant`, G7 `StrategicResponseService::approve`; a gate already in the requested state is a no-op. Test `StrategicResponseTest::test_a_gate_passed_twice_from_stale_copies_is_logged_once`: red before (duplicate decisions), green after.
- **PRD-16:** threshold stale reason "(> 10, nilai 11)" without "; " (`IndicatorThresholdService`). Assertion added to `EarlyWarningIndicatorTest`: red before, green after.
- **PRD-14:** timeout not changed. Successful Gemini calls in the dev database took 193 s and 253 s; Gemini already has no retries. Waiting hint added to `SuggestionControl.jsx`. **Not checked in the browser** (needs a local login and a running AI call).
- **Verification:**
  - `StrategicResponseTest` 22 passed; `EarlyWarningIndicatorTest` 23 passed; `ProjectTest` 9, `ProjectDrivingForceTest` 12, `ProjectAssessmentTest` 15, `ScenarioNarrativeReviewTest` 12 and `ForesightExerciseJourneyTest` 1 passed (245–665 s each, host under load).
  - Pint `--test` app + tests PASS; Larastan on the 7 changed PHP files: no errors; ESLint 0 errors / 57 warnings; `npm run build` passed (4 min 51 s).
  - FPM reloaded, queue restarted; dev DB 38 user rows.
  - **Not run:** the full PHPUnit suite (a folder run was stopped after 23 min at the user's request), and the parallel MySQL re-run of SEC-14.
- **Next:** fix group 2 (PRD-17, 18, 19, 20); decisions pending on PRD-01, 06, 07, 10; Phase 6.

### 2026-11-12 — Session 87 (production readiness validation, Phase 4: reliability, usability, browser E2E)

- `docs/audit/production-reliability-report.md`. On production, through the browser: exercise "[QA PROD] Transisi Energi Industri 2032" (`cf0bfccc-…`) taken from Step 1 to Step 9 (all steps done, G1–G7 once each, threshold crossing flagged framework, quadrants and response, report complete). Narratives written by hand (AI needs linked evidence; extraction could not run).
- Gemini overloaded (HTTP 503) all session: focal review, force candidates, pole critique, extraction and retry failed cleanly with clear messages; waits up to ~4 min. Live AI output NOT TESTED.
- Edge cases: invalid invitation 404 page; 419 page "Sesi Kedaluwarsa"; retry while running refused; Escape discards forms without warning.
- Findings PRD-14, 16–20; PRD-12 limited to direct API calls.
- **Test data left in production:** the [QA PROD] exercise and the [QA PROD] source (failed, no signals).
- **Next:** Phase 5 (remediation of verified issues: start with PRD-11, PRD-16, PRD-14; decisions needed for PRD-01, PRD-06, PRD-07, PRD-10).

### 2026-11-12 — Session 86 (production readiness validation, Phase 3: security and integrity)

- `docs/audit/production-security-report.md`: 17 scenarios. Production (Developer, one organisation): CSRF 419, unknown ids 404, no secrets in props, session cookie HttpOnly. Local Docker with three temporary QA accounts in two organisations (created and deleted, dev DB back to 38 users): cross-organisation reads and writes 404, foreign dimension/user ids 422, viewer 403 on 11 writes and no action buttons.
- Findings: PRD-10 (viewer can record observations, decision), PRD-11 (duplicate gate decisions under concurrency; `confirm()` has no lock), PRD-12 (duplicate create under concurrency), PRD-13 (cross-organisation untestable on production). No P0.
- **Next:** Phase 4 (reliability, usability, browser E2E of the nine steps on production with a [QA PROD] exercise and real AI).

### 2026-11-12 — Session 85 (production readiness validation, Phase 2: workflow mapping)

- `docs/audit/production-workflow-matrix.md` (nine steps + eleven supporting journeys, three validation columns). Production read-only: every step page of the test exercise 200, gate log complete, Gemini key active. New observations PRD-06..09 in the backlog.
- **Next:** Phase 3 (security and integrity) needs a second organisation with an account and viewer/admin accounts in ProNext Hub; the product owner signs in when asked.

### 2026-11-12 — Session 84 (production readiness validation, Phase 1: baseline)

- **Brief:** production workflow validation and reliability audit (six phases, stop after each). Decisions: production (https://foresight-radar.id) doubles as staging; the agent drives the built-in browser; real AI calls allowed on test data; test records prefixed [QA PROD]; the product owner signs in.
- **Done (read-only):** production runs current `main` (Ziggy routes identical to local minus Ignition); front-door headers checked; deploy workflow, compose services, queue, scheduler, logging and session config reviewed.
- **Artefacts:** `docs/audit/production-readiness-report.md` (Phase 1), `docs/audit/production-remediation-backlog.md` (PRD-01..05, all observed, none validated by test yet).
- **Next:** Phase 2 (workflow mapping) needs the product owner signed in to production, plus a second organisation and viewer/admin accounts for the boundary tests.

### 2026-11-12 — Session 83 (backlog round)

- **AUD-14:** User Management is the platform operators' tool (decision recorded); `UserController::create` assigns the creator's organisation or the operator's workspace and refuses without one. Test `UserManagementTenantTest`.
- **AUD-16:** test runs all 12 job `failed()` handlers for another organisation with no tenant context; each marks its own row and creates nothing.
- **AUD-22:** removed `settings.ai.*` (redirect for `/settings/ai`), knowledge-graph `/index` and `/get-data` (test moved to `/data`), `user-management.user.profile.*`; `scenarios.update` kept (tested).
- **AUD-23:** sidebar entry "User Management" (Governance, `view-user`).
- **AUD-26:** removed `Pages/Welcome.jsx`, `ui/scroll-area.jsx`, `ui/separator.jsx`, `types/foresight.ts`; the `typecheck` script and its `verify.sh`/CI steps went with the last `.ts` file (AGENTS.md updated).
- **AUD-18:** 49 unused-variable warnings removed (imports, `React` namespace imports, dead props/state; no behaviour change); 57 warnings remain.
- **Decisions:** AUD-15 accepted (email is the global identity); AUD-21 kept (dashboard tabs); AUD-24 split-when-touched policy (18 pages listed).
- **Open:** AUD-19 browser e2e (token budget decision).
- **Note:** Python edits on Windows had written CRLF line endings into some files; normalised back to LF.

### 2026-11-12 — Session 82 (backlog AUD-18: ESLint)

- Added `eslint.config.js` (flat config) and `npm run lint` (`eslint resources/js`); dev dependencies `eslint@9`, `@eslint/js@9`, `eslint-plugin-react`, `eslint-plugin-react-hooks`, `eslint-plugin-jsx-a11y`, `globals`. `route` is declared as a global (Ziggy).
- Severity: errors for JS mistakes, rules of hooks and React rendering mistakes; warnings for hook dependencies, unused variables and jsx-a11y. react-hooks 7's preset also enables React Compiler rules; only the two classic rules are on, to avoid a flood on older code.
- Fixed the 7 errors: `I18nProvider` (hooks after an early return, moved to `I18nRoot`), `use-comments.js` (global `axios`), `Signals/ReviewForm.jsx` (regex escape).
- Wired into `verify.sh` (step 4b) and CI (after typecheck). AGENTS.md updated.
- Remaining: 108 warnings (51 unused variables, 21 hook dependency lists, accessibility); fix when a file is touched.

### 2026-11-12 — Session 81 (backlog AUD-13)

- `SignalExtractionService::extract()` keeps the LLM call outside the transaction; the new `store()` records the `AiGenerationRun` inside the transaction with the signals, so a rollback removes both. On a storage error the call is recorded as `failed` (`storage_failed: …`) and the exception reaches `ExtractSignals`, whose `failed()` marks the source failed (retryable).
- Test: `test_a_storage_failure_leaves_no_completed_run_without_signals`.

### 2026-11-12 — Session 80 (audit unit U7: end-to-end journeys and final verification)

- **Scope:** AUD-20, Scenarios A and B of the brief.
- **Journey A** (`tests/Feature/Journeys/ForesightExerciseJourneyTest.php`): one organisation, one exercise, Steps 1→9 through the page routes with `FakeLlmClient`: G1–G5, conditions, narratives in the exercise citing an accepted signal, G6, implications linked to forces and conditions, a response linked to an implication and a condition (G7), an indicator with a numeric threshold; all nine steps `done`; a crossing observation creates one event and flags the framework and the response; relevance reads the quadrants; the gate log is G1, G2, G3, G4×2, G5, G6×4, G7 with one actor; the report opens; a second exercise of the same organisation sees and changes nothing of the first (404).
- **Journey B** (`tests/Feature/Journeys/TenantIsolationJourneyTest.php`): organisation B (same permissions) gets 404 on 14 pages and 11 writes of A's exercise, on A's signal source (read and retry) and on A-scoped dashboard data; B's lists are empty; nothing of A changed.
- **Findings:** none in the application. Three wrong assumptions in the first draft of the tests were corrected (see the evidence row).
- **Final verification:** full PHPUnit 622 passed; Pint PASS; Larastan full no errors; build PASS; npm audit 0 critical. Browser e2e not run (agentic runner).
- **Host note (U6/U7):** another project's `pytest` and OneDrive sync slowed the machine for part of the session; the final suite ran on a free host.

### 2026-11-11 — Session 79 (audit unit U6: propagation into Steps 7–9)

- **Scope:** AUD-07, AUD-08.
- **Data:** `stale_since`/`stale_reason` on `scenario_implications` and `early_warning_indicators` (migration `2026_11_11_000004`).
- **Rules (`StalenessService`):** `markFramework` also flags Steps 7–9 (`markDownstream`) unless called with `downstream: false` (threshold crossings, which flag responses only); `frameworkReopened` from `ScenarioFrameworkService::reopen` and `ScenarioPlanningProject::withdrawFrameworkApproval`; `implicationChanged` on implication edit/delete flags the responses that rely on it; narrative regeneration of a filled quadrant flags its implications. Edits clear an implication's or indicator's own flag; acknowledge also clears implications and indicators; responses keep their per-response keep. `present()` adds `downstream` counts.
- **Gate:** `StrategicResponseService::approve` requires all four narratives approved (G6).
- **UI:** `StaleTag` on implication items and indicator cards; `StaleBanner` lists flagged Steps 7–9 items; the responses page shows the G6 error.
- **Decision log:** review flags are not logged as decisions (G5 withdrawal already is).
- **Environment:** another project's `pytest` and OneDrive sync kept the host CPU near 94%; PHP in Docker ran ~10× slower. Not stopped (not this session's process).

### 2026-11-11 — Session 78 (audit unit U5: explainable scenario relevance)

- **Scope:** AUD-06.
- **Rule:** `EarlyWarningIndicatorService::relevance()` counts each active indicator once, by its latest accepted directional observation inside 12 months (`RELEVANCE_WINDOW_MONTHS`); older ones are `outdated`. Rising against falling contradicts; stable against a moving expectation (or the reverse) is unclear; qualitative/unset expectations do not count. Per quadrant: counts, a reading (menguat / melemah / belum jelas) and the indicators behind it (direction, date, expectation, verdict, threshold crossing). `leading` as before (highest positive unique net). Output keys changed: `observations` became `counted` (+ `outdated`, `window_months`, `since`, `unclear`, `reading`, `indicators`).
- **UI:** `RelevancePanel` shows the reading, counts, an expandable reason list and "Hitungan, bukan probabilitas" with the rule as a tooltip.
- **Docs:** `docs/methodology/scenario-relevance.md` (inputs, rule table, explanation, limits).
- **Not done:** relevance on the report and compare pages (they never showed it); full suite after U5.

### 2026-11-11 — Session 77 (audit unit U4: threshold engine)

- **Scope:** AUD-04, AUD-05.
- **Data:** `early_warning_indicators.threshold_operator` (gt/gte/lt/lte) + `threshold_value`; `threshold_rule` stays as the note. Table `indicator_threshold_events` (unique per observation, kind numeric/manual, rule, observed value and date, `closed_at`).
- **Logic:** pure `App\Support\ThresholdEvaluator`; `IndicatorThresholdService::evaluate()` on manual store and on confirmation of a proposal (World Bank or AI match). The client flag is ignored for a numeric indicator; a qualitative indicator's flag needs a note. A crossing flags the framework, its quadrants and every strategic response of the exercise (`StalenessService::markResponses`) with a reason naming indicator, rule, value and date. Deleting the observation closes its event; flags stay.
- **UI:** `IndicatorDialog` threshold section; `ObservationDialog` shows a preview of the server's decision for numeric indicators, the flag + note hint for qualitative ones; `ThresholdEvents` on the indicator card. Domain helper `crossesThreshold` (preview only).
- **Found:** the default composite index name exceeded MySQL's 64 characters (SQLite tests do not check); named explicitly.
- **Not done / not verified:** full suite after U4; the numeric preview in the browser; AI indicator proposals still propose only the text rule (a person adds operator and value).

### 2026-11-11 — Session 76 (audit unit U3: Step 6 inside the exercise)

- **Scope:** AUD-01, AUD-02, AUD-03, AUD-25.
- **Routes and page:** `scenario-planning.narratives.{index,state,generate,quadrant,review}` (`ExerciseNarrativeController`), `Pages/ScenarioPlanning/Narratives.jsx` (111 lines) with `NarrativeGenerateBar`, `NarrativeEvidence`, `NarrativeRevisions`, `hooks/use-exercise-narratives.js`; reuses `QuadrantCard`. `SCOPED_ROUTES[6]`; Step 6 has no global module any more.
- **Shared logic:** quadrant edit and review moved into `ScenarioNarrativeService::updateQuadrant()/reviewQuadrant()`; the scenario payload into `ScenarioPresenter`; `ScenarioController` delegates, so `/scenarios` behaves the same.
- **Rights:** `ScenarioPolicy::update` defers to `ScenarioPlanningProjectPolicy` for an exercise framework (owner/creator/admin), on both pages.
- **Revisions:** table `scenario_narrative_revisions`, `ScenarioNarrativeRevision::capture()` before an edit that changes title/narrative/implications and before a regeneration of a filled quadrant. Found by the new test: an edit without `implications` counted as a change every time.
- **Navigation:** "Scenarios" removed from the sidebar (route kept); links in Framework, Show, Conditions (next) and Implications (back) go to Step 6. `WorkspaceTest` updated for the sidebar decision.
- **Larastan:** first attempt timed out (ran alongside the full suite); rerun found one undefined-property access in `ScenarioNarrativeRevision::capture()`, fixed with `getAttribute()`; final run no errors.
- **Not done / not verified:** browser AI generation (would call the real provider); another organisation's access (U7); citation rows are still rewritten on regeneration (the revision keeps cited ids and typed statements).

### 2026-11-11 — Session 75 (audit unit U2: stale job states and migration safety)

- **Scope:** AUD-09, AUD-10, AUD-11, AUD-12 from `docs/audit/2026-11-11/technical-audit.md`.
- **Stale job states (AUD-09):** new `App\Support\StaleJob`. QUEUED is lost after `queue.stale_queued_after` (900 s, env `QUEUE_STALE_QUEUED_AFTER`); PROCESSING only after the job timeout + 60 s, so a job still allowed to run is never shown failed.
  - `SignalExtractionService::progress()` marks a lost source FAILED with a reason, by a conditional update (a job that claimed it meanwhile wins). `retry()` accepts FAILED or lost and releases the old job's unique lock before dispatching.
  - `ExternalIndicatorService::fetchState()` (used by the indicator register) shows a lost fetch as failed; `queue()` re-queues it.
- **Atomic claims (AUD-10):** `extract()` and `FetchIndicatorSource` move QUEUED→PROCESSING with a conditional update; a duplicate job, or one for a failed or completed row, does nothing. Both jobs set `uniqueFor`. Completion clears `extraction_error` by query (Eloquent skipped the null because it was already null in memory: found by the new test). The `failed()` handlers update by key and only while pending.
- **Migration (AUD-11):** owner = lowest organisation not deleted; the FK swap checks the current delete rule first, so a rerun does nothing; `down()` runs `downBlockers()` first and stops before any change unless every organisation's taxonomy equals the owner's.
- **Dimension delete (AUD-12):** transaction + `lockForUpdate` on the dimension row before counting usage.
- **Changed wording:** the extraction failure messages now say "coba lagi dari halaman Sinyal" (retry exists since Session 71); one assertion in `LlmSignalExtractionTest` updated.
- **Verified after the Larastan fix:** Larastan on `SignalExtractionService` and `DimensionService`: no errors; `SignalExtractionRecoveryTest` + `DimensionMigrationSafetyTest` + `DimensionSettingsTest`: 22 passed (124 assertions, 125.15s).
- **Not done / not verified:** full PHPUnit suite; a full `down()` that changes the schema; row-lock behaviour on MySQL (the tests use SQLite).

### 2026-11-11 — Session 74 (comprehensive audit, unit U1: audit deliverables and harness truth)

- **Request:** a comprehensive product, methodology, architecture and engineering audit with remediation. The work is staged: no large refactors. The goal is one organisation completing one exercise from Step 1 to Step 9 with connected data, evidence, approval and monitoring.
- **User decisions:**
  - Track `docs/` in git (binaries stay local).
  - Keep `/scenarios` but hide it from the sidebar after Step 6 moves into the exercise.
  - Thresholds as a structured operator + value, evaluated server-side.
  - Stop after each unit for review and commit.
- **Phase 0 discovery:**
  - Branch `development` is clean at `1a89e0c`; PR #16 appears merged into `main` (`ea80d76`).
  - Baseline: Pint, Larastan and PHPUnit 583 passed.
  - Three read-only reviews: methodology Findings A–E; tenant isolation and data integrity; product gaps and the harness.
- **Findings:**
  - A (Step 6) not resolved.
  - B (threshold) not resolved.
  - C (relevance) partial.
  - D (harness) resolved in this unit, except typecheck and lint.
  - E (chain) partial.
  - No P0 in tenant isolation.
  - P1: QUEUED states can stick; the dimension migration's `down()` is unsafe.
  - The full list with evidence is in `docs/audit/2026-11-11/technical-audit.md` (AUD-01..26).
- **U1 changes (documentation and harness only):**
  - `.gitignore` tracks `docs/` but ignores `*.pdf`, `*.pptx` and `*.png` under it.
  - New `docs/audit/2026-11-11/`:
    - `README` (executive summary)
    - `technical-audit`
    - `methodology-alignment`
    - `tenant-isolation-data-integrity` (with the migration risk assessment and safe deployment procedure)
    - `feature-gap-matrix`
    - `remediation-backlog` (U1–U7 and the P2/P3 backlog)
    - `test-verification-report`
  - AGENTS.md corrected:
    - JavaScript/JSX, not TypeScript; the agentic `e2e` runner, not Playwright; Laravel 11 / React 19.
    - Queue and cache drivers; the service and job inventory; domain concepts (tenancy, dimensions, firm vs exercise, gates, staleness, signals vs forces).
    - What `verify.sh` runs; reload and testing practice; the 150-line rule stated honestly.
  - PROGRESS header refreshed.
  - `feature_list.json` 1.2.0 with `last_updated` 2026-11-11 and a note on what "passing" means.
  - Two e2e specs moved from the missing `/register` (accounts are by invitation) to `/forgot-password`.
- **Not run:**
  - Browser e2e (agentic runner, needs a model and credentials).
  - `npm audit`.
- **Next recommended action:** U2 (stale QUEUED states, atomic extraction claim, migration safety, dimension delete race).

### 2026-11-11 — Session 73 (plan Part B: per-organisation dimensions; Dashboard scope)

- **Dashboard scope (user request):** the Dashboard gets the same FIRM / Key Focal Issue filter. Prioritizing, Radar and Registered List tabs reuse Part A; `ReasoningEngineService::getExecutiveOverview()` and `ScenarioSimulationService::simulate()` take the exercise and run on `exerciseRatings()`; month trends, score history and transition velocity follow the firm's ratings over time and are left empty for a Key Focal Issue, with a note on the page. `ReportScope` now reads `scope` from the query or the body (the simulation posts it).
- **Answer to the user's question:** FIRM is the organisation's own data, the firm-level ratings in the driving force library (impact, uncertainty, horizon, priority, status action per force); a Key Focal Issue uses the exercise consensus, which starts as a copy of the firm rating and may differ after the team scores it. The local FIRM view has 26 rated approved forces; an earlier "0 item" was a slow load.
- **B1 data:** migration `2026_11_11_000001_make_dimensions_tenant_owned` (tenant_id on environments and dimensions, environment `sort_order`, dimension `archived_at` and `color`, unique `(tenant_id, code)`, existing rows to the first organisation, a copy per other organisation with driving forces, signals and force candidates remapped, `driving_forces.dimension_id` RESTRICT instead of CASCADE, guards so a rerun after a failure works); `Dimension` / `Environment` use `BelongsToTenant`, `Dimension::active()`, `options()`, `COLORS`, uuid route keys, `ordered()` by environment order first; `DimensionTaxonomy::align()` per organisation and `seedFor()` on `Tenant::created`; `TenantRule::activeDimension()` in `DrivingForceRequest` and `ReviewSignalRequest`.
- **B2 settings:** `DimensionService` (present with usage counts, create with a generated code, update, move within the environment, archive, delete only when unused; environment create, rename, move, delete only when empty), `Settings\DimensionController`, routes `settings.dimensions.*` and `settings.environments.*` behind `can:manage-organization`; page `Settings/Dimensions.jsx` with `EnvironmentSection`, `DimensionDialog`, `EnvironmentDialog`, hook `use-dimension-settings`, menu entry only for `manage-organization`.
- **B3 dynamic:** radar spokes from the organisation's ordered dimensions (`dimensionSectors`, fan width scales with the sector), `--dimension-<key>` palette for light and dark, `DimensionChip` colours by chosen key, a default per known name or a stable hash; forms leave archived dimensions out; keyword rules keyed by code; AI extraction and force candidates offer only active dimensions; reasoning and history services use `ordered()`; dashboard copy no longer lists the fixed eleven.
- **Bug fixed in passing:** the Growth Index looked for the legacy names economy / technology / customer, so after the taxonomy rename only Technology counted; it now matches by code (ECONOMIC, TECHNOLOGY, CONSUMER), legacy names still accepted.
- **Migration bug found on the dev DB:** the first run copied the taxonomy to the second organisation before dropping the global unique `code` index (duplicate `ECONOMIC`); the tests did not catch it because a fresh test database has one organisation when migrations run. Fixed by switching the index first and guarding the schema steps; the dev DB then migrated cleanly. No automated test covers the several-organisation path (schema changes in MySQL commit the test transaction).
- **Local browser check:** Dashboard with `?scope=` (KFI select, Periode hidden, header label, the firm-only note); Prioritizing FIRM 26 items; Settings → Dimensi & Lingkungan (Macro / Mezzo, usage counts, delete disabled for dimensions in use), added "AI Policy" → radar with 12 spokes → deleted again.
- **Next recommended action:** full suite; then production deploy with a database backup first (the migration moves every organisation's dimensions).

### 2026-11-11 — Session 72 (reports: FIRM or Key Focal Issue; plan Part A)

- **Plan** (approved, `~/.claude/plans/1-resources-js-pages-report-foresightrad-composed-penguin.md`): Part A report scope, Part B per-company dimensions. Choices: a Key Focal Issue plots the exercise consensus (priority recalculated; horizon and status action from the firm rating); the period is hidden for a Key Focal Issue; companies may rename, reorder, add, archive dimensions and edit environments; each company gets its own copy of the taxonomy.
- **Backend:** `App\Support\ReportScope` (`?scope=`; `view-scenario` or 403; tenant exercise or 404); `ForesightReportingService::exerciseRatings()` (included forces with a consensus, the firm's latest rating per force preferring one with a status action, consensus impact / uncertainty, `calculatePriority()`, an empty rating for a force the firm never rated; nothing saved) with `getExerciseRadarDataset` (needs a horizon), `getExercisePrioritizingDataset`, `getExerciseRegisteredList` (horizon, priority, status action filters); the three controllers resolve the scope before their `try` (so 403 / 404 are not turned into 500), send `X-Report-Skipped`, page the exercise list in memory, export by scope; `ReportsByScope` concern and `ScenarioPlanningProjectService::reportScopes()` give the page `scopes` (only with `view-scenario`) and `scope`. FIRM queries are unchanged.
- **Frontend:** `domain/reportScope.js`, `Components/ReportScopeSelect.jsx`; `useAnalysisFilters(dimensions, { scopes, scope })` keeps the scope in the URL (`history.replaceState`) and drops the period for a Key Focal Issue, `AnalysisFilterBar` shows "Cakupan" and hides Periode; Radar, PrioritizingChart and OverallStatus send `scope`, show the scope label and the "tidak ditampilkan" note. The other pages using `AnalysisFilters` are unchanged.
- **Fixed in passing:** `IngestionContext` polled a deleted source every 3 seconds forever (hundreds of 404s in the console); it now stops tracking a source on 404 or 403.
- **Local browser check:** Prioritizing FIRM → "Elektrifikasi Kendaraan 2030": URL gets `?scope=`, Periode disappears, 5 items with consensus scores; the radar with `?scope=` in the URL keeps it, plots 3 forces and notes 2 left out; the Registered List and its export list the same 5 forces.
- **Next recommended action:** plan Part B (per-company dimensions), starting with B1 (migration and tenancy).

### 2026-11-11 — Session 71 (AI-only ingestion of external sources)

- **Why:** the production smoke test showed ingest running on keyword rules (no AI provider for the organisation), which give impact 5 / uncertainty 5 to almost every Indonesian signal. The user wants ingestion of external sources to always go through AI. Choices: refuse the ingest without a provider; a failed AI call fails the source with the reason and a retry; keep keyword rules only for the explicit heuristic driver (tests, offline).
- **Backend:** `SignalExtractionService::aiMissing()`, `AI_MISSING`, `retry()`; `ingest()` refuses without AI (422 `ai`); `extract()` fails the source when the provider is unavailable or the call throws (`LlmException` recorded as a failed run, no keyword signals); `SignalIngestionController::retryExtraction` (route `signals.extraction.retry`, `create-signal`, same throttle as ingest, owner or admin roles), page props `aiMissing` and `failedExtractions`; `ingest()` lets the validation error through instead of turning it into 500.
- **Frontend:** `IngestForm` closes with "Ingest memerlukan AI" and a settings link when `aiMissing`; the Signals badge reads "Mesin AI belum diatur" (or "Ekstraksi: Aturan Kata Kunci (Non-AI, mode offline)" for the heuristic driver); new `Components/Signals/FailedExtractions.jsx` lists failed sources with "Coba lagi".
- **Tests:** in `LlmSignalExtractionTest`, the two keyword-fallback tests became `test_a_failed_ai_call_fails_the_source_without_keyword_signals`, plus `test_ingest_is_refused_without_an_active_ai_provider`, `test_a_failed_extraction_can_be_retried_by_its_analyst`, `test_a_provider_removed_after_queueing_fails_the_source`; `FakeLlmClient::setAvailable()`; `SignalExtractionBenchmarkTest` outage test updated. The route's cached controller keeps the first fake in a test, so availability is switched on the same fake instead of swapping instances.
- **Production note:** until an AI provider is configured for the organisation in production (Settings → Organisasi / Mesin AI), ingest there is refused.
- **Next recommended action:** run the full suite; then the approved plan (reports FIRM / Key Focal Issue scope, then per-company dimensions).

### 2026-11-11 — Session 70 (matrix row 4.7: pole validation and AI pole critique)

- **Choices (made in session, not asked):** the critique extends the existing step 4 framework suggestion (`framework-v1` → `framework-v2`) instead of a new flow; a pole shared by both axes warns but does not block approval; no "generic word" rule, because the deck's own poles (Slow / Fast, Unfavorable / Favorable) would be flagged.
- **Tests:** three new tests in `ScenarioFrameworkTest`, red first: poles of an axis differ ignoring case and spaces (critical uncertainty, framework poles, legacy `ScenarioRequest`); the page warns when both axes share a pole and approval still works; the AI critique is requested in the schema, kept with fallbacks for unknown values, and more than five points reject the run.
- **Backend:** rule `App\Rules\DifferentPole` replaces `different:` in `CriticalUncertaintyRequest` and `ScenarioFrameworkRequest` and is added to `ScenarioRequest`; `ScenarioFrameworkService::poleChecks()` in the page data (`framework.poleChecks`); `ScenarioFrameworkPrompt` v2 with `ISSUES`, `CRITIQUE_AXES` and a required `critique`; `FrameworkSuggestionService` stores the critique, rejects more than `MAX_CRITIQUE` (5) and compares suggested poles with the same normalisation.
- **Frontend:** `POLE_ISSUES` in `domain/scenarioPlanning.js`; `FrameworkSuggestion` shows "Catatan atas kutub saat ini" before the suggested poles and the button reads "Minta kritik dan saran kutub AI"; `Framework.jsx` (149 lines) shows the shared-pole warning and a rule line.
- **Local browser check:** the approved framework of "Elektrifikasi Kendaraan 2030" renders with the new rule line, no warning (poles differ) and no console errors. The critique and the warning only appear on a draft framework; the local framework was not reopened to see them. No real AI provider was called.
- **Docs:** matrix row 4.7 Complete (2026-11-11), summary 94 Complete / 0 Partial; row 4.8 notes `framework-v2`; `feature_list.json` FEAT-065.
- **Full suite:** 563 passed (6,356 assertions, 980.92s), dev DB still 38 users.
- **Draft framework check (2026-11-11, with the user's OK):** the local framework was reopened through the UI. Axis B's high pole was set to "Fast" directly in the DB (`saveQuietly`, so quadrants were not renamed or flagged), the page showed the warning "Kutub \"Fast\" dipakai di kedua sumbu…", and the pole was restored to "Favorable". Two real `framework-v2` calls to Gemini (`gemini-3.8-flash`), both approved by the user: the first failed after 4m 23s with a `ConnectionException` (no answer in time; the page showed "Layanan AI tidak menjawab tepat waktu." and the run was recorded as failed); the second completed in 193s with three critique points (A vague, B value-laden, B vague) shown under "Catatan atas kutub saat ini" above the suggested poles. The suggestion was discarded and the framework re-approved; poles (Slow / Fast, Unfavorable / Favorable), quadrant names and an empty suggestion confirmed in the DB; no console errors. The decision log holds the reopen and re-approval.
- **Production check (2026-11-11, read-only, the user signed in):** https://foresight-radar.id has the new routes (`signals.classify`, `scenario-planning.backcasting.index`) and the latest bundle (`SignalClassification`, `cpu` chunks). `/signals/fetch` answers 200 with the `sensing` filters `none` and `wild_card`, so the signal class columns exist; the Signals page shows the "Horizon" filter. The exercise "Elektrifikasi Kendaraan 2030" (`fe751b87-…`) returns 200 for Framework, Backcasting, Indicators (with the "Weak signal & wild card" panel) and Report (with the `backcasting` section). Production data is too early to exercise the features: no signals, no framework, no indicators. Nothing was written. Console: a 401 from before sign-in and one `ERR_BLOCKED_BY_CLIENT` (blocked by the browser). Not checked: the scheduler container and queue worker restart on the server.
- **Production feature smoke test (2026-11-11, writes approved by the user, "Signals + full exercise"):**
  - Signals: ingesting "[SMOKE TEST] Sinyal elektrifikasi kendaraan 2030" ran with keyword rules ("Ekstraksi: Aturan Kata Kunci (Non-AI)"): **no AI provider is active for the organisation in production**. 3 pending signals, no class proposed (as designed without AI). Through the Klasifikasi dialog: "Sebuah startup di Bandung…" Might, "Analis memperingatkan…" Could + wild card; badges shown without "Usulan AI"; filters `might`, `wild_card`, `none` each return the right signal. The Might signal was accepted with "Link to DF" to "LFP Battery"; its class was kept.
  - Exercise "[SMOKE TEST] Elektrifikasi 2030" (`29629c2b-…`): steps 1–3 through in-page requests (create, G1, five library forces with Purchasing Power predetermined, forces confirmed, scores agreed). `DifferentPole` refused "Favorable" / " FAVORABLE " ("Kedua kutub satu sumbu harus berbeda."). Axes approved: A Technology Development (Slow / Fast), B Government Regulation (Unfavorable / Favorable); no dependency warning.
  - Step 4 in the UI: the poles dialog refused "unfavorable" for B's high pole; "Fast" saved and showed the shared-pole warning; restored to "Favorable" (warning gone, default quadrant names back). "Minta kritik dan saran kutub AI" answered "Layanan AI belum diatur. Atur provider AI di Pengaturan." (no AI in production). Framework approved (G5).
  - Backcasting in the UI: preferred future Fast · Favorable with a rationale ("Dipilih oleh Developer"), milestone 2028 "[SMOKE TEST] Insentif xEV diperpanjang" (Direncanakan).
  - Step 9 in the UI: the "Weak signal & wild card" panel lists the accepted Might signal and not the pending wild card. Indicator "[SMOKE TEST] PDB per kapita Indonesia" (World Bank `NY.GDP.PCAP.CD`, `IDN`): "Ambil data" completed through the production queue with 20 observations (latest 2025-12-31: 5,059.626, rising), so the queue worker runs.
  - Report: "Masa depan pilihan & backcasting" section, the indicator and the decision row "PF · Masa depan pilihan · Fast · Favorable". Console: a 404 from an earlier wrong request of mine (`/forces`) and one `ERR_BLOCKED_BY_CLIENT`.
  - **Test data left in production** (all marked "[SMOKE TEST]"; delete when no longer needed): source "[SMOKE TEST] Sinyal elektrifikasi kendaraan 2030" with 3 signals (one ACCEPTED and linked as evidence to the library force "LFP Battery", two PENDING); exercise "[SMOKE TEST] Elektrifikasi 2030" with its uncertainties, framework, preferred future, milestone and indicator with 20 observations.
  - Not covered in production: the AI class proposal at extraction and the AI pole critique, both need an AI provider (covered by tests and the local check of session 70).
- **Next recommended action:** deploy to production (migrations `2026_11_10_000002` and `2026_11_10_000003`, the `WorldBankSource` fix, prompts `extract-v3` and `framework-v2`); every roadmap item and matrix row is now complete.

### 2026-11-10 — Session 69 (R4.2: signal horizon and wild card)

- **Choice:** the reviewer sets the class; the AI proposing it at extraction is left for a later slice.
- **Tests:** new `tests/Feature/ScenarioPlanning/SignalClassificationTest.php` (3 tests: a reviewer classifies, invalid horizon gives 422, a viewer gets 403; the list filters by horizon, wild card and unclassified; step 9 lists accepted weak signals and wild cards only). Written before the code but no red run was recorded; the first run passed (36 assertions).
- **Backend:** migration `2026_11_10_000003_add_sensing_class_to_signals` (`horizon`, `wild_card`, `classified_by`, `classified_at`, index `signals_review_horizon`); `Signal::HORIZONS`; `SignalIngestionController::classify` and the `sensing` filter of `fetch_signals`; route `signals.classify` (`can:review-signal`); `EarlyWarningIndicatorService::sensing()` passed to the Indicators page.
- **Frontend:** `domain/signals.js` (`SIGNAL_HORIZONS`, `WILD_CARD`, `SENSING_FILTERS`); `Components/Signals/SignalClassification.jsx` (`SensingBadges`, `ClassifyDialog`); the signal list gains badges, a "Klasifikasi" button for signals that are not rejected and a "Horizon" filter; `SensingPanel` on the Indicators page.
- **Fixed during the browser check:** the wild card switch sat inside a `<label>`, so one click toggled it twice; the label now sits beside it (`htmlFor`). Saving first failed with a Ziggy "route not in the route list" error because PHP-FPM served stale routes; reloading FPM fixed it.
- **Local browser check:** a pending signal classified "Might · weak signal" + wild card (POST 200), both badges shown, the Horizon filter "Might" returns that one row; the Indicators page panel shows its empty state, as the classified signal is not accepted yet. Console errors are older 401s of `/signals/extractions/active` and a 504 from when background tests loaded the server.
- **Verification:** see the evidence row. Full suite 557 passed, 1 failed: the invite throttle test depends on wall-clock time and fails when the host is slow (see the evidence row).
- **Flaky test fixed:** `test_invites_are_throttled_per_inviter` now freezes time, so its 11 invites fall in one limit window however slow the host is; `TenantMemberAuthorizationTest` 18 passed. The fix could not be shown red again, as the host was fast by then (that test took 11.39s).
- **AI proposal at extraction (2026-11-11):** prompt `extract-v3` adds `signal_class` (likely / could / might) and `wild_card` to each signal in the schema, both required, with rules in the system prompt. `LlmSignalExtractor` keeps only known classes (case-insensitive) and an explicit boolean `true`; `SignalExtractionService` stores them; keyword rules propose nothing. The proposal leaves `classified_by` empty: the list, the Klasifikasi dialog and step 9 (`proposed` flag) mark it "Usulan AI" (`CpuIcon`), and saving the dialog confirms it. Tests: new `test_ai_proposes_the_signal_class_without_confirming_it` (red first) and `test_keyword_rules_propose_no_signal_class`; `PromptComplianceTest` checks that a model cannot set `classified_by`; the step 9 test checks the `proposed` flag; `extract-v2` assertions moved to `v3`. No real AI provider was called. For the browser check one pending dev signal (`2dfd1582-…`) was set to `could` without a reviewer.
- **Local browser check (2026-11-11):** the proposed signal shows "Could · Usulan AI" while the reviewer-confirmed one shows no label; its Klasifikasi dialog opens with Could selected and the note "Klasifikasi ini diusulkan AI saat ekstraksi…"; saving (POST 200) reloads the list and the label is gone. Console errors are only 401s from before sign-in and the earlier 504.
- **Full suite (2026-11-11):** 560 passed (6,288 assertions, 1907.36s), dev DB still 38 users.
- **Next recommended action:** commit R4.2 follow-up and the throttle test fix; R4 items are done, so pick the next roadmap item or close matrix row 4.7 (AI critique of poles).

### 2026-11-10 — Session 68 (R4.1: preferred future and backcasting)

- **Choices:** backcasting before signal classification; one preferred quadrant with milestones (not a path per quadrant); signal classification as horizon (likely / could / might) plus a wild card flag, recorded as roadmap R4.2.
- **Tests:** new `tests/Feature/ScenarioPlanning/BackcastingTest.php` (3 tests: choose a preferred future, milestones from the target year back to now with response, indicator and owner, edit, delete, change and clear with the PF decisions; rules before G5, viewer forbidden, rationale required, quadrant of the exercise only, milestone needs a preferred future, year between now and the target year, rejected response and unknown indicator refused; report section). Written before the code but not run red separately; the first run passed (125 assertions).
- **Backend:** migration `2026_11_10_000002_create_backcasting` (project `preferred_*` columns, table `backcasting_milestones`); model `BackcastingMilestone`; `BackcastingService` (choose, clear, save, present, options; decision `PF`); `BackcastingController`; routes `scenario-planning.backcasting.*`; `ScenarioPlanningProjectService::decisions` labels `PF` as "Masa depan pilihan"; `ScenarioReportService` adds `backcasting`.
- **Frontend:** page `Backcasting.jsx` (79 lines), `PreferredFuture`, `MilestoneList`, `MilestoneDialog`, hook `use-backcasting`, `MILESTONE_STATUSES`; Show links to it once forces are agreed; the report shows the preferred future and its milestones before the decision log.
- **Local browser check (exercise "Elektrifikasi Kendaraan 2030"):** the page renders at phone width; "Fast · Favorable" saved as the preferred future with a rationale ("Dipilih oleh Roozy"); milestone 2028 "Insentif untuk semua xEV terbit" linked to the World Bank indicator; the report shows the section and the decision row "PF · Masa depan pilihan · Fast · Favorable". The only console errors are the 401s of `/signals/extractions/active` from before sign-in. This data stays in the local exercise.
- **Verification:** Pint 452 files PASS; Larastan L5 clean on the changed PHP files; `ScenarioReportTest` + `WorkspaceTest` 6 passed (289 assertions; the R3.5 row's "13 passed" for these two files could not be reproduced, they hold 3 tests each); `npm run build` PASS; migration applied to the dev DB (38 users intact). Full suite 555 passed (6,231 assertions, 1075.70s), covering the session 67 fixes as well.
- **Docs:** roadmap section "P4 — Beyond the Nine Steps" with R4.1 done and R4.2 missing; `feature_list.json` FEAT-063.
- **Next recommended action:** R4.2 (signal horizon and wild card).

### 2026-11-10 — Session 67 (alignment audit against the methodology deck)

- **Audit:** `docs/Scenario Planning Methodology - Part of Era Jaya.pptx` (26 slides) read slide by slide against the app. All nine steps (slides 13–25) are covered with gates G1–G7, the cross-functional consensus of slide 14 is covered by participants, multi-assessor scoring and the decision log, and the report follows slides 15–25. Findings outside the nine steps: no backcasting / preferred-future step (slides 2 and 26) and no likely / could / might or weak-signal / wild-card classification of signals (slide 26); both optional, candidates for a new roadmap item. Matrix row 4.7 stays Partial. The deck's own axis pair (Regulation × Technology) triggers the independence warning, which only asks for acknowledgement.
- **Fixed (finding 3):** the exercise form now warns, without blocking, when the target year is fewer than `MIN_RECOMMENDED_HORIZON_YEARS` (3) away (`isShortHorizon` in `domain/scenarioPlanning.js`; deck slides 1 and 6–7). Checked in the local browser: 2027 shows the warning, 2030 does not; the dialog was closed without saving.
- **Fixed (finding 4):** the indicator fixture in `EarlyWarningIndicatorTest` and `ExternalIndicatorSourceTest` labelled HL as DICHOTOMY although axis A is Government Regulation, so HL is STAGNATION. The fixture now follows slide 25 ("xEV technology adoption grows steadily"): rising in FAVOUR (HH) and DICHOTOMY (LH), falling in STAGNATION (HL) and CHALLENGING (LL). The relevance test was recalculated (HH 2/1, HL 1/2, LH 3/1, LL 1/3; DICHOTOMY leads).
- **Verification:** `EarlyWarningIndicatorTest` + `ExternalIndicatorSourceTest` 20 passed (480 assertions); Pint 447 files PASS after fixing the line endings of the two test files; `npm run build` PASS (9m 32s, while tests ran); full suite not run for this change.
- **Next recommended action:** decide whether backcasting / preferred future and signal classification become a roadmap item.

### 2026-11-10 — Session 66 (R3.6: external indicator data sources)

- **Choices:** World Bank API as the first connector (public, no key), a button plus a daily schedule, and fetched values as proposals that need confirmation.
- **RED → GREEN:** new `tests/Feature/ScenarioPlanning/ExternalIndicatorSourceTest.php` (4 tests with `Http::fake`: values become proposed observations with provenance and directions, a second fetch adds only new periods, confirmation; validation of provider, series and area, and only coordinators fetch; a refused or failing request is recorded without observations; the daily command fetches only active external indicators and is on the schedule). The first green run showed two test-side faults: `Http::fake` keeps the first stub for a pattern (switched to `Http::sequence()`), and the schedule was registered in the unused `App\Console\Kernel` (moved to `routes/console.php`). Then 4 passed.
- **Backend:** migration `2026_11_10_000001_add_external_source_to_indicators` (indicator `external_source`, `external_series`, `external_area`, `fetch_status`, `fetch_error`, `last_fetched_at`; observation `source`, `source_ref`, `source_period`, `fetched_at`); `IndicatorSource` interface, `WorldBankSource`, `IndicatorSourceException`; `ExternalIndicatorService` (request, queue, fetch, fail, due); job `FetchIndicatorSource` (unique per indicator, tenant context); command `indicators:fetch-external` scheduled daily at 02:00; route `scenario-planning.indicators.fetch` (manage-scenario); origin `external` added to `Provenance`.
- **Frontend:** the indicator dialog asks for provider, series code and area when the source is external; `ExternalFetchControl` on the indicator card (source, last fetch, "Ambil data" with polling, fetch error); observations show source, series and period; `EXTERNAL_SOURCES` in the domain module, `external` origin in `provenance.js`. `Indicators.jsx` is 145 lines.
- **Operations:** new `scheduler` service in `docker-compose.yml` (container `laravel_scheduler`, `php artisan schedule:work`, same image as the queue, `restart: unless-stopped`); started with `docker compose up -d --no-deps scheduler`. `schedule:list` in the container shows `indicators:fetch-external` at 02:00. The dev DB has 0 external indicators, so no World Bank call is made until one is set up. Docker restarted twice during the session; `laravel_app` and `laravel_nginx` were started again.
- **Production check (https://foresight-radar.id, read only, signed in by the user as the dev account):** exercise, report (draft banner, G1 passed, sections 5–7 hidden without a framework), comparison and indicator pages render; every page request 200. The two console 401s come from `/signals/extractions/active` on the login page before sign-in. The one exercise there has no approved framework, so R3.6 was not tried on production.
- **Local browser check (user chose to advance the local exercise "Elektrifikasi Kendaraan 2030"):** forces agreed (G2); consensus scores set for Battery Mineral Circularity (7/5) and Critical Material Trade Realignments (8/8) and agreed (G3); Technology Development approved as axis A and Government Regulation as axis B, acknowledging the strong cross-impact warning (G4); framework approved (G5). Then a new indicator "Inflasi Indonesia (World Bank)": empty series and area show both validation messages; `idn` is stored as `IDN`; the card shows provider, series, area and last fetch.
- **Bug found against the real API and fixed:** the first fetches failed ("World Bank tidak dapat dihubungi"). Probing from the queue container showed the World Bank API answers 502/503 whenever `mrv` is above 3, while `per_page=20` without `mrv` returns 200. `WorldBankSource` now sends only `per_page` (newest first) and retries a connection error or server error once (`RETRIES = 2`, 1 s apart). Regression guards in `ExternalIndicatorSourceTest`: the request carries `per_page=20` and no `mrv`; two 500s fail the fetch; a 503 followed by data stores the values. 4 passed (98 assertions); Pint and Larastan clean; `laravel_queue` restarted to load the code.
- **After the fix, against the real API:** "Ambil data" stored 20 annual values (2006–2025) as proposed observations with "Sumber eksternal" and "Usulan" badges and "World Bank · FP.CPI.TOTL.ZG/IDN · periode …"; directions follow the previous year (2022 4.21% up from 2021 1.56%). Confirming 2025 removed the badges and shows "dikonfirmasi Roozy". A second fetch added nothing (20 observations, 20 distinct periods, 1 accepted). No failed requests on the indicator page; dev DB still 38 users.
- **Docs:** roadmap R3.6 done; `feature_list.json` FEAT-062. R3.6 is outside the feature matrix, so its counts stay 93/1/0/0.
- **Full suite:** 552 passed (6,102 assertions, 1239.55s).
- **Restart policy:** `laravel_app` and `laravel_nginx` had none and stayed down after each Docker restart; both now have `restart: unless-stopped` in `docker-compose.yml`, applied to the running containers with `docker update --restart unless-stopped` (no recreate). All five containers report `unless-stopped`.
- **Full suite after the `WorldBankSource` fix:** 552 passed (6,106 assertions, 2231.57s), dev DB still 38 users.
- **Next recommended action:** deploy the `WorldBankSource` fix to production. All roadmap items R0–R3 are now done.

### 2026-11-09 — Session 65 (R3.5: printable exercise report)

- **RED → GREEN:** new `tests/Feature/ScenarioPlanning/ScenarioReportTest.php` (3 tests: nine steps with agreed content only and a draft flag while G6/G7 are open; a new exercise is a draft without a framework; an outsider is forbidden) failed on the missing route; then 3 passed (88 assertions).
- **Backend:** `ScenarioReportService::build` (gates, forces, uncertainties, framework, quadrants from `ScenarioComparisonService` with approved narratives only, evidence, responses, indicators, decisions); `ScenarioReportController::show`; route `scenario-planning.report` (view-scenario); `ScenarioPlanningProjectService::gates()` lists G1–G7 with who passed each and when, and `lastGate()` now shares the same helper. No migration.
- **Frontend:** standalone page `Report.jsx` (no app shell, toolbar hidden in print, "Cetak / simpan PDF" calls `window.print()`, draft banner); sections in `ReportSections.jsx`; Show links to the report next to the comparison page.
- **Not checked in the browser:** the dev browser session is signed out.
- **Docs:** roadmap R3.5 done; `feature_list.json` FEAT-061. The matrix has no export row, so its counts stay 93/1/0/0.
- **Full suite:** 548 passed (6,008 assertions, 1406.17s).
- **Next recommended action:** R3.6 (external indicator data sources).

### 2026-11-09 — Session 64 (R3.1: AI focal issue refinement)

- **RED → GREEN:** new `tests/Feature/ScenarioPlanning/FocalIssueSuggestionTest.php` (3 tests with `FakeLlmClient`: critique and alternatives stored without changing the exercise, discard; a new focal question drops the suggestion while other edits keep it; viewer forbidden, no AI refused, an alternative equal to the current question rejects the run) failed on the missing route; then 3 passed.
- **Backend:** migration `2026_11_09_000008_add_focal_suggestion_to_scenario_planning_projects` (`focal_suggestion` JSON, `_status`, `_error`); prompt `FocalIssuePrompt` (`focal-issue-v1`); `FocalIssueSuggestionService`; job `SuggestFocalIssue`; routes `scenario-planning.focal.suggest` and `.focal.suggestion.reject`; `ScenarioPlanningProjectService::update` drops the suggestion when the focal question changes; Show passes `focalSuggestion`, `focalStatus`, `focalError`.
- **Frontend:** `FocalSuggestion` under the focal question (request button with polling, critique, alternatives with "Gunakan", discard); "Gunakan" opens the edit dialog with the chosen question; `FOCAL_ISSUES` in the domain module. `Show.jsx` is 142 lines.
- **Not checked in the browser:** the dev browser session is signed out; no real provider call was made.
- **Docs:** roadmap R3.1 done; matrix 1.7 complete (93/1/0/0; step 1 8/0/0/0); audit G22 fully fixed; `feature_list.json` FEAT-060.
- **Full suite:** 545 passed (5,920 assertions, 1994.84s).
- **Next recommended action:** R3.5 (export).

### 2026-11-09 — Session 63 (R2.8 slice 2: consistency review; R2.8 done)

- **RED → GREEN:** 3 new tests in `ScenarioComparisonTest` (rule checks per quadrant; sign-off rules, viewer forbidden, note required with warnings or issues; changing an accepted condition clears the sign-off while an unaccepted draft does not) failed on the missing route and payload; then the class passed 6 tests (169 assertions).
- **Backend:** migration `2026_11_09_000007_add_consistency_review_to_scenario_quadrants` (`consistency_status`, `_note`, `_reviewed_by`, `_reviewed_at`; short foreign key name); `ScenarioConsistencyService` (checks, signOff, conditionsChanged); `ScenarioCondition` saved/deleted hooks reopen the review when accepted conditions change; route `scenario-planning.consistency`; the comparison payload carries `consistency` and `canManage`.
- **Frontend:** "Konsistensi" row in `ComparisonTable` (verdict, reviewer, note, warnings, review button); `ConsistencyDialog`; hook `use-consistency-review`; `CONSISTENCY_STATUSES` in the domain module.
- **Not checked in the browser:** the dev browser session is signed out.
- **Docs:** roadmap R2.8 done; matrix 5.6 complete (92/1/1/0; step 5 7/0/0/0); `feature_list.json` FEAT-059.
- **Full suite:** 542 passed (5,883 assertions, 824.31s).
- **Next recommended action:** R3.1 (AI focal issue).

### 2026-11-09 — Session 62 (R2.8 slice 1: scenario comparison page)

- **Tests:** new `tests/Feature/ScenarioPlanning/ScenarioComparisonTest.php` (3 tests: four columns in matrix order with accepted conditions and implications only, responses that are not rejected with fit and robustness, active accepted indicators with directions; empty page without a framework; `view-scenario` required). They were written before the code but not run red first; then 3 passed (72 assertions).
- **Backend:** `ScenarioComparisonService` (quadrants, responses, indicators), `ScenarioComparisonController@index`, route `scenario-planning.compare` (`view-scenario`).
- **Frontend:** page `ScenarioPlanning/Compare.jsx` and organism `ComparisonTable.jsx` (sticky row labels, horizontal scroll on small screens); link "Bandingkan empat skenario" on the exercise overview once the force list is agreed.
- **Not checked in the browser:** the dev browser session is signed out.
- **Docs:** roadmap R2.8 partial (slice 1); matrix 5.5 and X.6 complete (91/1/2/0; step 5 6/0/1/0; cross-cutting 7/0/0/0); audit G23 closed.
- **Next recommended action:** R2.8 slice 2 (rule checks and consistency sign-off per quadrant, matrix 5.6).

### 2026-11-09 — Session 61 (R2.7: statement typing and citation rows)

- **RED → GREEN:** 3 new tests in `tests/Feature/Llm/ScenarioTest.php` (typed statements and citation rows; editing drops kinds but keeps citations; signal detail lists citing quadrants) plus the `scenario-v3` version assertions. `ScenarioTest`, `StalenessTest` and `ScenarioFrameworkTest`: first run 41 passed, 1 failed (deleting a cited signal no longer flagged quadrants, because the foreign-key cascade removed the citation rows before the `deleted` hook ran); fixed by flagging on `deleting`; `StalenessTest` then 7 passed.
- **Backend:** migration `2026_11_09_000006_create_scenario_citations_table` (`scenario_quadrants.narrative_statements`; `scenario_citations` with ref, statement kind and index; backfill from `cited_signal_ids`, 8 rows in the dev DB); model `ScenarioCitation`; prompt `scenario-v3` (`statements[]` with `kind`, `refs`); `ScenarioNarrativeService` builds the narrative from the statements with inline labels, downgrades unsupported facts to interpretation and writes citation rows (template / legacy narratives get untyped rows); `ScenarioController` presents `statements` and clears kinds when a narrative is edited; `StalenessService::signalWithdrawn` reads the citation rows; route `signals.citations`.
- **Frontend:** `QuadrantCard` shows a kind marker per sentence (F / An / As / I) with a legend of the kinds used; `Components/Signals/SignalCitations.jsx` adds "Dikutip di skenario" to the signal detail dialog.
- **Not checked in the browser:** the dev browser session was signed out, and existing dev narratives stay untyped until regenerated.
- **Docs:** roadmap R2.7 done; matrix 6.7 complete (89/2/3/0; step 6 9/0/0/0); audit G13 closed; `feature_list.json` FEAT-057.
- **Full suite:** 534 passed, 2 failed; the stale `scenario-v2` assertion in `ScenarioNarrativeReviewTest` was updated; the invite throttle test passes alone (likely timing). Both classes then 24 passed.
- **Next recommended action:** R2.8 (scenario comparison and consistency review).

### 2026-11-09 — Session 60 (R2.6 slice 4: AI signal matching; R2.6 done)

- **RED → GREEN:** 2 new tests in `EarlyWarningIndicatorTest` with `FakeLlmClient` (only accepted, not yet cited signals are offered; a match becomes an `ai` / `proposed` observation citing its signal; relevance ignores it until confirmed, then counts it; confirming sets the recorder; rules: no indicators, no new signals, viewer forbidden, unknown signal ref rejects the run) failed on the missing route; then all 16 indicator tests passed (382 assertions).
- **Backend:** migration `2026_11_09_000005_add_review_to_indicator_observations` (`origin`, `review_status` defaulting to human / accepted; project `match_suggestion_status` / `_error`); prompt `SignalMatchPrompt` (`signal-match-v1`); `SignalMatchService` (request, generate with validation, confirm); job `MatchSignals`; routes `indicators.match`, `indicators.observations.confirm`; relevance counts accepted observations only; register payload shows origin and review state.
- **Frontend:** `IndicatorAiControls` (indicator proposals + signal matching, keeps the step 9 page under 150 lines); proposed observations show the AI badge and a confirm button in `IndicatorObservations`.
- **Not checked in the browser:** the dev framework is in draft, so step 9 assists cannot run.
- **Docs:** roadmap R2.6 done; matrix 9.9 complete (88/2/4/0; step 9 12/0/0/0); audit G19 and G22 updated (only the focal issue assist, R3.1, remains); `feature_list.json` FEAT-056.
- **Next recommended action:** R2.7 (full suite green: 533 passed).

### 2026-11-09 — Session 59 (R2.6 slice 3: AI indicator proposals)

- **RED → GREEN:** 2 new tests in `EarlyWarningIndicatorTest` with `FakeLlmClient` (a proposal stored as `ai` / `proposed` with frequency, unit, the axis B uncertainty and four directions; prompt carries the axis names; page payload; accept; a new run replaces only waiting AI proposals; rules: approved framework, viewer forbidden, the same direction everywhere or an unknown frequency rejects the run) failed on the missing route; then all 14 indicator tests passed (330 assertions).
- **Backend:** migration `2026_11_09_000004_add_indicator_suggestion_status`; prompt `ScenarioIndicatorPrompt` (`indicators-v1`); `IndicatorSuggestionService` (uses `EarlyWarningIndicatorService::discriminates`); job `SuggestIndicators`; routes `indicators.suggest`, `indicators.accept`.
- **Frontend:** `SuggestionControl` on step 9; "Terima" on AI proposals in `IndicatorCard`.
- **Docs:** roadmap R2.6 partial (signal matching next); no matrix row changes; `feature_list.json` FEAT-055.
- **Next:** slice 4, AI signal-to-indicator matching as observation proposals.

### 2026-11-09 — Session 58 (R2.6 slice 2: AI strategic response proposals)

- **RED → GREEN:** 2 new tests in `StrategicResponseTest` with `FakeLlmClient` (a proposal stored as `ai` / `proposed` with priority, implication link and four fits, prompt carries implication titles, page payload, approval through G7 works, a new run replaces only proposed AI responses; rules: accepted implications required, viewer forbidden, unknown ref or incomplete fit rejects the run) failed on the missing route; then all 15 response tests passed (364 assertions).
- **Backend:** migration `2026_11_09_000003_add_response_suggestion_status`; prompt `StrategicResponsePrompt` (`response-v1`, implications labelled I1…, fit object with all four positions); `ResponseSuggestionService`; job `SuggestResponses`; route `responses.suggest`; page props `responseStatus` / `responseError`. No separate accept: proposals go through the existing approve / reject (G7).
- **Frontend:** `SuggestionControl` on step 8; `ResponseCard` already shows the AI badge via `ProvenanceBadge`.
- **Not checked in the browser:** step 8 is locked while the dev framework is in draft.
- **Docs:** roadmap R2.6 partial; matrix 8.9 complete (87/3/4/0; step 8 10/0/0/0); `feature_list.json` FEAT-054.
- **Next:** slice 3, AI indicators (`indicators-v1`).

### 2026-11-09 — Session 57 (R2.6 slice 1: AI implication drafts and generic check)

- **Decisions (user):** R2.6 covers implications, responses, indicators and signal matching; generic detection is rule-based; delivered in method order, one slice at a time.
- **RED → GREEN:** 3 new tests in `ScenarioImplicationTest` with `FakeLlmClient` (three drafts stored as `ai` / `proposed` with their condition links, prompt carries conditions, accept, a new run replaces only waiting drafts; rules: approved framework, accepted conditions required, viewer forbidden, a ref to another quadrant's condition or no ref rejects the run; generic flag with `similar_to` for alike titles across quadrants) failed on the missing route; then implication + condition tests 20 passed (418 assertions).
- **Backend:** shared `App\Support\TextSimilarity` (words + Jaccard, threshold 0.6) now used by the step 5 distinctness check and the step 7 generic check; migration `2026_11_09_000002_add_implication_suggestion_status`; prompt `ScenarioImplicationPrompt` (`implications-v1`, conditions labelled C1… per quadrant); `ImplicationSuggestionService`; job `SuggestImplications`; routes `implications.suggest`, `implications.accept`; `quadrants()` adds `similar_to` and widens `generic`.
- **Frontend:** `SuggestionControl` on step 7; `QuadrantImplications` gets an accept button for AI drafts, a "Generik · mirip …" badge, and counts only accepted items for completeness.
- **Not checked in the browser:** the dev framework is in draft, so step 7 is locked.
- **Docs:** roadmap R2.6 partial; matrix 7.7 complete (86/3/5/0; step 7 7/0/0/0); `feature_list.json` FEAT-053.
- **Next:** slice 2, AI strategic responses (`response-v1`).

### 2026-11-09 — Session 56 (R2.5 slice 3: AI pole and quadrant name suggestions; R2.5 done)

- **RED → GREEN:** 2 new tests in `ScenarioFrameworkTest` with `FakeLlmClient` (suggestion stored on the framework without changing poles, run recorded, page payload, apply sets four poles and the quadrant names and summaries and clears the suggestion, discard clears it; rules: no framework, viewer forbidden, identical poles reject the run, approved framework refused) failed on the missing route; then all 14 framework tests passed (216 assertions).
- **Backend:** migration `2026_11_09_000001_add_framework_suggestions` (`scenarios.framework_suggestion` JSON, project `framework_suggestion_status` / `_error`); prompt `ScenarioFrameworkPrompt` (`framework-v1`); `FrameworkSuggestionService` (request on a draft framework, generate with validation, accept via `ScenarioFrameworkService::updatePoles` + quadrant titles, reject); job `SuggestFramework`; routes `framework.suggest`, `framework.suggestion.accept`, `framework.suggestion.reject`; framework payload adds `suggestion`, `suggestionStatus`, `suggestionError`.
- **Frontend:** `FrameworkSuggestion` on step 4 (reuses `SuggestionControl`; shows both axes' poles, the four names and summaries, the rationale; "Pakai saran" asks for confirmation, "Buang").
- **Not checked in the browser:** the browser session kept returning to the login page (the user was using the same tab); the display-only test suggestion set by SQL was cleared again.
- **Docs:** roadmap R2.5 done; matrix 4.8 complete (85/4/5/0; step 4 9/1/0/0); audit G22 updated; `feature_list.json` FEAT-052.
- **Next recommended action:** R2.6 (full suite green: 524 passed).

### 2026-11-08 — Session 55 (R2.5 slice 2: distinctness check)

- **RED → GREEN:** 1 new test in `ScenarioConditionTest` (two cross-quadrant pairs listed most alike first, same-quadrant pair and a text shared by all four quadrants left out, `similar_to` per condition) failed on the missing `overlaps` prop; then all 11 condition tests passed (233 assertions).
- **Backend:** `ScenarioConditionService::overlaps()` and `similar_to` in `quadrants()`: Jaccard overlap of distinct words (lowercased, punctuation split, Indonesian / English stop words and 1-letter tokens removed) ≥ `SIMILARITY` = 0.6 between conditions of different quadrants; shared-by-all-four texts excluded (extracted `sharedTexts()`); step 5 prop `overlaps`.
- **Frontend:** `OverlapWarnings` panel on step 5 ("Kondisi yang mirip", pairs with % words in common); "Mirip dengan …" badge on each condition; rules list mentions it.
- **Not checked in the browser:** the dev exercise framework is in draft (see session 54), so step 5 is locked.
- **Docs:** roadmap R2.5 partial; matrix 5.5 stays partial (comparison grid remains); `feature_list.json` FEAT-051.
- **Next:** slice 3, AI pole labels and quadrant names (`framework-v1`).

### 2026-11-08 — Session 54 (R2.5 slice 1: AI condition drafts)

- **Decisions (user):** distinctness check is rule-based (no AI); order: condition drafts, distinctness check, pole / name suggestions.
- **RED → GREEN:** 2 new tests in `ScenarioConditionTest` with `FakeLlmClient` (four drafts stored as `ai` / `proposed`, force label mapped to the exercise force, prompt carries forces and existing conditions, page payload, step 5 not done by drafts, accept turns a draft into a condition, discard deletes it, a new run replaces only waiting drafts; rules: approved framework, viewer forbidden, pole expression without axis rejects the run, AI unavailable) failed on the missing route; then all 10 condition tests passed (200 assertions).
- **Backend:** migration `2026_11_08_000005_add_condition_suggestion_status`; prompt `ScenarioConditionPrompt` (`conditions-v1`, schema uses "none" instead of null for axis / force); `ConditionSuggestionService` (request, generate with validation, accept); job `SuggestConditions`; routes `conditions.suggest`, `conditions.accept` (discard reuses `conditions.destroy`).
- **Frontend:** `SuggestionControl` on step 5; `QuadrantConditions` marks drafts (dashed border, AI badge, accept button) and counts only accepted conditions; the page's "x dari 4 kuadran lengkap" also counts accepted only.
- **Larastan:** one error (`collect([$condition->quadrant])` may hold null) fixed with `$condition->quadrant()->get()`; clean after.
- **Dev data finding:** the user ran the real AI candidate-force assist (R2.4) with Gemini at 15:26 (run completed) and accepted two candidates ("Battery Mineral Circularity", "Critical Material Trade Realignments") at 15:40–15:41. Adding forces to an agreed list withdraws G2, which cascaded to G3, G5 and both G4 approvals (all logged in `project_decisions`). Expected under the existing rules, but the framework is now draft, so step 5 is locked and the condition drafts could not be checked in the browser. My test draft row was removed.
- **Docs:** roadmap R2.5 partial; matrix 5.7 complete (84/4/6/0; step 5 5/1/1/0); `feature_list.json` FEAT-050.
- **Follow-up (user asked):** once the force list is agreed, "Terima" on an AI candidate now opens a confirmation that names the withdrawn agreements (G2, G3, G4, G5); the "Tambah dari pustaka" dialog shows the same warning in its description. Frontend only (`CandidateForces`, `AddForcesDialog`, `DrivingForces` pass `agreed`); `npm run build` PASS (3m 7s). Not seen in the browser: showing it needs an agreed list, and setting that state directly in the dev DB was blocked by the permission check (rightly), so nothing was changed there.
- **Next:** slice 2, rule-based distinctness check.

### 2026-11-08 — Session 53 (R2.4 slice 2: AI candidate forces; R2.4 done)

- **RED → GREEN:** 2 new tests in `ProjectDrivingForceTest` with `FakeLlmClient` (only accepted signals not behind an exercise force are offered; two candidates stored; page payload; accept creates a PENDING TECHNOLOGY force by the coordinator with both signals, adds it as included, marks the candidate accepted; reject marks rejected and creates nothing; rules: unconfirmed focal issue, no signals, viewer forbidden, unknown ref and 5-word keyword reject the run) failed on the missing route; then all 12 step 2 tests passed (174 assertions).
- **Backend:** migration `2026_11_08_000004_create_force_candidates_table` (+ project `force_suggestion_status` / `_error`); `ForceCandidate`; prompt `ForceClusterPrompt` (`force-cluster-v1`, up to 40 signals, categories by code, max 6 candidates); `ForceCandidateService` (request, generate with validation, accept via `DrivingForce` + `supporting_signals` + `ProjectDrivingForceService::add`, reject, proposed list); job `SuggestForceCandidates`; routes `forces.suggest`, `forces.candidates.accept`, `forces.candidates.reject`.
- **Frontend:** `CandidateForces` panel on step 2 (reuses `SuggestionControl`, now generic with labels, reloaded props and a `validationError`).
- **Browser:** panel and button render; a candidate inserted by SQL showed with its signal; "Buang" set it rejected (reviewer recorded) and no library force was created; the test row was then deleted. No real provider call made.
- **Docs:** roadmap R2.4 done; matrix 2.9 complete (83/5/6/0; step 2 12/0/0/0); audit G22 partly fixed; `feature_list.json` FEAT-049.
- **Next recommended action:** R2.5 (full suite green: 519 passed).

### 2026-11-08 — Session 52 (R2.4 slice 1: AI score suggestions)

- **Decisions (user):** score suggestions first, candidate forces second; AI calls run as background jobs; an accepted candidate force will go to the library as PENDING and into the exercise with its signals.
- **RED → GREEN:** 2 new tests in `ProjectAssessmentTest` with `FakeLlmClient` (suggestions stored as `ai_suggestion` rows citing the offered signal, prompt carries focal question and signal titles, run recorded, page payload, accept copies into the consensus with origin `ai`, reject discards; a ref not offered for the force rejects the run and shows the error; rules: agreed list, viewer forbidden, AI unavailable) failed on the missing route; then all 15 assessment tests passed (197 assertions).
- **Backend:** migration `2026_11_08_000003_add_score_suggestions` (`force_assessments.generation_run_id`, `cited_signal_ids`; project `score_suggestion_status` / `_error`); prompt `ForceAssessmentPrompt` (`assessment-v1`, forces F1…, up to 3 accepted signals per force as S1…, schema with enums); `ScoreSuggestionService` (request, generate with validation: every force once, 1–10, refs only from the force's own signals; accept via `ProjectAssessmentService::score(..., origin)`, reject); job `SuggestForceScores` (unique per exercise, tenant context); routes `assessment.suggest`, `assessment.suggestion.accept`, `assessment.suggestion.reject`.
- **Frontend:** `SuggestionControl` (button with `BotIcon`, job state, reloads forces every 5 s while queued or processing, failure message) and `ScoreSuggestion` (scores, AI badge, rationale without [S…] labels, cited signal titles, "Pakai sebagai kesepakatan" / "Buang") on step 3.
- **Browser:** the button renders; no real AI call was made (it would hit the user's provider, whose Gemini quota was exhausted earlier). A suggestion row inserted by SQL showed correctly; "Buang" removed it and the TKDN consensus (8 / 9, human) stayed unchanged.
- **Docs:** roadmap R2.4 partial; matrix 3.11 complete (82/5/7/0; step 3 12/0/0/0); `feature_list.json` FEAT-048.
- **Next:** slice 2, AI candidate forces from signal clusters.

### 2026-11-08 — Session 51 (R2.3 slice 3: threshold review trigger; R2.3 done)

- **RED → GREEN:** 1 new test in `EarlyWarningIndicatorTest` (a non-crossing observation flags nothing; a crossing one flags the framework and all four quadrants with the indicator name and date; the overview `project.stale.reasons` shows it; "keep" clears it) failed on the unflagged framework; then indicator + staleness tests 19 passed (377 assertions).
- **Backend:** `IndicatorObservationController::store` calls `StalenessService::markFramework` when `crossed_threshold` is set ("Indikator … melewati ambang batas (date)"); flash message says the scenarios were flagged. No new UI: the overview `StaleBanner` already lists reasons and offers "keep".
- **Browser:** a crossing observation flagged scenario 6 and its 4 quadrants; the overview banner showed the reason, the affected quadrants and "Sudah ditinjau, pertahankan". Restored by SQL afterwards: observation deleted, stale fields cleared, `stale_acknowledged_by` / `_at` put back to their previous values (user 1, 2026-11-01 01:09:39).
- **Side session:** "Guard against MySQL index names over 64 chars" added `tests/Unit/MigrationIndexNameLengthTest.php` on its own branch `claude/reverent-edison-5601d3` (uncommitted, not in this checkout).
- **Docs:** roadmap R2.3 done; matrix 9.10 complete (81/6/7/0; step 9 11/1/0/0); audit G19 fixed; `feature_list.json` FEAT-047.
- **Next recommended action:** R2.4 (full suite green: 515 passed).

### 2026-11-08 — Session 50 (R2.3 slice 2: relevance view)

- **RED → GREEN:** 2 new tests in `EarlyWarningIndicatorTest` (matching / opposing counts per quadrant across two indicators, qualitative and unset expectations skipped, retired indicator and direction-less observations ignored, unique leader HL; no leader without directional observations) failed on the missing `relevance` prop; then all 11 indicator tests passed (262 assertions).
- **Backend:** `EarlyWarningIndicatorService::relevance()` (counts per quadrant in `Scenario::POSITIONS` order; `leading` = unique highest positive net support); step 9 prop `relevance`.
- **Frontend:** `RelevancePanel` ("Skenario yang menguat") full width at the top of step 9, bars for matching and opposing counts, "Paling sesuai" on the leader.
- **Browser:** empty state; one rising observation showed 1 matching on both favorable quadrants and 1 opposing on the other two, no leader (tie); observation deleted again (dev DB 0 observations).
- **Docs:** roadmap R2.3 partial; matrix 9.11 complete (80/6/8/0; step 9 10/1/1/0); `feature_list.json` FEAT-046.
- **Next:** slice 3, threshold crossing flags the scenarios for review.

### 2026-11-08 — Session 49 (R2.3 slice 1: indicator observation log)

- **Decisions (user):** observations are recorded by whoever may give input (same rule as own scores and comments); AI match proposals move to R2.6; R2.3 comes in three slices (observation log, relevance view, threshold review trigger).
- **RED → GREEN:** 2 new tests in `EarlyWarningIndicatorTest` (recording with an accepted signal, register payload with recent observations, signal options; rules: value required, no future date, only accepted signals, valid direction, viewer-role participant forbidden, delete by recorder or coordinator) failed on the missing route; then all 9 indicator tests passed (195 assertions).
- **Backend:** migration `2026_11_08_000002_create_indicator_observations_table`; `IndicatorObservation` (`DIRECTIONS`); `EarlyWarningIndicator::observations()`; `IndicatorObservationController` (store gated by `acceptsInputFrom`, destroy by recorder or coordinator) under `scenario-planning.indicators.observations.*`; register payload adds `observation_count` and the 5 latest observations; page props `signals` (latest 100 accepted) and `canRecord`.
- **Frontend:** `IndicatorObservations` section in `IndicatorCard`, `ObservationDialog` (date, value, text, direction, threshold flag, accepted signal, note); hook actions `record`, `removeObservation`.
- **Bug caught on the dev DB:** the first migrate failed after creating the table: the auto index name `indicator_observations_early_warning_indicator_id_observed_at_index` is 67 characters (MySQL max 64; sqlite tests do not enforce it). Named the index `indicator_observations_indicator_date`, dropped the empty half table, migrated cleanly. Same class of bug as `response_scenarios` earlier.
- **Browser:** recorded an observation through the dialog (saved with date, 6.2, rising, note; shown as "Observasi (1)"), then deleted it; dev DB back to 0 observations.
- **Docs:** roadmap R2.3 partial; matrix 9.8 complete, 9.9 partial (79/6/9/0; step 9 9/1/2/0); `feature_list.json` FEAT-045.
- **Next:** slice 2, relevance view.

### 2026-11-08 — Session 48 (R2.2 slice 3: comments; R2.2 done)

- **RED → GREEN:** 2 new tests in `StrategicResponseTest` (comments on each artefact type with open counts on steps 2, 3b, 5 and 8 and the JSON thread; rules: unknown type, empty body, artefact of another exercise, resolve / delete by author or coordinator only, viewer-role participant reads but cannot comment) failed on the missing route; then all `tests/Feature/ScenarioPlanning` 114 passed (1,823 assertions).
- **Backend:** migration `2026_11_08_000001_create_comments_table` (polymorphic, project, body, author, resolved_by / resolved_at). `Comment` (`TYPES` force / uncertainty / quadrant / response), `HasComments` trait (`comments()`, `openCommentsCount()`) on `ProjectDrivingForce`, `CriticalUncertainty`, `ScenarioQuadrant`, `StrategicResponse`; `CommentController` (JSON `index`, `store` gated by `acceptsInputFrom`, `resolve` toggle, `destroy`) under `scenario-planning.comments.*`; `open_comments` added to the four list payloads.
- **Frontend:** `CommentButton` (side sheet thread; reads the project id from page props) and `use-comments`; added to `ProjectForceList`, `UncertaintyCard`, `QuadrantConditions`, `ResponseCard`.
- **Browser (coordinator):** a comment on the response showed with author and time and the button counter went to 1; a second, duplicate comment was created by my own repeated send while the first request was still in flight (the server was slow and Inertia POSTs do not show in the network list, so I first misread the disabled button as a typing problem); resolve showed "Selesai oleh" and dropped the counter; delete removed it. Dev DB back to 0 comments. Step 5 shows the button on all four quadrants.
- **Docs:** roadmap R2.2 done; matrix X.4 and 2.12 complete (78/5/11/0; step 2 11/0/1/0; cross-cutting 6/0/1/0); audit G21 fixed; `feature_list.json` FEAT-044.
- **Next recommended action:** user review and commit (R2.1 and all three R2.2 slices are uncommitted); then R2.3 (full suite already green: 510 passed).

### 2026-11-07 — Session 47 (R2.2 slice 2: gate decision log)

- **RED → GREEN:** 2 new tests in `StrategicResponseTest` (every gate decision logged with actor, overview lists newest first; a score change after G3 logs G3, G5, G4, G4 withdrawn once each) failed on the missing `ProjectDecision`; then response + critical uncertainty + framework + project tests 43 passed (598 assertions).
- **Backend:** migration `2026_11_07_000002_create_project_decisions_table` (gate, action approved / rejected / withdrawn, subject, actor, created_at; append-only). `GateDecisionObserver` (registered in `EventServiceProvider` for project, critical uncertainty, scenario, quadrant, response) logs from the gate columns on `updated`, so every service path is covered. `withdrawFrameworkApproval` / `withdrawUncertaintyApprovals` now update row by row (were query-level updates that skip model events). Overview payload `decisions` (latest 50).
- **Frontend:** `DecisionLog` panel on the exercise overview; `DECISION_ACTIONS` labels.
- **Not done:** no backfill of decisions made before this change, so existing exercises start with an empty log. Browser check covered the empty state only (making a decision would have changed dev data).
- **Docs:** roadmap R2.2 still partial (comments next); matrix X.5 complete (76/7/11/0; cross-cutting 5/1/1/0); `feature_list.json` FEAT-043.
- **Next:** slice 3, comments.

### 2026-11-07 — Session 46 (R2.2 slice 1: exercise participants)

- **Decisions (user):** a participant list restricts input (once listed, only coordinator / contributor / expert participants and the project coordinator give own scores; others still read); R2.2 is delivered in three slices: participants, decision log, comments.
- **RED → GREEN:** `ProjectParticipantTest` (4 tests) failed on the missing `participants` route; then with `ProjectAssessmentTest` and `ProjectTest` 26 passed (293 assertions).
- **Backend:** migration `2026_11_07_000001_create_project_participants_table` (unique project + user; role; division). `ProjectParticipant` (`ROLES`, `CONTRIBUTING`); `ScenarioPlanningProject::participants()` and `acceptsInputFrom(User)`; `ProjectParticipantController` (store / update / destroy, project policy, tenant-scoped user, duplicate rejected) under `scenario-planning.participants.*` with scoped bindings; overview payload `participants` and `participantRoles`; `assessment.mine` returns 403 and `canScore` is false for non-contributing users once participants exist.
- **Frontend:** `ParticipantPanel` (list, role select, remove, add form with person, role, division) on the exercise overview; `use-project-participants`; `PARTICIPANT_ROLES` labels. A Prettier run reformatted all of `Show.jsx` with another line width; reverted and reapplied as a small edit.
- **Browser:** as BOD the panel is read-only ("Belum ada peserta"); as the seeded super-admin coordinator, Test BOD added as Pengamat (description switches to the restricted text), then removed; dev DB back to 0 participants. Radix select clicks by coordinate picked the wrong item while the pane was hidden; the final add was driven through the DOM.
- **Next:** slice 2, decision log for gates.

### 2026-11-07 — Session 45 (R2.1 multi-assessor scoring)

- **Decision (user):** until R2.2 adds exercise participants, anyone who can open the exercise (`view-scenario`, e.g. BOD) may enter their own score; only the coordinator (manage-scenario + project policy) sets the consensus.
- **RED → GREEN:** 3 new tests in `ProjectAssessmentTest` failed on the missing `assessment.mine` route (10 existing passed), then 13 passed (143 assertions).
- **Backend:** `ForceAssessment::INDIVIDUAL`, `assessor()`; `ProjectDrivingForce::individuals()`; `ProjectAssessmentService::scoreMine` / `withdrawMine` (same rules as the consensus: agreed list, included force; never touch G3 or staleness), `list()` adds `individual` (count, min / max / median per axis, `wide` when max − min ≥ `WIDE_SPREAD` = 4, assessors) and `mine`. `IndividualAssessmentRequest` (view-scenario). Routes `assessment.mine` (PUT) and `assessment.withdraw` (DELETE) on `{projectForce}/mine`. No migration: `kind` and `assessor_id` already existed.
- **Frontend:** `ScoreList` shows the spread, the viewer's own score with "Tarik", a "Skor saya" button for everyone and "Kesepakatan" for the coordinator; `ScoreDialog` has a `mine` mode, and the consensus mode shows the spread with "Pakai median" (`domain/scenarioPlanning.js` `formatSpread`, `medianScores`).
- **Browser (as the seeded BOD viewer):** only "Skor saya" shown; own score saved and listed with the spread; consensus and G3 unchanged; "Tarik" removed it (dev DB back to 0 individual rows). The coordinator's consensus dialog with spread and "Pakai median" was not opened in the browser.
- **Environment:** `laravel_app` / `laravel_nginx` were stopped on arrival and started; later Docker Desktop itself stopped mid-check (engine pipe missing) and was restarted. No config cache appeared after either start; dev DB intact (38 users).
- **Docs:** roadmap R2.1 done; matrix 3.3 complete (75/8/11/0; step 3 11/1/0/0); `feature_list.json` FEAT-041.
- **Next recommended action:** user review and commit; then R2.2 (participants, comments, decision log).

### 2026-11-03 — Session 44 (R2.9 response condition dependencies; dev database incident)

- **Incident — dev database wiped and restored:** the app container restarted at 14:41 and its config and routes were cached at 14:43 (`bootstrap/cache/config.php`, `routes-v7.php`; not run by the agent). A cached config ignores `phpunit.xml`, so `php artisan test` ran `RefreshDatabase` against MySQL `foresight_radar` (08:15:07 UTC: `DROP TABLE` of all 45 tables). Restored by binlog replay: `mysqlbinlog` (OL9 `mysql` 8.0.46 client in a throwaway `mysql:8.0` container, binlog volume read-only) of `binlog.000002`–`000011` (`foresight_radar` was created in `000002`, 2026-10-09 07:15 UTC; the wipe is the first transaction of `000012`), rewritten into `foresight_radar_restore`, checked (45 tables, 41 migrations up to `2026_11_02_000003`, 38 users, 29 forces, 15 signals, 1 exercise, Gemini setting of 11:46:19), then the tables were renamed into `foresight_radar`. A dump of the restored state is in the agent scratchpad (`foresight_radar_restored_2026-11-03.sql`).
- **Guard:** `tests/CreatesApplication.php` now throws before any test runs when the config is cached or the default connection is not in-memory sqlite. `config:clear`, `route:clear` and `event:clear` were run in the container. Not proven by re-caching the config (that run was blocked as too risky); the normal run passes the guard and left the dev database intact (38 users before and after).
- **R2.9:** migration `2026_11_03_000001_link_responses_to_conditions` (`response_conditions` pivot; `stale_since` / `stale_reason` on `strategic_responses`). `StrategicResponseService` validates that linked conditions belong to the exercise framework, syncs them, lists them, and clears the flag when a response is edited. `ScenarioConditionService` flags relying responses (`StalenessService::conditionChanged`) when a condition's kind, text, axis or force changes, or before it is deleted; status is kept. New `responses.keep` route clears one response's flag. UI: "Bergantung pada kondisi" checklist in `ResponseDialog`, linked conditions and a warning with "Sudah ditinjau, pertahankan" in `ResponseCard`; free-text `depends_on` renamed "Asumsi lain".
- **Tests:** 2 new tests in `StrategicResponseTest` (linking + validation + page payload; edit and delete flag only the relying response, status kept, keep and edit clear, viewer forbidden). Not seen RED: the first run was the one that hit MySQL and was stopped, and the code was written before a clean run. First clean run: 1 failure from a wrong row index in the test (responses sorted by title on a tie), fixed; 1 RouteNotFound from the stale route cache, cleared.
- **Browser:** linked one condition on the existing response, card showed it; stale flag set in SQL showed the warning, "pertahankan" cleared it; the test link was then removed so the response is back to its earlier state.
- **Docs:** roadmap R2.9 done; matrix 8.8 complete (74/9/11/0; step 8 9/0/1/0); `feature_list.json` FEAT-040.
- **Next recommended action:** user review and commit (includes the test guard); find what caches config on container start before relying on `php artisan test` after a restart.

### 2026-11-03 — Session 43 (R3.4 superseded product docs)

- **Docs:** dated "Superseded (2026-11-03)" note at the top of `docs/product/DOMAIN_GAPS.md`, `FORESIGHT_DOMAIN_MODEL.md` and `SIGNAL_TO_INSIGHT_SPEC.md`. Each says what changed since 2026-10-09 and points to the current audit, matrix, roadmap, feature specification, data model gap, LLM integration and frontend architecture documents. Old content kept.
- **Checked:** every referenced document and class exists (`EvidenceVerifier` lives in `app/Support`, not `app/Services`, so the note names it without a path). `/docs` is gitignored, so these edits stay local.
- **Gemini follow-up:** the saved Gemini key now returns HTTP 429 (quota exhausted); `gemini-2.5-flash` and `gemini-2.0-flash` return 404 (retired). User chose to leave the model dropdown as is for now.
- **Docs:** roadmap R3.4 done; `feature_list.json` FEAT-039.
- **Next recommended action:** user review and commit; then R2.9.

### 2026-11-03 — Session 42 (LLM connection test error detail)

- **Report:** the Gemini connection test with a new key showed only "Layanan AI sedang sibuk". The log showed `reason overloaded status 503` (Google overloaded, not a key problem), then a second attempt that hung ~244s on the 240s work timeout.
- **RED → GREEN:** 2 new tests in `Llm/OpenAiCompatibleClientTest` (provider status and message kept on the exception and in the log; the connection test tries once and shows the provider reason) failed first.
- **Fix:** `LlmException` carries `status` and `providerMessage`; `OpenAiCompatibleClient` reads the provider error text (object or Gemini list body, max 300 chars) and logs it. `UserLlmSettingService::testConnection` uses a 30s timeout with no retry and appends " (HTTP 503 · gemini: ...)" to the message. Normal AI work keeps its own timeout and retries.
- **Live check:** connection test with the saved Gemini setting succeeded (latency 5,073 ms).
- **Next recommended action:** user review and commit; then R2.9 or R3.4.

### 2026-11-02 — Session 41 (R3.3 `auth()` helper cleanup)

- **RED → GREEN:** new `tests/Unit/AuthHelperPolicyTest` scans app, routes, database and tests for the `auth()` helper; with the unfixed `CrossImpactController` it failed and named `CrossImpactController.php:46` (file temporarily stashed for the check, then restored).
- **Fix:** `CrossImpactController`, `DrivingForceController` (2), `UserController` → `Auth::id()` / `Auth::user()`; `UserRequest` → `$this->user()`. No `auth()` call remains.
- **Docs:** roadmap R3.3 done; `feature_list.json` FEAT-038.
- **Next recommended action:** user review and commit; then R2.9 or R3.4.

### 2026-11-02 — Session 40 (R0.6 origin and review convention)

- **RED → GREEN:** origin assertions added to `ProjectDrivingForceTest` (exercise forces `library`), `ScenarioFrameworkTest` (framework quadrants `human`) and `Llm/ScenarioTest` (template `template`, AI `ai`) failed first.
- **Data:** migration `2026_11_02_000003_add_origin_to_project_forces_and_quadrants` (`project_driving_forces.origin` default library; `scenario_quadrants.origin` default human, backfilled ai / template from `is_ai_generated` / `provider`). `App\Support\Provenance` holds the origin values; narratives set `origin`; services use the constants instead of string literals; quadrant, project force and critical uncertainty payloads expose `origin`.
- **Convention:** tables with their own decision column use it as the review state (CU / response `status`, `inclusion_status`, `framework_status`) instead of a duplicate `review_status`; documented in `docs/architecture/origin-review-convention.md` (note: `/docs` is gitignored).
- **Frontend:** `domain/provenance.js` (origins, review states) and shared `Components/ProvenanceBadge.jsx`; replaces the per-component badges in `QuadrantCard` (provider / template / review), `QuadrantImplications` and `IndicatorCard` ("Usulan dari narasi"), `ResponseCard` and `UncertaintyCard`.
- **Docs:** roadmap R0.6 done; matrix X.3 complete (73/10/11/0); `feature_list.json` FEAT-037.
- **Next recommended action:** user review and commit; then R3.3.

### 2026-11-02 — Session 39 (R1.12 AI generation runs)

- **RED → GREEN:** 5 new tests in `LlmSignalExtractionTest` (completed run linked from signals; failed call recorded, keyword fallback unlinked; no run without AI) and `Llm/ScenarioTest` (completed run linked from scenario and quadrants; rejected citations and failed provider recorded, template unlinked) failed first.
- **Data:** migration `2026_11_02_000002_create_ai_generation_runs_table` (`ai_generation_runs` + nullable `generation_run_id` on `signals`, `scenarios`, `scenario_quadrants`); `AiGenerationRun` model (`COMPLETED`, `FAILED`, `REJECTED`).
- **Recording:** `Services/Llm/AiGenerationRecorder` (`completed`, `unsuccessful`); `SignalExtractionService` records each AI extraction (input: source uuid; user = uploader) and links the run from the signals it wrote; `LlmSignalExtractor` also returns the raw response. `ScenarioNarrativeService::generate` records completed, failed and rejected calls (input: scenario uuid + evidence signal ids; exercise id for frameworks) and links the run from the scenario and quadrants it filled.
- **Mistake caught:** a `sed` meant for a new test also changed `'overloaded'` in the existing `test_a_failed_regeneration_keeps_the_previous_ai_narrative`; restored, the diff now only adds tests.
- **Scope:** no UI; per-table provider columns stay for display.
- **Docs:** roadmap R1.12 done; `feature_list.json` FEAT-036.
- **Next recommended action:** user review and commit; then R0.6 / R3.3.

### 2026-11-02 — Session 38 (R1.2 description length; radar readability; default period)

- **R1.2 RED → GREEN:** `DrivingForceTest::test_a_description_of_up_to_120_words_is_accepted_on_create_and_update` failed first (100 words → 422). `DrivingForceRequest::DESCRIPTION_WORDS = 120` for create and update (was 20 / 30); keyword stays ≤4 words; the force form validates both on the client and shows a live word count. The per-exercise influence note already existed (R0.2).
- **Radar (user requests):** markers drawn by `status_actions.symbol` — Monitoring triangle, Decided Plan circle (`MarkerShape` in `RadarScope.jsx`), legend row for both shapes, tooltip shows the action name. Centre disc "FIRM" with new tokens `--radar-core` / `--radar-core-foreground` (navy disc light mode, near-black disc dark mode, white text).
- **Marker spacing:** `radarLayout.js` keeps markers ≥2.2 units from the centre (clear of the disc) and the relaxation now separates any overlapping pair, across dimensions too, by pushing along the line between them while clamping each marker to its own sector (±16°) and horizon band. Previously only same-dimension pairs were pushed sideways with a 0.95-unit gap, so #1/#9/#2/#20 and #26/#5 overlapped. Measured: no pair under 31 px, closest marker 61 px from the centre.
- **Default period:** the analysis pages (`AnalysisFilters.defaultPeriod`, Radar, Prioritizing, Overall Status) and the backend fallbacks (`ForesightReportingService::resolveDateRange`, `DrivingForceService`) now use the last 12 calendar months instead of the current month, which left the radar empty at the start of each month. `ForesightReportingServiceTest` updated.
- **Test race noted:** running `npm run build` while PHPUnit runs can fail Inertia page tests (manifest rewritten); keep builds out of suite runs.
- **Docs:** roadmap R1.2 done; matrix 2.4 complete (72/11/11/0); audit G04 fixed; `feature_list.json` FEAT-034, FEAT-035.
- **Commits by the user meanwhile:** `5c4e630` briefly restored the current-month backend fallback, `42bc73b` put the 12-month fallback back and aligned `ReasoningEngineTest`; rerun on HEAD: `ReasoningEngineTest` + `ForesightReportingServiceTest` 18 passed.
- **Next recommended action:** R1.12.

### 2026-11-02 — Session 37 (R1.3 signals aggregate into forces; merge)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/ForceAggregationTest.php` (5) failed first. Migration `2026_11_02_000001_add_merge_tombstone_to_driving_forces` (`merged_into_id`, `merged_by`, `merged_at`); `DrivingForce::signals()` / `mergedInto()`.
- **Signal review:** `accept_create` now requires `force_keyword` (≤4 words) and `force_description`, refuses the signal title cut to four words unless `confirm_signal_title`, attaches other accepted signals (`attach_signals`), and no longer copies the signal title/summary into the force. The checks run in the controller after the status and evidence checks, so 409 / unverified-quote behaviour is unchanged. `SignalIngestionTest` (2) and `RatingDataChainTest` (1) now send a force name.
- **Merge:** `DrivingForceMergeService` + `POST /driving-force/{force}/merge` (`edit-driving-force`): signal links (deduplicated), `created_driving_force_id`, cross-impacts (survivor's pair wins, self-loops dropped), legacy scenario axes (re-pointed and flagged stale), exercise links (taken over, or combined with CU memberships / conditions / implication links / indicators moved to the survivor's link), axis exercises flagged stale through `StalenessService`, tombstone + soft delete.
- **Frontend:** signal review offers "Link to DF" first; the create form asks for the force name and description with an explicit "may repeat the signal title" checkbox; Driving Force table row action "Gabungkan ke…" with `Components/DrivingForce/MergeForceDialog.jsx` (searchable target, explanation, validation); `forceOptions` passed by `DrivingForceController::index`.
- **Docs:** roadmap R1.3 done; matrix 2.7 and 2.8 complete (counts 71/12/11/0 — no misaligned rows left); audit G05 fixed (AI clustering stays P2); `feature_list.json` FEAT-033.
- **Next recommended action:** user review and commit; then R1.2 or R1.12.

### 2026-11-02 — Session 36 (R1.11 exercise workspace and navigation)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/WorkspaceTest.php` (3) failed first: steps on all eight step pages, overview next action + last gate, sidebar contract (every original route kept, four groups present).
- **Backend:** `ScenarioPlanningProjectService::nextAction()` (first open step not done, plain-language text per step, link; step 1 links to the overview) and `lastGate()` (highest of G1–G7 passed with approver and date); `show` passes both; every step controller passes `steps`.
- **Frontend:** `AuthenticatedLayout` sidebar grouped (Scenario Planning, Library, Analysis, Governance; headings when expanded, dividers when collapsed; translatable via `nav.group.*`) with a new `subheader` slot; `ExerciseStepper` under the header on Driving Forces, Assessment, Uncertainties, Framework, Conditions, Implications, Responses, Indicators; `NextActionCard` on the overview.
- **Docs fix:** the matrix's per-step summary had a stale cross-cutting row (X.2 from R1.10 was never counted) and a note still calling 8.5 misaligned; recounted from the rows (69/12/12/1, cross-cutting 3/3/1/0, remaining misaligned 2.7).
- **Docs:** roadmap R1.11 done; matrix X.1 complete; audit G20 fixed; `feature_list.json` FEAT-032.
- **Next recommended action:** user review and commit; then R1.3 / R1.2 or R1.12.

### 2026-11-01 — Session 35 (R1.10 staleness flags)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/StalenessTest.php` (7) failed first. Migration `2026_10_31_000011_add_staleness_to_scenarios` (`stale_since`, `stale_reason`, `stale_acknowledged_by/at` on scenarios; `stale_since`, `stale_reason` on quadrants). `StalenessService` (`markFramework`, `markIfAxisForce`, `markQuadrants` with only-with-narrative option, `signalWithdrawn`, `clearQuadrant`, `acknowledge`, `present`; reasons accumulate, max 500 chars).
- **Triggers wired:** `ProjectAssessmentService::score` (axis force score changed), `ScenarioPlanningProjectService::update` (focal fields changed after G1), `ScenarioFrameworkService::syncAxes` (axis replaced) and `updatePoles` (quadrants with narrative), `ScenarioConditionService` create/update/delete (that quadrant, only with narrative), `Signal` model `updated` (left ACCEPTED) / `deleted` events. Clearing: narrative generation resets quadrant flags; `ScenarioController::updateQuadrant` clears its quadrant; "keep" route `scenario-planning.stale.acknowledge`.
- **Bug caught by the tests:** the new stale columns were missing from `ScenarioQuadrant` / `Scenario` `$fillable`, so mass updates (generation) dropped them silently; added.
- **Frontend:** `Components/ScenarioPlanning/StaleBanner.jsx` (reasons, affected quadrants, keep with confirmation) on the overview and steps 4, 5, 7; `QuadrantCard` "Perlu ditinjau" badge with the reason in a tooltip; `project.stale` in the shared project payload.
- **Dev data:** sample framework was flagged via tinker for the check and then kept, so it now records an acknowledgement by Roozy.
- **Docs:** roadmap R1.10 done; matrix X.2 and 4.9 complete (counts 68/12/12/2); audit G16 fixed; `feature_list.json` FEAT-031.
- **Next recommended action:** user review and commit; then R1.11.

### 2026-11-01 — Session 34 (R1.9 early warning indicator register)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/EarlyWarningIndicatorTest.php` (7) failed first. Migration `2026_10_31_000010_create_early_warning_indicators_table` (`early_warning_indicators`, `indicator_scenarios` with a short unique index name; runs the narrative-string import); models `EarlyWarningIndicator` (`FREQUENCIES`, `SOURCE_TYPES`, `STATUSES`, `DIRECTIONS`) and `IndicatorScenario`; `ScenarioPlanningProject::indicators()` (scoped binding); `EarlyWarningIndicatorService` (G5 required; links must be the exercise's own critical uncertainty / included force; directions rewritten per save; `discriminates`; `complete()`; static `importNarrativeIndicators()` deduplicating per exercise, safe to repeat); `EarlyWarningIndicatorRequest`; `EarlyWarningIndicatorController`; routes `scenario-planning.indicators.*`; step 9 status. All nine steps now have explicit status rules.
- **Frontend:** `Pages/ScenarioPlanning/Indicators.jsx` (register + narrative strings with "make indicator"), `IndicatorCard` (direction per quadrant, source type, not-discriminating badge), `IndicatorDialog` (direction grid, links, metric, baseline, frequency, source, owner, status, threshold), `hooks/use-early-warning-indicators.js`, `INDICATOR_DIRECTIONS` / `INDICATOR_FREQUENCIES` / `INDICATOR_SOURCES`; link from the step 8 page.
- **Scope notes:** observations, signal matching, scenario relevance view and threshold triggers stay P2 (G19).
- **Dev data:** sample exercise has the indicator "xEV adoption growth" (rising in two quadrants, falling in two).
- **Docs:** roadmap R1.9 done; matrix 9.1–9.7 and 9.12 complete (counts 66/13/13/2); audit G18 fixed; `feature_list.json` FEAT-030.
- **Next recommended action:** user review and commit; then R1.10 or R1.11.

### 2026-11-01 — Session 33 (R1.8 strategic responses)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/StrategicResponseTest.php` (7) failed first. Migration `2026_10_31_000009_create_strategic_responses_table` (`strategic_responses`, `response_implications`, `response_scenarios` with a short unique index name); models `StrategicResponse` (`STATUSES`, `FITS`) and `ResponseScenario`; `ScenarioPlanningProject::strategicResponses()` / `responses()` (scoped binding); `StrategicResponseService` (G5 required; links must be step 7 items of the framework; fit rewritten per save; robustness derived; ranked list; approve needs rationale + four fits; any edit → proposed; reject; `hasApproved()`); `StrategicResponseRequest` (fit keys limited to HH/HL/LH/LL); `StrategicResponseController`; routes `scenario-planning.responses.*`; step 8 status. Owner choices moved from `ScenarioPlanningProjectController` to `ScenarioPlanningProjectService::owners()` so both pages share them.
- **MySQL-only failure:** Laravel's default name for the `response_scenarios` unique index exceeded 64 characters; the first migrate run left three empty tables behind (MySQL DDL is not transactional). Dropped those empty tables, named the index `response_scenarios_unique`, migrated again.
- **Frontend:** `Pages/ScenarioPlanning/Responses.jsx` (status filter, robustness-ranked list), `ResponseCard` (fit per quadrant, robustness badge with tooltip, initiatives, links, approve / reject / edit / delete), `ResponseDialog` (fit grid per quadrant, owner, priority, links), `hooks/use-strategic-responses.js`, `RESPONSE_STATUSES` / `RESPONSE_FITS` / `ROBUSTNESS`; link from the step 7 page.
- **Deviation:** G7 uses the exercise policy (creator, owner, admin) instead of only the response owner. AI suggestions and condition links for `depends_on` stay P2.
- **Dev data:** sample exercise has one proposed response "Secure USP for each xEV model" (applies to two quadrants, not approved).
- **Docs:** roadmap R1.8 done; matrix 8.1–8.7 and 8.10 complete, 8.8 partial (counts 58/15/19/2); audit G17 fixed; `feature_list.json` FEAT-029.
- **Next recommended action:** user review and commit; then R1.9.

### 2026-10-31 — Session 32 (R1.7 challenges and opportunities)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/ScenarioImplicationTest.php` (6) failed first. Migration `2026_10_31_000008_create_scenario_implications_table` (`scenario_implications`, `implication_links` with one nullable FK per target instead of a polymorphic pair; runs the narrative-text import). `ScenarioImplication` model (`TYPES`, `IMPACT_LEVELS`, links); `ScenarioQuadrant::implicationItems()` (named so it does not clash with the `implications` text column); `ScenarioImplicationService` (G5 required; forces must be included in the exercise, conditions must belong to the quadrant; links rewritten as a whole because `sync()` cannot separate two targets in one pivot; typing an imported proposal accepts it; generic-title flag; `complete()`; static `importNarrativeImplications()` that is safe to repeat); `ScenarioImplicationController`; routes `scenario-planning.implications.*`; step 7 status.
- **Bug found and fixed:** the "same text in all four quadrants" check (conditions page, and the new items page) called `Eloquent\Collection::intersect()` on plain strings when a quadrant was empty → 500. Uses base collections now; regression test `test_the_page_renders_while_some_quadrants_have_no_conditions`.
- **Frontend:** `Pages/ScenarioPlanning/Implications.jsx`, `QuadrantImplications` (items, narrative implications text with "copy to new item"), `ImplicationDialog` (type, title, impact, priority, force and condition checklists), `hooks/use-scenario-implications.js`, `IMPLICATION_TYPES` / `IMPACT_LEVELS`; link from the conditions page.
- **Scope notes:** manual items only; AI drafts and the AI generic check stay P2.
- **Dev data:** sample exercise quadrant "Favorable · Fast" has one opportunity linked to the TKDN condition.
- **Docs:** roadmap R1.7 done; matrix 7.1–7.6 complete, 7.7 partial (counts 50/14/27/3); audit G15 fixed; `feature_list.json` FEAT-028.
- **Next recommended action:** user review and commit; then R1.8.

### 2026-10-31 — Session 31 (R1.6 narrative prompt v2 and review states)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/ScenarioNarrativeReviewTest.php` (6) failed first. Migration `2026_10_31_000007_add_review_status_to_scenario_quadrants` (`review_status` draft / reviewed / approved, `reviewed_by/at`).
- **Prompt `scenario-v2`:** SYSTEM now covers axes as critical uncertainties, the path from today to the target year, reflecting each quadrant's conditions, and keeping predetermined elements constant. The `<scenario>` block adds today, target year, predetermined elements and accepted conditions per quadrant (framework scenarios only; legacy scenarios get the same block as before). `Llm/ScenarioTest` version assertion moved to `scenario-v2`.
- **Evidence:** `ScenarioService::evidenceFor` adds signals of forces named by accepted force-behaviour conditions (label "C", shown as "condition force" in the prompt); `conditionForceIds()`; a signal shared with a condition force no longer turns into "AB".
- **Review (G6):** `ScenarioController::reviewQuadrant` (`POST /scenarios/{scenario}/quadrants/{quadrant}/review`); no narrative → refused; unedited template → cannot be approved; generation resets every quadrant to draft; reviewed or approved quadrants need the overwrite confirmation (409 otherwise); editing an approved narrative returns it to draft; an approved framework's quadrant names stay locked in this edit too.
- **Steps / overview:** step 6 locked before G5, in progress once a narrative exists, done when all four are approved; `project.unreviewed_narratives` (AI quadrants still draft) shown as a notice on the exercise page.
- **Frontend:** `QuadrantCard` review badge and actions (mark reviewed, approve, back to draft), title read-only for an approved framework; `/scenarios` overwrite confirmation counts reviewed quadrants.
- **Dev data:** unchanged (the legacy Gemini scenario's first quadrant was marked reviewed and reset to draft during the check).
- **Docs:** roadmap R1.6 done; matrix 6.2, 6.3, 6.6 complete (counts 44/17/30/3); audit G14 fixed, G13 partly; `feature_list.json` FEAT-027.
- **Next recommended action:** user review and commit; then R1.7.

### 2026-10-31 — Session 30 (R1.5 scenario conditions)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/ScenarioConditionTest.php` (7) failed first. Migration `2026_10_31_000006_create_scenario_conditions_table`; `ScenarioCondition` model (`KINDS`), `ScenarioQuadrant::conditions()`; `ScenarioConditionService` (G5 required; pole expression needs an axis; force behaviour needs an included force outside both axes; append order with a quadrant lock; move up/down; quadrant list with `shared` flag for a text present in all four quadrants; predetermined list; non-axis force options; `complete()` = ≥2 accepted conditions per quadrant); `ScenarioConditionController` (quadrant / condition must belong to the exercise framework, else 404); routes `scenario-planning.conditions.*`; step 5 status (locked before G5, in progress, done).
- **Frontend:** `Pages/ScenarioPlanning/Conditions.jsx`, `QuadrantConditions`, `ConditionDialog` (kind toggle, axis / force select), `hooks/use-scenario-conditions.js`, `CONDITION_KINDS` in `domain/scenarioPlanning.js`; link from the approved framework page.
- **Scope notes:** manual conditions only (`origin` human, `review_status` accepted); AI drafts with accept/reject stay P2. The narrative prompt does not read conditions yet (R1.6). Conditions are read-only while the framework is reopened.
- **Dev data:** sample exercise quadrant "Favorable · Fast" has two conditions (pole A, assumption). All included forces of the sample are axis members, so force-behaviour conditions have no options there.
- **Docs:** roadmap R1.5 done; matrix 5.1–5.4 complete (counts 41/20/30/3); audit G12 fixed; `feature_list.json` FEAT-026.
- **Next recommended action:** user review and commit; then R1.6.

### 2026-10-31 — Session 29 (Cross-Impact hover fix, R0.5 scenario framework, throttle keys)

- **Cross-Impact network graph:** the detail panel was an overlay on top of nodes 9–12; hovering those nodes opened it under the cursor, which closed it again (flicker loop). The panel now sits below the canvas in a fixed-height slot with a hint when nothing is hovered (`CrossImpactNetworkGraph.jsx`).
- **R0.5 RED → GREEN:** `tests/Feature/ScenarioPlanning/ScenarioFrameworkTest.php` (12) failed first. Migration `2026_10_31_000005_add_framework_to_scenarios` (`project_id` unique, `axis_*_uncertainty_id` restrict, `framework_status`, `approved_by/at`, axis force FKs nullable + null on delete, `scenario_quadrants.summary`, nullable narrative). `Scenario` helpers (`axisName`, `axisForceIds`, `defaultTitle`, framework flags); `ScenarioPlanningProject::framework()`, `frameworkApproved()`, `withdrawFrameworkApproval()` (called from every G4 withdrawal). `ScenarioFrameworkService` (create with four quadrants, poles, quadrant name/summary, approve G5, reopen, `syncAxes` after a replacement axis), `ScenarioFrameworkRequest`, `ScenarioFrameworkController`, routes `scenario-planning.framework.*`. Step 4 done at G5; steps 5–9 open at G5.
- **Narratives:** `ScenarioNarrativeService::generate` fills quadrant rows in place (ids kept) and keeps an approved framework's names; a framework must be approved before generation; evidence and prompt use the uncertainty name and all member forces. `ScenarioController` refuses axis edits of a framework and deletion of an approved one; `auth()` helper replaced with `Auth::id()` in that controller.
- **AC4:** `DrivingForce` hard delete is refused while the force belongs to an approved framework axis.
- **Frontend:** `Pages/ScenarioPlanning/Framework.jsx`, `FrameworkMatrix`, `PolesDialog`, `QuadrantDialog`, `hooks/use-scenario-framework.js`; link from the uncertainties page; `/scenarios` shows the exercise link, disables generation until G5, hides delete for an approved framework; `QuadrantCard` shows the summary, "Narasi belum dibuat" and no provenance badge before any generation.
- **Pre-existing bug fixed:** nested `throttle:N,1` middlewares shared the group's per-user key, so `/scenarios/{id}/generate` (10/min), `/signals/ingest` (15/min), `/dashboard/simulate`, the visualization group, cross-impact scoring and the operator switch counted every request in the group. Each now has its own prefix (`throttle:10,1,scenario-generate`, ...). Regression test `test_ordinary_requests_do_not_use_up_the_generation_limit`.
- **Dev data:** sample exercise has an approved framework; quadrant LL renamed "Stalled Transition" with a summary. No narrative generated (the tenant has a live LLM key).
- **Docs:** roadmap R0.5 done; matrix 4.1, 4.2, 4.4, 4.6, 4.10 complete (counts 37/22/32/3); audit G11 fixed, G16 partly; `feature_list.json` FEAT-025.
- **Next recommended action:** user review and commit; then R1.5.

### 2026-10-31 — Session 28 (Tooltip sweep, R0.4 critical uncertainties, two frontend state bugs)

- **Tooltip sweep (user request):** new `Components/HintTooltip.jsx` (shadcn tooltip with its own provider). Replaced every native browser tooltip: matrix points (now focusable `g`, svg uses `aria-label` instead of `<title>`), Cross-Impact network edges, Cross-Impact legend, column numbers and cells, Status of Action marks, review "Reason" cells, ingestion progress title, notification title; removed a redundant `title` on the loop badge. Remaining `title=` props are component titles; Recharts adds an empty `<title>`.
- **R0.4 RED → GREEN:** `tests/Feature/ScenarioPlanning/CriticalUncertaintyTest.php` (11) failed first. Migration `2026_10_31_000004_create_critical_uncertainties_table`; `CriticalUncertainty` model; project relations `criticalUncertainties()` / `uncertainties()` (scoped binding), `uncertaintiesApproved()`, `withdrawUncertaintyApprovals()`; `CriticalUncertaintyService` (G3 required; members must be included, non-predetermined exercise forces; exactly two approved on A/B under a row lock; |cross-impact| ≥ 2 needs acknowledgement; approved locked until withdrawn; pair suggestions); `CriticalUncertaintyRequest`; `CriticalUncertaintyController`; G4 cascade from G1/G2/G3 withdrawal; step 3 done and steps 4–9 open at G4 (`ProjectAssessmentTest` assertion updated accordingly).
- **Frontend:** `Pages/ScenarioPlanning/Uncertainties.jsx`, `UncertaintyCard`, `UncertaintyFormDialog`, `ApproveUncertaintyDialog`, `PairSuggestions`, `hooks/use-critical-uncertainties.js`; link from the scores page.
- **Pre-existing bugs found in the browser check and fixed:** (1) `app.jsx` created a new page wrapper component on every Inertia visit, so React remounted the page and `preserveState: true` never worked (dialogs closed and lost input on validation errors app-wide); wrappers are now cached per page. (2) `lib/inertia-submit.js` `inertiaVisit` replaced the caller's `onFinish`, so busy/saving flags never reset; it now calls it. Follow-on: four dialogs reset their state whenever their prop object changed identity; they now reset only when another record is opened (`?.id`).
- **Risk:** with state now preserved on `preserveState` visits, other pages keep their local state after such visits as Inertia intends; only the scenario planning pages and the Members invite dialog were exercised in the browser.
- **Defaults used:** client questions 3–5 (consensus score, coordinator approves with reason, grouping allowed, predetermined not an axis); noted in `SCENARIO_PLANNING_CLIENT_QUESTIONS.md`.
- **Dev data:** sample exercise now has G3, "Government Regulation" (TKDN, axis A) and "Technology Development" (LFP + Solid Battery, axis B, approved with acknowledgement of cross-impact 3).
- **Docs:** roadmap R0.4 and R1.4 done; matrix 2.11, 3.7, 3.8, 3.9, 3.12 complete, counts updated; audit G09 and G06; `feature_list.json` FEAT-024.
- **Next recommended action:** user review and commit; then R0.5.

### 2026-10-31 — Session 27 (Scenario roadmap R1.1: exercise scores, matrix, gate G3)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/ProjectAssessmentTest.php` (10 tests) failed first.
- **Backend:** migration `2026_10_31_000003_create_force_assessments_table` (+ `scenario_planning_projects.scores_confirmed_by/at`, backfill of organization ratings for existing exercise forces as `origin = library`); `ForceAssessment` model; `ProjectDrivingForce::consensus()`; `ProjectAssessmentService` (score needs G2 and an included force; changing a number after G3 withdraws it, a rationale edit does not; G3 needs every included force scored; list numbered in method order); `ForceAssessmentRequest`; `ProjectAssessmentController`; routes under `/scenario-planning/{project}/assessment`. `ProjectDrivingForceService` copies the organization rating on add; G2 withdrawal also withdraws G3; G1 withdrawal clears G2 and G3. `ScenarioPlanningProjectService`: `HIGH_SCORE = 6`, step 3 scoped, steps 4–9 open after G3.
- **Frontend:** `Pages/ScenarioPlanning/Assessment.jsx`; `UncertaintyImpactMatrix` (SVG, numbered points, candidate and predetermined zones), `ScoreList`, `ScoreDialog` (rubric hints from the extraction prompt); `hooks/use-project-assessment.js`; domain `classifyScore`, `SCORE_CLASSES`, `matrixPoints`.
- **Decisions:** gate G3 added (target workflow 3 → 3b); organization ratings are only copied, never written from an exercise; threshold fixed at 6 (per-exercise setting not built).
- **Deferred:** spec step 3 AC 5 (score change flags an approved framework) needs critical uncertainties → R0.4 / R1.10.
- **Docs:** roadmap R1.1 done; matrix 3.4 and 3.5 complete, counts updated; audit G08 fixed, G02 updated; `feature_list.json` FEAT-023.
- **Next recommended action:** user review and commit; send questions to Pak Jaka; then R0.4.

### 2026-10-31 — Session 26 (Scenario roadmap R0.2: exercise driving force list + gate G2)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/ProjectDrivingForceTest.php` (10 tests) failed first.
- **Backend:** migration `2026_10_31_000002_create_project_driving_forces_table` (link table + `scenario_planning_projects.forces_confirmed_by/at`); `ProjectDrivingForce` model; `ProjectDrivingForceService` (add needs G1; G2 needs G1 + one included force; changing inclusion or removing an included force withdraws G2; list in method order; library from any month; coverage per category); `ProjectDrivingForceRequest` (own tenant, not soft-deleted); `ProjectDrivingForceController`; nested routes with `scopeBindings()`. `ScenarioPlanningProjectService`: withdrawing G1 also withdraws G2; step 2 status from the list and G2; steps 3–9 open after G2; step links computed on the server (`href`, `scoped`).
- **Frontend:** `Pages/ScenarioPlanning/DrivingForces.jsx`; `AddForcesDialog`, `EditForceDialog`, `ProjectForceList`, `CoverageChips`; `hooks/use-project-forces.js`; domain helpers `INCLUSION_STATUSES`, `groupCoverage`, `filterLibrary`; step list and workspace text updated for G2.
- **Decisions:** gate G2 added now (target workflow 2 → 3); new forces are still created in the Driving Force module (linked from the page); inclusion ignores Status of Action (part of R1.4).
- **Dev data:** sample exercise now has TKDN Regulation, LFP Battery and Solid Battery included, an influence note on TKDN, and an agreed list.
- **Docs:** roadmap R0.2 done, R1.4 partial; matrix rows 2.5, 2.10 complete, 2.11 and 5.4 partial, counts updated; audit G02; `feature_list.json` FEAT-022.
- **Next recommended action:** user review and commit; then R1.1 (schema) and R0.4.

### 2026-10-31 — Session 25 (Scenario roadmap R0.1 + R1.13: project and key focal issue)

- **RED → GREEN:** `tests/Feature/ScenarioPlanning/ProjectTest.php` (9 tests) failed first.
- **Backend:** migration `2026_10_31_000001_create_scenario_planning_projects_table`; `ScenarioPlanningProject` (tenant-scoped, soft deletes, uuid key); `ScenarioPlanningProjectPolicy` (creator, owner, admin roles); `ScenarioPlanningProjectRequest` (target year from next year; owner must be in the tenant via `TenantRule`); `ScenarioPlanningProjectService` (create, update that withdraws G1 when question/purpose/target year change, confirm, nine-step status with links to today's modules); `ScenarioPlanningProjectController`; routes `/scenario-planning` gated by `view-scenario` / `manage-scenario`.
- **Frontend:** `Pages/ScenarioPlanning/Index.jsx` and `Show.jsx` (< 150 lines each), `Components/ScenarioPlanning/ProjectForm.jsx` and `StepList.jsx`, `domain/scenarioPlanning.js`, `hooks/use-project-dialog.js`; sidebar item "Scenario Planning".
- **Deviations from the roadmap wording:** no fake "legacy" project per tenant; `scenarios.project_id` deferred to R0.5.
- **Also fixed:** date-dependent failure in `TenantLlmQuotaTest` found by today's run (31 October).
- **Dev data:** created and confirmed the deck's example project "Elektrifikasi Kendaraan 2030" through the UI as the browser check (left in place as sample data).
- **Docs:** roadmap R0.1 and R1.13 done; matrix step 1 rows complete (1.7 AI refinement still missing) and counts updated; audit G01 fixed; `feature_list.json` FEAT-021 added (passing).
- **Next recommended action:** user review and commit; then R0.2.

### 2026-10-30 — Session 24 (Scenario roadmap R0.3: eleven-category taxonomy)

- **RED → GREEN:** `tests/Feature/Taxonomy/DimensionTaxonomyTest.php` (6 tests) failed first.
- **Change:** `App\Support\DimensionTaxonomy` holds the 11 categories (code, name, environment, order, legacy names) and `align()`; migration `2026_10_30_000002_align_dimension_taxonomy` adds `dimensions.code` (unique) and `sort_order`, then aligns existing rows only (fresh installs are seeded); `DefaultSystemSeeder` calls `align()` (`database/data/dimension.json` removed); `database/data/driving_force.json` seeds by category code ("New comers" now New Entrant); `Dimension::ordered()` used by every dimension list, the extraction prompt and reports; keyword rules for the no-AI path cover all 11; radar has 11 sectors (360/11 degrees, narrower fans); knowledge-graph colours and two chart descriptions updated. The synthetic clustering harness keeps its own fixed names (benchmark data, not the user taxonomy).
- **Interim decision:** "Regulation" is renamed to "Legislative" with its forces, pending client question 5; noted in `SCENARIO_PLANNING_CLIENT_QUESTIONS.md`.
- **Dev DB:** before `1 Economy, 2 Ecology, 3 Regulation, 4 Technology, 5 Substitute, 6 Supplier, 7 Customer, 8 Competitor`; after: same ids renamed, plus 9 Political, 10 Social, 11 New Entrant. The migration's `down()` drops the new columns only and does not rename back.
- **Docs:** roadmap R0.3 done; matrix row 2.3 Complete and summary counts updated; audit G03 fixed.
- **Verification executed:** see Verification History row "Scenario roadmap R0.3 taxonomy".
- **Next recommended action:** user review and commit; then R0.1.

### 2026-10-30 — Session 23 (AI guardrails: R1.14 relevance filter, R2.10 compliance suite)

- **Order (user):** AI guardrails first, then scenario roadmap R0.3. Both tasks were queued by the side session "Foresight Radar feature alignment audit".
- **R1.14 RED → GREEN:** 4 new tests in `LlmSignalExtractionTest` failed first. `SignalExtractionPrompt` → `extract-v2` (top-level `is_relevant`, `relevance_reason`); `LlmSignalExtractor` treats only an explicit `false` as irrelevant and drops any returned signals (`discarded_irrelevant`); `SignalExtractionService` stores a notice with the reason and `progress()` reports `extraction.irrelevant`; Signals page and global notification show a warning. Decision: keyword (no-AI) path unchanged.
- **R2.10:** `tests/Fixtures/llm-compliance/fixtures.json` (relevant, irrelevant, injection-in-document, injection-in-evidence); `PromptComplianceTest` (11 guardrail cases: injected instructions stay in data tags and cannot skip review, fabricated quote, clamped/unknown values, extra fields ignored, irrelevant-with-signals, malformed list, enumerated refs, `[S99]` stripped, uncited quadrant rejects all, missing quadrant → template, extra quadrant fields ignored) + 2 tests for the command; `php artisan llm:compliance` live report gated by `LLM_COMPLIANCE_LIVE` (`config/services.php`), read-only, compares a candidate model via `--provider/--model/--base-url/--api-key-env`. All guardrail cases passed on first run (they pin existing behaviour); residual risk documented: a verbatim quote of injected text can only be caught in review, and it stays PENDING.
- **Docs:** `docs/product/LLM_INTEGRATION.md` (extract-v2, new grounding rules, "Uji kepatuhan prompt" section); roadmap R1.14 / R2.10 marked done.
- **Verification executed:** see Verification History row "AI guardrails R1.14 + R2.10".
- **Not covered:** live mode was not run against a real provider (spends tokens; needs the user's go-ahead and key).
- **Next recommended action:** scenario roadmap R0.3 (taxonomy).

### 2026-10-30 — Session 22 (Remaining tenant findings + G24)

- **Decisions (user, 2026-10-30):** TENANT-007 operators pick a workspace; TENANT-008 tenant key + token quota; TENANT-010 invitation-only; INVITE-008 resolve conflicts at acceptance.
- **TENANT-006:** removed the `APP_ENV=testing` fallback in `EnforceTenantContext`. Guard: `TenantIsolationTest::test_user_without_tenant_or_platform_role_is_denied`. `UserFactory` still defaults to tenant 1 (a real tenant from the backfill migration).
- **TENANT-009:** foreign member / invitation → 404 like an unknown uuid. Guard: `TenantMemberAuthorizationTest::test_foreign_member_is_indistinguishable_from_unknown_uuid`.
- **TENANT-010:** self-registration removed (routes, controller, page, config flag, `canRegister`, Welcome links). Guard: rewritten `RegistrationTest`.
- **INVITE-008:** uniform invite response for any email except own members; accept page shows `account_exists` (409) to the mailbox owner; `tenant-invites` limiter (10/min per inviter, 50/hour per tenant). Guards in `TenantMemberAuthorizationTest`, `TenantInvitationLifecycleTest`, `TenantManagementTest`.
- **TENANT-007:** `OperatorWorkspaceController` + header `OperatorWorkspaceSwitcher`; `TenantContext::workspaceRequired` makes `TenantScope` empty and `BelongsToTenant` refuse creates (403 via `TenantSecurityException::render` and `HandlesApiErrors`). Guard: `OperatorWorkspaceTest` (7).
- **TENANT-008 / G24 (also requested by the side session):** `tenant_llm_usages` table, `TenantLlmQuota`, `QuotaLimitedLlmClient` around every client (platform default included); resolver order user key (unless tenant disallows BYOK) → tenant key → platform; Organization page AI panel (key write-only, usage meter, storage quota labelled display-only). `ScenarioNarrativeService::assertGeneratable()` now checks the client it generates with; the new test fails on the old code (verified by temporarily restoring it). Guards: `TenantLlmQuotaTest` (9), job-level tests in `ScenarioTest` (2) and `LlmSignalExtractionTest` (1); container tests updated to assert `inner()`.
- **Also:** `docs/product/SCENARIO_PLANNING_CLIENT_QUESTIONS.md` (36 questions on the PPT for the client); roadmap R3.2 marked done; side-session guardrail tasks added as R1.14 and R2.10.
- **Verification executed:** see Verification History row 2026-10-30 "TENANT-006..010 + INVITE-008 + G24". PHP-FPM reloaded and `laravel_queue` restarted after the changes.
- **Not covered:** no tenant-less operator account exists in the dev DB, so the workspace picker was verified by feature tests only, not in the browser. The browser console showed 401s from the extraction poller on the login page before sign-in (pre-existing).
- **Git:** TENANT-005 / INVITE-006 were committed by the user as `ceaf715`. This session's changes are uncommitted; the two deleted registration files are staged as deletions (`git rm`).
- **Next recommended action:** user review and commit; then R1.14 / R2.10 or R0.3 as the user chooses.

### 2026-10-30 — Session 21 (TENANT-005 + INVITE-006 Remediation)

- **TENANT-005:** completed the in-progress work. `App\Support\TenantRule::exists()` scopes `exists:` rules to the context tenant; used in `ReviewSignalRequest`, `CrossImpactRequest`, `ScenarioRequest`, `SimulationRequest`, `DrivingForceRequest`. Grep confirmed the remaining plain `exists:` rules target global lookups only. Guard: `tests/Feature/Security/TenantAwareExistsRulesTest.php` (5 tests; a foreign id gets the same 422 as an unknown one).
- **INVITE-006 RED:** added 5 tests to `TenantMemberAuthorizationTest`; `test_last_admin_cannot_demote_self` and `test_last_admin_cannot_be_removed` failed, three positive controls (peer demotion, self-demotion with another admin, peer removal) passed.
- **INVITE-006 GREEN:** `TenantMemberController::isLastAdmin()` runs inside a transaction with the tenant row locked; `updateRole` (to a non-admin role) and `removeMember` return a flash `error` and change nothing when the target is the tenant's only admin. Decision: admins may still demote or remove peers while another admin remains.
- **Verification executed:** related suites 45 passed; `tests/Feature/Settings` + `tests/Audit` 56 passed (audit suite 6/6, no failing reproductions left); `docker exec laravel_app composer verify` exit 0, PHPUnit 342 passed (2,952 assertions). PHP-FPM reloaded (`kill -USR2 1`).
- **Not covered:** no browser run of the last-admin toast (backend-only change; the flash/toast path was browser-verified in UX-001). Row locks are not exercised by the SQLite test database.
- **Docs:** `docs/audit/TENANT_INVITATION_READINESS_AUDIT.md` remediation table, finding headers and checklist updated. `feature_list.json` FEAT-020 → `passing`.
- **Next recommended action:** review and commit these TENANT-005 / INVITE-006 changes (earlier remediation is already in `307493d`), then scenario roadmap R0.3.

### 2026-10-30 — Session 20 (Scenario Planning Methodology & Feature Alignment Audit)

- **Goal:** Audit Foresight Radar against the nine-step method in `docs/Scenario Planning Methodology - Part of Era Jaya.pptx` and produce a product blueprint. No code, no migrations.
- **Method:** Read all 26 slides (text extracted from the PPTX XML; `python-pptx` not installed). Traced routes → controllers → services → prompts → jobs → models → migrations → seed data → React pages → tests.
- **Deliverables:** `docs/product/SCENARIO_PLANNING_METHODOLOGY.md`, `docs/audit/SCENARIO_PLANNING_FEATURE_AUDIT.md`, `docs/audit/SCENARIO_PLANNING_FEATURE_MATRIX.md`, `docs/product/SCENARIO_PLANNING_TARGET_WORKFLOW.md`, `docs/product/SCENARIO_PLANNING_FEATURE_SPECIFICATION.md`, `docs/audit/SCENARIO_PLANNING_DATA_MODEL_GAP.md`, `docs/product/SCENARIO_PLANNING_DEVELOPMENT_ROADMAP.md`.
- **Key findings:** no scenario planning exercise entity (focal issue is optional text per scenario); forces and scores are tenant-wide and lists default to the current month; taxonomy has 8 of 11 deck categories; axes are single forces, so the deck's "Government Regulation" (Politic + Legislative) cannot be modelled and the two-uncertainty decision is not recorded; quadrants exist only after narrative generation and FINAL is not reachable in the UI; steps 5 and 8 absent; 7 and 9 are a text field and a string list. Narrative generation (citations, verified evidence, async job, provenance) is the best-aligned part. Existing LLM gateway is sufficient.
- **Needs Verification:** `TenantLlmSetting` appears unused by `LlmClientResolver`; `ScenarioNarrativeService::assertGeneratable` checks the default client rather than the user's resolved client (G24). No browser session was run.
- **Side observations:** `ScenarioController` uses `auth()->id()` (AGENTS.md §10); `docs/product/DOMAIN_GAPS.md`, `FORESIGHT_DOMAIN_MODEL.md`, `SIGNAL_TO_INSIGHT_SPEC.md` are outdated.
- **Verification executed:** none of the code gates (docs-only change). Consistency check of matrix vs roadmap priorities by script.
- **`feature_list.json`:** unchanged (no feature status changed).
- **Next recommended action:** finish TENANT-005 / INVITE-006; then roadmap R0.3 and the R0.1 → R0.5 vertical slice.

### 2026-10-26 — Session 19 (TENANT-002 Remediation: queued job tenant context)

- **RED:** `tests/Feature/Security/QueuedJobTenantContextTest.php` (6 tests, via `dispatchSync` so job middleware runs as in the worker): 5 failed (scope reset kept tenant A; job leaked tenant B into the dispatching request; deleted/suspended tenant jobs ran; suspended-tenant narrative ran), 1 passed (narrative runs as its own tenant).
- **GREEN:** `TenantContext` registered with `scoped()` (the worker forgets scoped instances before each job); `TenantContext::runAs()` saves and restores context; new `app/Jobs/Middleware/RunInTenantContext.php` fails jobs whose tenant is missing, soft-deleted or inactive (the job's `failed()` marks the source/scenario FAILED; no LLM call) and otherwise runs the job via `runAs()`. `ExtractSignals` and `GenerateScenarioNarrative` use it via `middleware()`; their inline `setTenant()` is removed. The superseded audit reproduction (it called `handle()` directly, bypassing middleware) was removed from `tests/Audit`.
- **Extra defect fixed:** on the `sync` queue the old jobs left their tenant in the dispatching request's context (TENANT-002b).
- **Verification executed:** targeted run of the new tests plus `tests/Feature/Llm`, `ScenarioHarnessTest`, `TenantIsolationTest`, `SignalIngestionTest` -> 85 passed. `docker exec laravel_app composer verify` -> Pint 292 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 332 passed (2,914 assertions, 241.99s). `php artisan test tests/Audit` -> 2 failed / 4 passed. `laravel_queue` restarted (queue idle) so the worker runs the new job code.
- **Not covered:** jobs do not re-check that the dispatching user is still a member or permitted; no real worker run with a suspended tenant was executed (covered by `dispatchSync` tests).
- **Next recommended action:** TENANT-005, then INVITE-006.

### 2026-10-26 — Session 18 (UX-001 + browser-run follow-ups E2E-001..004)

- **RED:** `tests/Feature/Settings/MembersUiContractTest.php` (3 tests) and 2 new tests in `TenantInvitationLifecycleTest`: 4 failed (flash success, flash error, referrer meta, role display name), 1 passed (uuid contract; the server side was already right, the bug was in the JS).
- **GREEN:** `HandleInertiaRequests` shares `flash`; `resources/js/lib/flash-toast.js` registered in `app.jsx`; `Members.jsx` sends `member.uuid` and has corrected invite copy; `TenantMemberController::removeMember` flashes `error`; `app.blade.php` referrer meta on `invitations.*`; `AcceptInvitationController` sends the role display name; `AcceptInvitation.jsx` signed-in state has a sign-out button. `TenantManagementTest` self-removal assertion moved to `assertSessionHas('error')`. The UX-001 reproduction was removed from `tests/Audit`.
- **Design correction during the run:** a first version showed toasts from a `useEffect` on `page.props.flash` in `AuthenticatedLayout`; the browser showed the first toast but not repeated identical ones, so it was replaced by the global `router.on('success')` listener (verified: three consecutive toasts).
- **Verification executed:** `docker exec laravel_app composer verify` -> Pint 290 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 326 passed (2,902 assertions, 359.43s). `npm run build` -> PASS (1m 18s). Browser (test tenant `E2E Invite Audit`): role change and revert via the action menu hit `/settings/members/{uuid}/role` and toasted; repeated identical action toasted again; accept link while signed in shows "Keluar dari akun ini", which signs out; guest accept page shows "Board of Directors" and a `no-referrer` meta before the fonts link. `php artisan test tests/Audit` -> 3 failed / 4 passed.
- **Left in the dev database:** pending test invitation 2 (`e2e-invitee2@invite-audit.test`, tenant 2), created directly via tinker without email.
- **Next recommended action:** TENANT-002.

### 2026-10-26 — Session 17 (End-to-end browser verification of the invitation flow)

- **Setup:** `MAIL_MAILER` set to `log` in `.env` and `laravel_queue` restarted; isolated tenant `E2E Invite Audit` (id 2) with admin `e2e-admin@invite-audit.test` created via tinker (generated password kept in the session scratchpad, not in the repo).
- **Executed in the built-in browser against http://127.0.0.1:8080:** admin login, invite `e2e-invitee@invite-audit.test` as BOD, email processed by `laravel_queue` into `laravel.log`, link refused while signed in (403), accepted as guest (account created in tenant 2 as bod, verified, signed in), Members page as the new member (2 members, no management controls), reused link 410, forged signature 403. All PASS; details in the audit doc "End-to-end browser verification" section.
- **Found:** E2E-001 nginx overrides the accept page `Referrer-Policy`; E2E-002 stale invite dialog copy; E2E-003 accept page shows the role key; E2E-004 signed-in state has no sign-out action. Pre-existing: no flash message after invite; extraction poller 401s on guest pages.
- **Restored:** `MAIL_MAILER=smtp`, `laravel_queue` restarted (`config('mail.default') = smtp`).
- **Left in the dev database:** tenant 2, users `e2e-admin@invite-audit.test` and `e2e-invitee@invite-audit.test`, invitation 1 (accepted).
- **Next recommended action:** UX-001 plus E2E-001..004.

### 2026-10-26 — Session 16 (Invitation Lifecycle: INVITE-003/004/005/007/009)

- **RED:** `tests/Feature/Settings/TenantInvitationLifecycleTest.php` (13 tests): 12 failed, 1 false pass (old code returned 500 after writing the row; the test now also asserts a redirect).
- **GREEN:**
  - `app/Services/TenantInvitationService.php`: pending invitations only; `sha256` token hash; transaction with the tenant row locked for the capacity check; re-invite rotates the token; `resolve()` returns valid / invalid / expired / accepted / unavailable; `accept()` re-checks under `lockForUpdate`, refuses existing emails, creates the verified account with the invited tenant and role, and consumes the invitation.
  - `app/Notifications/TenantInvitationNotification.php`: queued mail (afterCommit, 3 tries, 60s backoff) carrying the signed link.
  - `app/Http/Controllers/Auth/AcceptInvitationController.php` + `routes/auth.php`: `signed` routes `GET/POST /invitations/{id}/accept` (throttle 30/10 per minute); signed-in visitors get 403; blocked states render 410; `Referrer-Policy: no-referrer`.
  - `resources/js/Pages/Auth/AcceptInvitation.jsx` (new) and Members invite dialog copy.
  - `TenantMemberController::invite` delegates to the service; the success message says the email was scheduled.
  - `TenantManagementTest::test_admin_can_invite_and_create_new_member` rewritten as `..._new_member_as_pending_invitation` (the old behaviour was the defect).
- **Verification executed:** `docker exec laravel_app composer verify` -> first run 1 Larastan error (`Response::header()` on a Symfony response, fixed); rerun Pint 289 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 321 passed (2,851 assertions, 196.26s). `npm run build` -> PASS (1m 4s; `table.jsx`/`alert-dialog.jsx` sourcemap warnings are pre-existing). `php artisan test tests/Audit` -> 4 failed / 4 passed.
- **Not executed:** browser check of invite and accept pages, real email delivery (dev `MAIL_MAILER=smtp` untested), MySQL concurrency.
- **Next recommended action:** End-to-end browser/mail verification, then UX-001.

### 2026-10-26 — Session 15 (TENANT-003 Remediation)

- **RED:** `tests/Feature/Security/TenantStatusEnforcementTest.php` (4 tests): 3 failed (suspended JSON read 200, suspended JSON write 201, soft-deleted JSON read 200), 1 passed (active tenant control).
- **GREEN:** `EnforceTenantContext` checks tenant status on every request instead of only non-JSON/Inertia ones. Soft-deleted tenants resolve to null and are denied. The matching reproduction was removed from `tests/Audit`.
- **Side effect:** one extra constant query per JSON request. `PhaseOneRemediationTest::test_perf_002_...` budget raised from 12 to 13 with a comment; the test still detects N+1 (10 rows). A cache was rejected because it would let a suspended tenant through for its TTL.
- **Verification executed:** `docker exec laravel_app composer verify` -> first run 1 failed (the perf budget above, 13 > 12); after the adjustment Pint 285 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 308 passed (2,733 assertions, 445.59s). `php artisan test tests/Audit` -> 7 failed / 4 passed.
- **Not executed:** browser check; queued jobs still ignore tenant status (part of TENANT-002).
- **Files changed:** `app/Http/Middleware/EnforceTenantContext.php`, `tests/Feature/Security/TenantStatusEnforcementTest.php`, `tests/Feature/Audit/PhaseOneRemediationTest.php`, `tests/Audit/TenantInvitationReadinessAuditTest.php`, audit doc, `PROGRESS.md`, `feature_list.json`.
- **Next recommended action:** P1 INVITE-003/004.

### 2026-10-26 — Session 14 (TENANT-001 Remediation + permissions migration)

- **Migration:** `docker exec laravel_app php artisan migrate --force` ran `2026_10_26_000001_add_tenant_management_permissions` on the dev database; admin, super-admin and developer now hold `manage-members` and `manage-organization`, bod holds neither.
- **RED:** `tests/Feature/Security/DrivingForcePicTenantScopeTest.php` (4 tests): 3 failed, 1 passed (own-tenant PIC control).
- **GREEN:** `DrivingForceController::index` filters PIC options by the `TenantContext` tenant; `DrivingForceRequest` uses `Rule::exists('users','id')->where('tenant_id', ...)` on create and update. The platform bypass (no tenant id) is unchanged (TENANT-007). The matching reproduction was removed from `tests/Audit`.
- **Verification executed:** `docker exec laravel_app composer verify` -> Pint 284 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 304 passed (2,728 assertions, 201.45s). An earlier run was killed with exit 137 while other container commands ran in parallel; the rerun alone passed. `php artisan test tests/Audit` -> 8 failed / 4 passed.
- **Not executed:** `npm run build` (no frontend change), browser check of `/driving-force`.
- **Files changed:** `app/Http/Controllers/DrivingForceController.php`, `app/Http/Requests/DrivingForceRequest.php`, `tests/Feature/Security/DrivingForcePicTenantScopeTest.php`, `tests/Audit/TenantInvitationReadinessAuditTest.php`, audit doc, `PROGRESS.md`, `feature_list.json`.
- **Next recommended action:** P1 TENANT-003.

### 2026-10-26 — Session 13 (P0 Remediation: INVITE-002, INVITE-001, TENANT-004)

- **Goal:** Fix the P0 audit findings with TDD in the root checkout.
- **RED:** `tests/Feature/Settings/TenantMemberAuthorizationTest.php` (10 tests): 9 failed, 1 passed (members can still view the pages).
- **GREEN:**
  - `manage-members` and `manage-organization` permissions (`database/data/permission.json`, `role.json`, migration `2026_10_26_000001_add_tenant_management_permissions.php`, granted through roles only).
  - `routes/web.php`: `->can('manage-members')` on invite / role / remove / cancel; `->can('manage-organization')` on `PATCH /settings/organization`.
  - `TenantMemberController::invite`: rejects any existing account (any tenant, no tenant, soft-deleted); the direct-attach branch is removed. `updateRole` and `removeMember` also clear direct permission grants.
  - `Members.jsx` / `Organization.jsx`: controls hidden or disabled without the permission.
  - `TenantManagementTest` setup grants the new permissions to its admin role; the fixed reproductions were removed from `tests/Audit`.
- **Verification executed:** `docker exec laravel_app composer verify` -> Pint 283 files PASS, Larastan L5 `[OK] No errors`, PHPUnit 300 passed (2,707 assertions, 509.05s). `npm run build` -> PASS (4m 18s; the `alert-dialog.jsx` sourcemap warning was already present in the baseline). `php artisan test tests/Audit` -> 9 failed / 4 passed, every failure an unfixed P1/P2 finding.
- **Not executed:** `php artisan migrate` on the dev database, browser check of the Members and Organization pages, `npm audit` (dependencies unchanged).
- **Files changed:** see the list above, plus the audit doc remediation table.
- **Next recommended action:** run the migration, then P1 TENANT-001.

### 2026-10-26 — Session 12 (Tenant Isolation & Invitation Production-Readiness Audit)

- **Goal:** Audit-first review of tenant isolation, tenant-scoped authorization, invitations, and the membership lifecycle.
- **Inspected:** routes, `bootstrap/app.php`, `EnforceTenantContext`, `HandleInertiaRequests`, `TenantScope`, `BelongsToTenant`, `TenantContext`, Settings/User/DrivingForce/SignalIngestion/Registration/Profile controllers, Form Requests, `UserPolicy`, jobs, LLM resolver, tenant migrations, role seed data, `Members.jsx`/`Organization.jsx`, docker-compose queue worker.
- **Completed:**
  - Wrote `docs/audit/TENANT_INVITATION_READINESS_AUDIT.md`: 1 Critical, 4 High, 6 Medium, 4 Low, 3 Informational findings; state machine; matrices; threat model; P0–P3 backlog.
  - Added `tests/Audit/TenantInvitationReadinessAuditTest.php` (20 tests). It sits outside the default suites, so `composer verify` is unaffected.
  - Added FEAT-020 (`blocked`) to `feature_list.json`.
- **Verification executed:**
  - `docker exec laravel_app vendor/bin/pint --test` -> PASS (280 files).
  - `docker exec laravel_app vendor/bin/phpstan analyse --memory-limit=2G` -> `[OK] No errors`.
  - `docker exec laravel_app php artisan test` -> 290 passed (2,680 assertions, 407.11s).
  - `npm run build` -> PASS (1m 29s). `npm audit --audit-level=critical` -> exit 0 (8 non-critical).
  - `docker exec laravel_app php artisan test /tmp/audit/TenantInvitationReadinessAuditTest.php` -> 16 failed, 4 passed (135.10s).
- **Not executed:** `./init.sh`, browser/Chrome DevTools MCP flows (not available; would have created accounts in the shared dev DB), MySQL concurrency, load tests.
- **Files changed:** `docs/audit/TENANT_INVITATION_READINESS_AUDIT.md` (new, gitignored `docs/`), `tests/Audit/TenantInvitationReadinessAuditTest.php` (new), `feature_list.json`, `PROGRESS.md`.
- **Blockers and risks:** INVITE-002 is exploitable by any authenticated tenant user, chained with INVITE-001.
- **Next recommended action:** Remediate P0 (INVITE-002, INVITE-001) with TDD.

### 2026-10-23 — Session 11 (Audit Remediation Execution: Phases 0, 1, 2 & 3)

- **Goal:** Execute the approved remediation plan (`docs/audits/AUDIT_REMEDIATION_PLAN.md`) using TDD (`RED -> GREEN -> REFACTOR`) across Phases 0, 1, 2, and 3, and verify against the unified quality contract.
- **Completed:**
  - Created 3 dedicated regression test suites (`PhaseZeroRemediationTest.php`, `PhaseOneRemediationTest.php`, `PhaseTwoThreeRemediationTest.php` — 15 new tests, 63 new assertions).
  - Remediated `REL-001`, `SEC-001`, `SEC-004`, `REL-002`, `PERF-001`, `PERF-002`, `PERF-003`, `SEC-003`, `SEC-005`, `REL-003`, `REL-004`, `REL-005`, `PERF-004`, `PERF-005`, `SEC-006`, `SEC-007`, and `REL-006`.
- **Verification executed:**
  - `docker exec laravel_app composer verify` -> Pint: 241 files PASS, Larastan Level 5: 137 files PASS, PHPUnit: 259 passed (2,503 assertions, 195.86s).
  - `npm run typecheck` -> PASS (0 errors).
  - `npm run build` -> PASS (4,728 modules in 1m 27s; `xlsx` dynamically imported; `Dashboard` manifest entry verified).
  - `npm audit --audit-level=critical` -> PASS (0 critical vulnerabilities).
- **Blockers and risks:** None.
- **Next recommended action:** Commit audit deliverables and remediation slices cleanly to `development`.

### 2026-10-23 — Session 10 (Comprehensive Performance, Security, Robustness & Reliability Audit)

- **Goal:** Conduct an evidence-based, repository-wide Performance, Security, Robustness, and Reliability Audit of Foresight Radar (`development` at `83f532a`) without modifying application code, and produce all 6 structured audit deliverables.
- **Completed:**
  - Verified knowledge graph and coverage via `codebase-memory-mcp` (`Auditor` Tier 3: `41/41` evidence paths and `5/5` scopes verified with `no_recorded_issue`).
  - Audited all 15 HTTP Controllers, 10 Domain Services, 10 Eloquent Resources, 6 FormRequests, 3 Policies, 2 Queue Jobs, LLM Clients, Routes, Middleware, React/Inertia Pages & Components, Vite bundle configuration, and GitHub Actions CI workflows.
  - Identified and documented **20 confirmed findings** (`0` Critical, `7` High, `9` Medium, `4` Low):
    - **Security (`7`):** `SEC-001` through `SEC-007` (`docs/audits/SECURITY_AUDIT.md`)
    - **Performance (`7`):** `PERF-001` through `PERF-007` (`docs/audits/PERFORMANCE_AUDIT.md`)
    - **Robustness & Reliability (`6`):** `REL-001` through `REL-006` (`docs/audits/ROBUSTNESS_RELIABILITY_AUDIT.md`)
  - Generated `docs/audits/AUDIT_SUMMARY.md`, `docs/audits/AUDIT_REMEDIATION_PLAN.md`, and `docs/audits/AUDIT_FINDINGS.json` (and synced copies to `docs/audit/`).
- **Verification executed:**
  - `docker exec laravel_app composer verify` -> Pint: 238 files PASS, Larastan Level 5: 137 files PASS, PHPUnit: 244 passed (2,440 assertions, 421.83s).
  - `npm run typecheck` -> PASS (0 errors).
  - `npm run build` -> PASS (4,731 modules in 1m 47s).
  - `npm audit --audit-level=critical` -> PASS (0 critical; 4 high, 3 moderate).
  - `docker exec laravel_app composer audit --format=json` -> 4 advisories recorded on `laravel/framework` (`<12.69.0`).
  - `npm run test:e2e:smoke` -> PASS (1/1 Chromium in 16.66s).
- **Blockers and risks:** None blocking remediation; Phase 0 items (`REL-001`, `SEC-001`, `SEC-004`, `REL-002`) should be prioritized first.
- **Next recommended action:** Execute Phase 0 and Phase 1 of `docs/audits/AUDIT_REMEDIATION_PLAN.md`.

### 2026-10-22 — Session 9 (Merge Feature Branches to Development)

- **Goal:** Merge the completed and verified Option 1 (`feature/synthetic-clustering-harness`) and Option 2 (`feature/propagated-cross-impact-simulation`) into the canonical `development` branch.
- **Completed:**
  - Switched to `development` branch.
  - Executed fast-forward merge of `feature/propagated-cross-impact-simulation` (including commits `5a7a936`, `25c3f95`, `0581d88`, `55c39c9`, `6a4ba9b`, `1f56dee`, `917437f`, `a7644ad`).
  - Updated `PROGRESS.md` to reflect unified `development` branch state.
- **Verification executed:**
  - All 244 automated backend tests, Pint, Larastan Level 5, Vite build, and NPM audit confirmed passing.
- **Blockers and risks:** None.
- **Next recommended action:** Continue feature roadmap execution or advance to next product capability.

### 2026-10-22 — Session 8 (Propagated Cross-Impact What-If Simulation)

- **Goal:** Implement Option 2 from `docs/GROWTH-PATTERN-SAAS-ANALYSIS.pdf` (Propagated Cross-Impact What-If Simulation) on dedicated branch `feature/propagated-cross-impact-simulation`.
- **Completed:**
  - Created isolated branch `feature/propagated-cross-impact-simulation`.
  - Extended `ScenarioSimulationService` (`1f56dee`) and `SimulationRequest` to support systemic propagation (`propagate: bool`).
  - Implemented calibrated linear influence propagation ($\pm 3$) adjusting connected target forces ($\Delta I_{prop}, \Delta U_{prop}$) with bounded clamping $[1, 10]$ and pure memory read-only invariant (0 DB mutations).
  - Extended `ScenarioSimulation.jsx` (`917437f`) with an interactive toggle switch, dynamic systemic status banner, and the "Efek Riak Lintas-Force (Cross-Impact Ripple Trace)" panel displaying connected impact/uncertainty shift breakdowns.
  - Updated `feature_list.json` (FEAT-012) and executed full quality gates.
- **Verification executed:**
  - `docker exec laravel_app php artisan test tests/Feature/Reasoning/ScenarioSimulationPropagationTest.php` -> 2 passed (12 assertions).
  - `docker exec laravel_app php artisan test tests/Feature/Reasoning/ScenarioSimulationTest.php` -> 3 passed (8 assertions).
  - `docker exec laravel_app php artisan test` -> 244 passed (2,422 assertions).
  - `bash ./verify.sh --quick` -> Pint PASS (238 files), Larastan Level 5 PASS (137 files), Vite PASS (4,086 modules), NPM Audit PASS (0 critical).
- **Blockers and risks:** None.
- **Next recommended action:** Review the branch diff and merge `feature/propagated-cross-impact-simulation` into `development`.

### 2026-10-22 — Session 7 (Synthetic Foresight Generator & Theory Reconciliation Harness)

- **Goal:** Adapt Option 1 from `docs/GROWTH-PATTERN-SAAS-ANALYSIS.pdf` into a deterministic synthetic data generator and theory reconciliation benchmark harness on dedicated branch `feature/synthetic-clustering-harness`.
- **Completed:**
  - Created isolated feature branch `feature/synthetic-clustering-harness`.
  - Implemented `SyntheticForesightGenerator` (`5a7a936`) producing reproducible multi-dimensional forces, taxonomies (Macro/Mezzo), and cross-impact edges via PHP 8.2 native `\Random\Randomizer`.
  - Implemented pure mathematical analytics engine (`25c3f95`): `KMeansClusterer`, `SilhouetteEvaluator` (cluster cohesion), and `PcaTransformer` (covariance power-iteration 2D/3D projection).
  - Implemented `TheoryReconciliationService` (`0581d88`) verifying causal loop polarities (odd/even negative edges), Vester archetype boundaries, scenario axis orthogonality ($|r| \le 0.70$), and cluster stability under 20% resample perturbation.
  - Implemented Artisan command `harness:eval-clustering` (`55c39c9`) and integration benchmark test `SyntheticClusteringBenchmarkTest`.
  - Registered `FEAT-018` in `feature_list.json`.
  - Executed full quality gates: Pint (237 files), Larastan Level 5 (137 files), full test suite (242 passed / 2,410 assertions), Vite production build, and NPM security audit.
- **Verification executed:**
  - `docker exec laravel_app php artisan test tests/Unit/Harness/` -> 9 passed (1,303 assertions).
  - `docker exec laravel_app php artisan test tests/Feature/Harness/` -> 2 passed (16 assertions).
  - `docker exec laravel_app php artisan harness:eval-clustering --count=60 --seed=42` -> Quality Gate PASSED.
  - `docker exec laravel_app php artisan test` -> 242 passed (2,410 assertions).
  - `bash ./verify.sh --quick` -> Pint PASS, Larastan PASS, Vite PASS, NPM Audit PASS.
- **Blockers and risks:** None.
- **Next recommended action:** Review the final feature diff and merge `feature/synthetic-clustering-harness` into `development`.

### 2026-10-22 — Session 6 (Session Resume & Baseline Harness Verification)

- **Goal:** Execute session startup protocol, confirm repository integrity, and run baseline quality verification.
- **Completed:**
  - Executed 6-step WalkingLabs session startup protocol from `AGENTS.md`.
  - Confirmed repository root (`c:\laragon\www\foresight-radar`), branch `development`, commit `4dbd313`.
  - Executed `./init.sh` -> 5/5 checks passed (Node, Docker containers, .env, dependencies, Artisan smoke test).
  - Executed `./verify.sh --quick` -> All quality gates passed (Pint 227 files, Larastan Level 5 131 files, Vite production build, NPM Audit 0 critical).
  - Updated `PROGRESS.md` with verified state and verification evidence.
- **Verification executed:**
  - `bash init.sh` -> Exit code 0 (5/5 PASS).
  - `bash verify.sh --quick` -> Exit code 0 (Pint: PASS, Larastan: PASS, Vite: PASS, Audit: PASS).
- **Blockers and risks:** None.
- **Next recommended action:** Select target feature from `feature_list.json` and proceed with implementation.

### 2026-10-22 — Session 5 (Harness Engineering Foundation Implementation)

- **Goal:** Implement the Foresight Radar Harness Engineering Foundation using WalkingLabs principles (Subsystems: Instructions, Tools, Environment, State, Feedback).
- **Completed:**
  - Created `init.sh` with automated environment validation (Node, NPM, Docker, .env keys, dependency stores, and Artisan baseline smoke check).
  - Created `verify.sh` with standardized verification pipeline and summary reporting (Pint, Larastan Level 5, PHPUnit, Vite production build, NPM audit, optional E2E smoke tests).
  - Added hybrid execution wrapper in `verify.sh` to seamlessly bridge host and containerized tools on Windows/WSL/Linux environments.
  - Implemented `feature_list.json` indexing 17 distinct Foresight Radar capabilities with priorities, explicit status vocabulary, and acceptance criteria.
  - Established `PROGRESS.md` as the canonical persistent cross-session progress ledger.
  - Updated `AGENTS.md` with explicit 6-step session startup and 5-step session wrapup protocols, safety constraints, and DoD.
- **Verification executed:**
  - `bash init.sh` -> 5/5 PASS (Exit code 0).
  - `bash verify.sh --quick` -> Pint PASS, Larastan PASS, Vite Build PASS, NPM Audit PASS (Exit code 0).
  - `docker exec laravel_app composer verify` -> Pint PASS (227 files), Larastan PASS (131 files), PHPUnit PASS (227 tests, 1,075 assertions).
- **Files changed:**
  - `init.sh` (Created)
  - `verify.sh` (Created)
  - `feature_list.json` (Created)
  - `PROGRESS.md` (Created)
  - `AGENTS.md` (Updated)
- **Blockers and risks:** None. Environment is verified green and reproducible.
- **Next recommended action:** Review the final Git diff and commit foundation artifacts to `development`.

