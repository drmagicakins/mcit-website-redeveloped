# MCIT Client Area — Project Documentation

> **Application:** MCIT Client Area (customer portal)
> **URL:** https://app.mcitng.com
> **Company:** Mart Code International Technologies Limited (trading brand **MCIT** — _not_ "MCITNG")
> **RC:** 1333471
> **Stack:** Core PHP 8.x + MySQL (SQLite supported for local tests) — **no PHP framework**
> **Status:** Foundation complete; HTTP layer (controllers + views) under active build.

---

## 1. Purpose

The Client Area is the authenticated customer portal conceptually connected to the
marketing site `https://mcitng.com` and (in future) the admin app `https://admin.mcitng.com`.
It lets a customer manage their entire relationship with MCIT from one dashboard:

- Create account → verify email → (optional 2FA) → sign in
- See what they own (services, hosting, domains, email)
- See what needs attention (unpaid invoices, renewals, tickets)
- Pay invoices, download receipts/documents
- Track projects, message the MCIT team, upload/collect files
- Raise and follow support tickets
- Manage profile, security, sessions, notification preferences

The **Admin Area is explicitly out of scope** for this system. Admin abilities are denied by
`App\Security\Gate` and admin routes do not exist here.

---

## 2. Architectural Principles

1. **Front controller.** All requests enter `public/index.php` (Apache docroot must be `/public`).
   Clean URLs only — no `.php` filenames are ever exposed.
2. **MVC-like layering.**
   `Controller → Service/Repository → PDO`. Views never query the database and never hold
   business logic; controllers pass ready-to-render data.
3. **Ownership at the data layer.** Every repository method that returns customer data takes the
   `user_id` and filters by it in SQL — IDOR protection does not rely on controller checks alone.
