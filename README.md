# Mart Code I.T Limited — Website

Premium corporate website for Mart Code I.T Limited (RC: 1333471), built with HTML5, CSS3, Vanilla JavaScript, PHP and MySQL-ready architecture (no database currently required — see Architecture notes).

---

## 1. Project Structure

```
mcit-website/
├── index.php                  Homepage
├── about.php, services.php, solutions.php, portfolio.php,
│   pricing.php, blog.php, contact.php, 404.php
├── hosting-plans.php          Web Hosting Plans (compare + choose)
├── hosting-enquiry.php        Hosting enquiry form for the selected plan
├── privacy-policy.php, terms-of-service.php, cookie-policy.php
├── services/                  9 individual service pages
├── solutions/                 6 individual solution pages
├── blog/                      Blog articles
├── includes/
│   ├── config.php             ALL site constants — contact email, WhatsApp number, SMTP
│   ├── functions.php          Shared helpers (escaping, WhatsApp links, etc.)
│   ├── hosting-plans.php      SINGLE SOURCE OF TRUTH for hosting plans/prices
│   ├── csrf.php                CSRF token generation/verification
│   ├── mailer.php             PHPMailer wrapper (notification + confirmation emails)
│   ├── phpmailer/             Vendored PHPMailer source (no Composer required)
│   ├── header.php / footer.php   Shared page chrome
│   └── service-page-template.php, solution-page-template.php,
│       blog-post-template.php    Reusable data-driven page templates
├── api/
│   └── contact.php            Form processing endpoint (validation, CSRF, honeypot, email)
│   └── hosting-enquiry.php    Hosting enquiry endpoint (validates plan slug server-side)
├── assets/
│   ├── css/                   variables, base, typography, header, hero, sections,
│   │                          service-page, contact, footer, responsive
│   ├── js/                    main.js (nav, WhatsApp links, FAQ, filtering), contact-form.js
│   └── images/                favicon.svg, og-default.png
├── storage/                   Contact submission log (auto-created, write-protected via .htaccess)
├── .htaccess, robots.txt, sitemap.xml, composer.json
```

---

## 2. Requirements

