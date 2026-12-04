# Session Handoff — MCIT Client Area

**Last updated:** 2026-12-04 (HTTP layer build)
**Project root:** `c:\Users\DELL\Documents\mcit-website-redeveloped\mcit-website-redeveloped`
**Companion doc:** `project-documentation.md` (read this first for architecture detail)

---

## TL;DR — Where we are

The **Client Area is now fully working end-to-end** for the customer role:

- Foundation (bootstrap, DI, router, middleware, PDO layer, all repositories, security
  services, provider abstractions, 55-table schema + migrations + seeder, design system,
  layouts, icon set, `app.js`) — as before.
- **All controllers built** (`app/Controllers/*`) — Auth, Dashboard, Onboarding, Service,
  Project, Billing, Invoice, Payment, Asset (domains/hosting/email), Support, Document,
  Notification, Search, Profile, Settings, Security, Legal, Webhook.
- **All views built** (`resources/views/**`) — auth, dashboard, onboarding, services, projects,
  billing, invoices (incl. print + receipt), domains, hosting, email, support (+ KB),
  documents, notifications, search, profile, settings, security (+ 2FA), legal, errors.
- **Branded email templates** (`resources/emails/*` + `layouts/base.php`).

**Verified:** a 65-route smoke test passes (200/302 for real pages, 404 for cross-customer /
non-existent ids = IDOR protection working), and headless-browser QA logged in and clicked
through 14 pages with **zero console errors, zero failed or 4xx/5xx requests**, at desktop and
375 px mobile. Screenshots reviewed: dashboard, services, invoices, project detail, invoice
document, mobile dashboard — all correct and on-brand.

---

## Defects found & fixed this session (all pre-existing from the previous session)

1. `App\Services\AuthService` referenced but missing → **created** (static facade over AuthContext).
2. `App\Middleware\VerifyCsrfToken` had a corrupted class body → **rewritten**.
3. `App\Security\AuditLogger::log()` had a corrupted loop → **rewritten** (supports `log($e,$ctx)` and
   `log($e,$userId,$ctx)`).
4. `RouterDefinitions` was global-namespace so the autoloader could not load it → **moved to
   `App\Core` namespace**.
5. `CustomerRepository::update()` and `PreferenceRepository::update()` overrode `Repository::update()`
   with incompatible signatures (fatal on class load) → **renamed** to `updateProfile()` /
   `updateForUser()` and updated callers.
6. `icon()` was only defined in the layout but page bodies echo before the layout → **loaded
   `partials/icons.php` in `app/bootstrap.php`**.
7. Inline `window.MCIT = {...}` and `onclick="window.print()"` violated a strict CSP
   (`script-src 'self'`) → **replaced** with a JSON config `<script type="application/json">`
   block read by `app.js`, and `data-print` / `data-print-on-load` hooks.
8. Seed data stored `'Active'` (capitalised) as a status → counts/`status` filters returned 0.
   **Seeder fixed to lowercase**; existing rows updated.
9. Sidebar nav was clipped by the fixed footer (flex bug) → `.sidebar__scroll` now `flex:1 1 auto;
min-height:0` and footer `flex:0 0 auto`.
10. Missing `public/assets/images/favicon.svg` → **created**.

---

## Conventions to follow (do not deviate)

- **Escape everything:** `<?= e($value) ?>`. Raw output only via trusted helpers
  (`status_badge()`, `icon()`, `csrf_field()`, `nl2p()`).
- **URLs:** `url('/path')`, assets: `assets('css/app/x.css')`.
- **Money:** `money($amount)` → `₦135,000`. **Dates:** `date_fmt()` / `datetime_fmt()` /
  `time_ago()`.
- **Status badges:** `status_badge($status)` (never colour alone).
- **Forms:** every state-changing form includes `<?= csrf_field() ?>`.
- **Controllers** extend `App\Core\Controller`; view output via `$this->view('folder/page', [...])`
  (app layout) or `$this->guestView('auth/login', [...])` (guest layout).
- **Layout expectations:** app layout receives `$content, $pageTitle, $currentPath, $breadcrumbs,
$activeNav` (+ shared `$authUser`, `$navCounts`). Guest layout receives `$content, $pageTitle`
  and optionally `$authSplit` (true → split brand panel layout).
- **User identity:** `$this->userId()`, `$this->user()`, `$this->profile()`; ownership enforced by
  passing `$this->userId()` into every repository read.