4. **No framework, but no spaghetti.** PSR-4-style autoloader (`App\` → `/app`), a tiny DI
   container (`App\Core\App`), a router (`App\Core\Router`), and a middleware pipeline.
5. **API-ready.** Controllers return `Response` objects; JSON is first-class (`Response::json`).
   A versioned `/api/v1` surface can wrap the same services later.
6. **Provider abstractions.** Payment, hosting and domain providers sit behind interfaces and
   factories. The app never pretends live data exists when only manual data does
   (`hosting_accounts.data_source = 'manual'`).

---

## 3. Directory Layout

```
/app
  bootstrap.php            Single bootstrap used by HTTP, CLI and tests (no HTTP side effects)
  /Core                    App (DI), Application (kernel), Router, RouterDefinitions, Request,
                           Response, Database (PDO), Repository (query helpers), Controller,
                           Env (dotenv loader), ErrorLog, HttpException, Autoloader
  /Controllers             One class per feature area (HTTP orchestration only)   [see §6]
  /Services                Business logic: AuthService, SessionService, View, Mailer,
                           FileUploadService, NotificationService, TwoFactorService, Settings
  /Repositories            Data access, all user-scoped (see §7)
  /Security                Authenticator, AuthContext, Csrf, Gate, RateLimiter, Totp, AuditLogger
  /Middleware              Auth, Guest, Verified, GuestOrAuth, VerifyCsrfToken, pipeline
  /Providers               /Payment (Paystack, Flutterwave, factory), /Hosting, /Domain
  /Support                 Navigation, NavBadges, Status (central status registry), DeviceInfo, Money
  /Validation              Validator (central, server-side)
  /Helpers                 functions.php — global helpers (e(), url(), money(), csrf_field()…)
/config                    app.php (constants), /.env (secrets, git-ignored), /.env.example
/database                  migrate.php, schema.php, seed.php, /migrations/*.sql.php
/resources
  /views
    /layouts               app.php (authenticated shell), guest.php (auth/legal)
    /partials              icons.php (inline SVG icon set)
    /errors                403, 404, 405, 419, 429, 500, 503, generic
    /auth /dashboard /services /projects /billing /invoices /domains /hosting
    /email /support /documents /notifications /search /profile /settings /security
    /legal /onboarding
  /emails                  Branded transactional emails
/public                    Document root. index.php front controller, .htaccess, /assets
/storage                   logs/, private/uploads/ (never web-served), cache/
```

---

## 4. Request Lifecycle

```
public/index.php
  ├─ security headers
  ├─ App\Services\SessionService::start()      (secure cookie flags, timeouts)
  └─ new App\Core\Application()->run()
       ├─ Request::capture()
       ├─ Router::match(method, path)          → 404 / 405 if no route
       ├─ MiddlewarePipeline (guest|auth|verified|csrf)
       │     ├─ AuthMiddleware: reload user, fingerprint check, session-row check
       │     └─ VerifiedMiddleware: require email_verified_at
       ├─ Controller::{$action}($request, $params)   → Response
       └─ Response::send()
Any Throwable → ErrorLog::report() + safe error page with reference (ERR-YYYYMMDD-XXXX)
```

Middleware order in the route table matters: `auth` before `verified`; `csrf` only on state-
changing routes (the middleware itself is a no-op on GET/HEAD).

---

## 5. Routing

Routes live in **`app/Core/RouterDefinitions.php`** (single source of truth) and use `{name}`
placeholders, e.g. `/projects/{id}`. Controllers never parse `$_GET`/`$_POST` directly — they use
`App\Core\Request`.

Representative routes: `/login`, `/register`, `/dashboard`, `/services`, `/service-requests/{id}`,
`/projects/{id}`, `/billing`, `/invoices/{id}`, `/checkout/{planId}`, `/domains/{id}`,
`/hosting/{id}`, `/support/tickets/{id}`, `/documents`, `/notifications`, `/search`,
`/profile`, `/settings/security/*`, `/webhooks/paystack|flutterwave`.

---

## 6. Controllers

| Controller             | Responsibility                                                            |
| ---------------------- | ------------------------------------------------------------------------- |
| AuthController         | login/register/logout, email verification, password reset, 2FA challenge  |
| DashboardController    | authenticated home; greeting, stats, attention items, recent activity     |
| OnboardingController   | first-run checklist + optional tour state                                 |
| ServiceController      | owned services, catalogue, request-a-service form, request detail/approve |
| ProjectController      | project list/detail, stages, updates, messages, file upload/download      |
| BillingController      | billing overview, checkout/order placement, subscriptions, renewals       |
| InvoiceController      | invoice list/detail, PDF, receipt                                         |
| PaymentController      | payment history/detail, start payment, gateway callback                   |
| AssetController        | domains, hosting, email services (list + detail)                          |
| SupportController      | tickets list/create/detail, replies, attachments, KB                      |
| DocumentController     | documents list + authorised download                                      |
| NotificationController | notification centre, mark read / mark all                                 |
| SearchController       | grouped, ownership-checked global search (HTML + JSON)                    |
| ProfileController      | profile + company info, photo upload, password change                     |
| SettingsController     | account settings, notification preferences, deactivation                  |
| SecurityController     | security overview, active sessions, login history, 2FA setup              |
| LegalController        | Terms, Privacy, Refund, Service Agreement placeholders                    |
| WebhookController      | signature-verified, idempotent payment webhooks (no session)              |

Controllers extend `App\Core\Controller` which provides `view()`, `guestView()`, `json()`,
`redirect()`, `back()`, `withErrors()`, `user()`, `profile()`, and `abort()`.

---

## 7. Data Layer (Repositories)

Every read is **user-scoped**. Key repositories: `UserRepository`, `CustomerRepository`,
`ServiceRepository`, `CatalogRepository` (authoritative prices), `ServiceRequestRepository`,
`ProjectRepository`, `InvoiceRepository`, `PaymentRepository`, `AssetRepository` (domains,
hosting, email, subscriptions), `TicketRepository`, `DocumentRepository`, `NotificationRepository`,
`PreferenceRepository`, `ActivityRepository`, `SessionRepository`, `TokenRepository`
(email-verify + password reset; only SHA-256 hashes stored), `TwoFactorRepository`,
`AuditLogRepository`.

`Repository` exposes `fetch`, `fetchAll`, `fetchValue`, `execute`, `insert`, `update`,
`transaction`, and `qi()` (identifier quoting whitelisted to `[a-zA-Z0-9_]`). **Prepared
statements only; no user input is ever concatenated into SQL.**

---

## 8. Database Schema (55 tables)

Identity & security: `users`, `customer_profiles`, `companies`, `roles`, `permissions`,
`role_permissions`, `user_roles`, `two_factor_auth`, `user_sessions`, `login_attempts`,
`login_history`, `password_resets`, `email_verifications`, `rate_limits`, `audit_logs`,
`security_logs`, `settings`.

Catalogue & orders: `service_categories`, `service_plans`, `customer_services`,
`service_requests`, `service_request_items`, `service_request_files`, `orders`, `order_items`.

Delivery: `projects`, `project_stages`, `project_tasks`, `project_updates`, `project_messages`,
`project_files`, `domains`, `domain_contacts`, `domain_services`, `hosting_plans`,
`hosting_accounts`, `hosting_usage`, `email_services`, `email_accounts`.

Billing & support: `invoices`, `invoice_items`, `payments`, `payment_transactions`,
`payment_webhooks`, `subscriptions`, `support_tickets`, `ticket_messages`, `ticket_attachments`,
`documents`, `notifications`, `notification_preferences`, `activity_feed`, `knowledge_articles`.

Migrations are numbered PHP files returning a closure of SQL strings
(`database/migrations/NNN_*.sql.php`); `database/migrate.php` applies them and records them in a
`migrations` ledger. `schema.php` produces SQL that runs on both MySQL and SQLite.

**Run locally (SQLite):**

```
DB_DRIVER=sqlite DB_SQLITE_PATH=storage/test.sqlite php database/migrate.php --fresh --seed
```

**Production (MySQL):** set DB\_\* env vars, then `php database/migrate.php`.

---

## 9. Status System

`App\Support\Status` is the single registry for every status label + colour tone + icon used by
`status_badge()`. Badges always pair a colour with an icon **and** a text label (never colour
alone, for accessibility). Add new statuses in `Status::LABELS` / `TONES_MAP`.

---

## 10. Security Model

- **Passwords:** `password_hash()` / `password_verify()` (`PASSWORD_DEFAULT`), rehash on login.
- **Sessions:** HttpOnly + Secure (in prod) + SameSite cookies; idle + absolute timeouts; ID
  regeneration on login; UA fingerprint binding; a `user_sessions` row per device for review/revoke.
- **CSRF:** one session token, timing-safe `hash_equals`; enforced by `VerifyCsrfToken` on every
  state-changing route (or the `X-CSRF-Token` header for fetch).
- **XSS:** output escaped by `e()` everywhere; CSP in `public/index.php`; no inline handlers.
- **SQLi:** PDO prepared statements only; identifiers whitelisted.
- **IDOR / privilege escalation:** ownership enforced in SQL; `Gate` denies all `admin.*` abilities.
- **Rate limiting:** `RateLimiter` (DB-backed) on login, registration, reset, verification resend,
  ticket creation.
- **Files:** `FileUploadService` validates extension + detected MIME (finfo), size, strips scripts,
  re-encodes images, stores under `storage/private/uploads` with random names; downloads go through
  an authorised endpoint only.
- **Payments:** gateway webhooks are signature-verified and idempotent; the browser return URL is
  **never** trusted — status is always confirmed server-to-server via `verify()`.
- **Errors:** internal detail → `/storage/logs`; customers see a safe message + reference.

---

## 11. Payments & Integrations

`PaymentGatewayInterface` (initialize / verify / parseWebhook) with `PaystackGateway` and
`FlutterwaveGateway`, selected by `PaymentGatewayFactory` from env credentials. Hosting and domain
providers use `HostingProviderInterface` / `DomainProviderInterface`; only manual providers are
wired today. Credentials stay on the server (`config/.env` or hosting panel), never in code.

---

## 12. Front-end

- **Design tokens:** `public/assets/css/app/tokens.css` (MCIT palette: navy `#062B63`, deep navy
  `#031A3D`, blue `#086BFF`, bright blue `#1688FF`, gold `#F5B942`, etc.).
- **Stylesheets:** `base.css`, `shell.css` (sidebar/topbar/mobile drawer/bottom nav),
  `components.css` (buttons, cards, tables, forms, badges, timeline, toasts, modals, charts…),
  `pages.css` (dashboard, invoice doc, conversation, onboarding…), `auth.css` (split login panel).
- **JavaScript:** `public/assets/js/app.js` — progressive enhancement only (drawer, dropdowns,
  password meter, OTP inputs, file drop, toasts, modal, CSRF-aware fetch helper). Everything works
  without JS.
- **Accessibility:** semantic HTML, labels, focus states, skip link, `aria-live` toasts, responsive
  tables (`.table--responsive` → card layout on mobile), reduced-motion aware.

---

## 13. Local Development

```
# Serve the app (docroot = public)
php -S 127.0.0.1:8080 -t public

# or using the dev router from project root
php -S 127.0.0.1:8080 router.php
```

Demo credentials after seeding: `mathew@laradayschool.ng` / `McitPortal#2026`.

`.env` keys of note: `APP_ENV`, `APP_URL`, `DB_*`, `SESSION_*`, `MAIL_*`, `SMTP_*`,
`PAYSTACK_SECRET_KEY`, `FLUTTERWAVE_*`, `APP_SECRET`.

---

## 14. Roadmap / Not Yet Built

- Admin Area (`admin.mcitng.com`) — separate system, out of scope here.
- Real hosting/domain provider drivers (interfaces ready).
- Optional API surface `/api/v1`.
- Legal copy — pages are structured placeholders until MCIT supplies official documents.
- SSO across `mcitng.com` / `app` / `admin` — must use a designed token architecture if added.