- PHP 8.0+
- **Required extension:** none beyond core PHP for pages to render. The contact form uses `mbstring` if available (a fallback polyfill is included, so it won't crash if missing — but enable it if possible).
- Apache with `mod_rewrite`, `mod_headers`, `mod_deflate`, `mod_expires` (for `.htaccess` to take effect — ask your host to confirm these are enabled; the site still works without them, just without the extra caching/headers).
- An SMTP account for outgoing mail (see §4) — required for the contact form to actually deliver email.

---

## 3. Installation

1. Upload the entire contents of this folder to your hosting account's web root (e.g. `public_html/`).
2. Ensure the `storage/` directory is writable by PHP (`chmod 750 storage` is usually sufficient; the app auto-creates this folder on first form submission if it doesn't exist).
3. Confirm `.htaccess` uploaded correctly (some FTP clients hide dotfiles by default — enable "show hidden files").
4. Visit the homepage to confirm the site loads before configuring email.

---

## 4. Configuration

All configuration lives in **`includes/config.php`**. Two ways to set values:

**Option A — Environment variables (recommended for production):**
Set these in your hosting control panel (cPanel → "Setup PHP Environment Variables", or your host's equivalent):

| Variable | Purpose |
|---|---|
| `SMTP_HOST` | e.g. `smtp.gmail.com` or your provider's SMTP host |
| `SMTP_PORT` | usually `587` (TLS) or `465` (SSL) |
| `SMTP_USERNAME` | your SMTP account username |
| `SMTP_PASSWORD` | your SMTP account password or app password |
| `SMTP_ENCRYPTION` | `tls` or `ssl` |
| `CONTACT_EMAIL_PRIMARY` | defaults to `info@mcitng.com` |
| `CONTACT_EMAIL_SECONDARY` | defaults to `martcodeit@gmail.com` |
| `WHATSAPP_NUMBER` | defaults to `2349043212319` |

**Option B — Edit `includes/config.php` directly** if your host doesn't support environment variables. The current hardcoded defaults already match what you provided (`info@mcitng.com`, `martcodeit@gmail.com`, `09043212319`), so **the site will work out of the box** — configuring SMTP (below) is the one thing still required for the contact form to send real email.

---

## 5. SMTP Setup (required for the contact form to send email)

The form is fully built and tested, but without SMTP credentials it will show "We could not send your message" (a deliberate, safe failure — never a crash).

**Quickest option — Gmail with an App Password:**
1. Use one of your existing Gmail addresses (e.g. `martcodeit@gmail.com`) or a dedicated sending account.
2. Enable 2-Step Verification on that Google account, then generate an **App Password** (Google Account → Security → App Passwords).
3. Set: `SMTP_HOST=smtp.gmail.com`, `SMTP_PORT=587`, `SMTP_ENCRYPTION=tls`, `SMTP_USERNAME=<that gmail address>`, `SMTP_PASSWORD=<the 16-character app password>`.

**Alternative:** Use your hosting provider's own SMTP (often `mail.mcitng.com` if cPanel-hosted with email configured) — check your host's documentation for the exact host/port.

**Testing:** Submit the contact form once configured and confirm you receive both the internal notification and the sender receives their confirmation email.

---

## 6. WhatsApp Configuration

Already wired to `09043212319` throughout the site — floating button, header CTA, mobile menu, every service/solution CTA, and the pricing page. To change the number later, edit **one line** in `includes/config.php` (`WHATSAPP_NUMBER`) — nothing else needs to change.

---

## 6a. Hosting Plans

The hosting plan cards, comparison table, plan dropdown and **server-side plan validation** all read from `includes/hosting-plans.php`. There is no other place in the codebase that defines a plan name, price or allowance.

**Publishing real plan details.** The site previously advertised hosting only as "Starter" and "Professional" tiers plus "From $9/mo"; no per-tier price list or disk/bandwidth/email/database allowances exist in the source. Those values must come from MCIT's hosting provider:

1. Open `includes/hosting-plans.php`.
2. For each plan under `$raw`, fill in the real numbers in `'comparison'` (storage, bandwidth, websites, emails, databases, ssl, control_panel, server), set `'price'` and `'period'`, then set `'verified' => true`.
3. Until a value is filled in, the page shows a neutral "Details on enquiry" / "On request" instead of a made-up figure. Never leave a guessed number in.
4. Set `'active' => false` to hide a plan everywhere without deleting it.

Adding a third plan is a matter of adding one more entry — the cards, table columns and plan dropdown all derive from the array.

---

## 7. Deployment Checklist

- [ ] Upload all files, confirm `.htaccess` present
- [ ] Set SMTP environment variables (§5)
- [ ] Enable HTTPS on the domain, then uncomment the HTTPS-redirect block at the top of `.htaccess`
- [ ] Confirm `storage/` is writable
- [ ] Submit a real test enquiry through `/contact.php` and confirm email delivery
- [ ] Update `SITE_URL` in `config.php` if the live domain differs from `https://mcitng.com`
- [ ] Replace placeholder portfolio Challenge/Outcome copy in `portfolio.php` with real project specifics once available
- [ ] Have a qualified professional review `privacy-policy.php` and `terms-of-service.php` (marked with `[Placeholder]` sections)

---

## 8. Testing Checklist (already performed once — repeat after any host-specific changes)

- [ ] All pages load without PHP errors (`php -l` every file, then load each page)
- [ ] Contact form: valid submission, invalid submission (check field errors), and a duplicate rapid submission (rate limit)
- [ ] Mobile menu opens/closes correctly, keyboard `Esc` closes it
- [ ] WhatsApp buttons open the correct pre-filled message per context
- [ ] Test at 320px, 375px, 768px, 1024px, 1440px widths
- [ ] 404 page displays for a non-existent URL
- [ ] No broken internal links (already crawled and verified — re-check after any content edits)

---

## 9. SEO Launch Checklist

- [ ] Submit `sitemap.xml` to Google Search Console
- [ ] Verify domain ownership in Search Console
- [ ] Confirm `robots.txt` is reachable at `/robots.txt`
- [ ] Set up Google Business Profile for local SEO (not part of this codebase)
- [ ] Add real analytics (Google Analytics/Search Console) once you decide on a provider — no tracking scripts are installed by default, per the original brief
- [ ] Re-check meta descriptions/titles once real portfolio outcomes are added

---

## 10. Notes on Architecture Decisions

- **No database** is used. The site is a static-content marketing site with a form-to-email flow — a database would add unnecessary complexity for the current scope. If you later add a blog CMS or admin-managed portfolio, this is the natural point to introduce MySQL.
- **PHPMailer is vendored directly** (`includes/phpmailer/`) rather than requiring Composer, so the site runs on any standard PHP host without a build step. `composer.json` is included if you prefer to manage it via Composer instead — swap the three `require_once` lines in `includes/mailer.php` for `require __DIR__ . '/../vendor/autoload.php';` if you do.


---

## MCIT SaaS ecosystem refresh

The homepage has been redesigned to position Mart Code International Technologies Limited as a SaaS and software product company. It now introduces the product portfolio prominently:

- **ChurchFlow** — live multi-tenant church management system: https://www.churchflow.com.ng
- **StockPulse** — supermarket SaaS inventory and POS platform (coming soon)
- **Growza** — social media marketing and digital growth platform (coming soon)
- **Marttoon** — AI animation and storytelling studio (coming soon)

### Design and implementation
- New premium SaaS landing-page layout, responsive product cards and custom CSS product illustrations.
- Dark navy/blue technology visual language, gradient accents, soft-glass surfaces and subtle reveal-on-scroll motion.
- Motion respects `prefers-reduced-motion`; core content remains available without JavaScript.
- Existing PHP page structure, service pages, contact handling, SMTP configuration and PHPMailer implementation are retained.
- New files: `assets/css/saas-refresh.css` and `assets/js/saas-refresh.js`.
- The shared header loads the new stylesheet and reveal script is included by the homepage below.

### Deployment
Upload the contents of this folder to the website document root, preserving the folder structure. Test the homepage, internal navigation, contact form, mobile menu and all existing service/blog/legal pages on staging before replacing the production site. Configure SMTP environment variables as described above; do not put SMTP credentials in source control.