- **JS hooks already in app.js:** `[data-loading]` on forms, `[data-password-toggle]`,
  `[data-password-input]`+`[data-password-meter]`, `[data-password-rules]`, `[data-otp-group]`,
  `[data-file-drop]`, `[data-copy]`, `[data-confirm]`, `[data-modal-open]`, `window.MCITFetch`,
  `window.MCITToast`, `window.MCITModal`.
- **CSS classes available:** `.card`, `.card__header/.card__body/.card__footer`, `.stat-grid/.stat`,
  `.table-wrap/.table(.table--responsive)`, `.form-grid/.form-field/.form-label/.input/.select/
.textarea/.field-error/.checkbox`, `.btn(--primary/secondary/ghost/danger/sm/lg/block)`,
  `.alert(--success/error/warning/info)`, `.tabs/.tab-link`, `.timeline/.timeline__step--done|
--current`, `.progress/.progress__bar`, `.empty-state`, `.badge`, `.attention-item`,
  `.asset-grid/.asset-card`, `.invoice-doc`, `.conversation/.message`, `.notif-row`, `.session-row`,
  `.security-item`, `.search-group/.search-result`, `.plan-grid/.plan-card`, `.checkout-summary`,
  `.onboarding-*`, `.page-header/.breadcrumbs`, `.dl`, `.info-box`, `.bar-chart`, `.list-row`.

---

## Demo data cheat-sheet (for building/verifying screens)

| Type          | Values                                                                                                |
| ------------- | ----------------------------------------------------------------------------------------------------- |
| Login         | `mathew@laradayschool.ng` / `McitPortal#2026`                                                         |
| Services      | Website Development, Hosting Renewal, SSL Certificate, Domain, Business Email                         |
| Projects      | `PRJ-2026-0045` Lara Day School Website (testing, 85%), `PRJ-2026-0052` (planning, 20%)               |
| Invoices      | `INV-2026-00125` Paid ₦285,000 · `INV-2026-00141` Pending ₦135,000 · `INV-2026-00152` Overdue ₦45,000 |
| Domains       | `laradayschool.ng`, `thisismee.net`                                                                   |
| Hosting       | `laradayschool.ng`, Corporate Hosting, 1.8 GB / 15 GB, 3.4 GB / 10 GB, 7 / 80 mail, SSL active        |
| Tickets       | `MC-1045` open (high) · `MC-1042` resolved                                                            |
| Request       | `REQ-1025` quoted ₦820,000                                                                            |
| Notifications | 5 (2 unread by seed)                                                                                  |

---

## How to run / verify

```
# Syntax check everything touched
Get-ChildItem app,resources -Recurse -Include *.php | ForEach-Object { php -l $_.FullName }

# Serve locally (docroot = public)
php -S 127.0.0.1:8080 -t public
# then open http://127.0.0.1:8080/login and sign in with the demo account

# Rebuild the local DB if needed
$env:DB_DRIVER="sqlite"; $env:DB_SQLITE_PATH="storage/test.sqlite"; php database/migrate.php --fresh --seed
```

A smoke script pattern (kept ad-hoc in `tmp/` last session; recreate as needed): boot
`app/bootstrap.php` with `putenv('DB_DRIVER=sqlite')` **before** it, seed `$_SESSION` with the demo
user + `_fp` + `_session_row`, then dispatch `App\Core\Request` objects through `$app->handle()` and
assert 200/302 (and 404 for foreign ids). Headless browser QA (browser-automation skill) is the
quickest end-to-end check: log in via `#email`/`#password` and click through pages.

---

## Next concrete steps

1. **Production serving:** create `public/.htaccess` (rewrite all non-file requests to `index.php`)
   and point the `app.mcitng.com` docroot at `/public`. Ensure `storage/` and `config/.env` are not
   web-served. (`.` root already has a marketing-site `.htaccess`; the app one is separate/for public/.)
2. **MySQL dry-run:** run `php database/migrate.php` against a real MySQL instance (SQLite QA is
   done) and sanity-check collation / decimal handling.
3. **Payment sandbox:** wire Paystack/Flutterwave test keys via env and exercise
   `/checkout` → invoice → `/invoices/{id}/pay` → gateway → `/payments/callback` + `/webhooks/*`.
4. **Emails:** point `MAIL_DRIVER=smtp` at a real mailbox and confirm the templates send; optionally
   trigger `welcome`, `login-alert`, renewal reminders from future admin jobs.
5. **Optional:** API surface under `/api/v1`, guided-tour JS, PDF rendering (current `/pdf` opens a
   print-ready HTML view; no PDF library is bundled by design).
6. **Admin Area** (`admin.mcitng.com`) — separate system, out of scope for this app.
