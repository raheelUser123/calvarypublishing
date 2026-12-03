# Calvary Publishers — Website & Lead App

*Faith. Hope. Inspiration. — one story at a time.*

A full-service book publishing website built in plain **PHP 8**. It has SEO-friendly URLs, **Supabase** lead storage, **SMTP** email through PHPMailer, and a built-in **admin panel**.

## Features

- **23 pages.** There's a home page, a services overview, 10 service landing pages (each with unique SEO), Packages, Portfolio (with genre filters), About, Contact, FAQ, Get Started, Thank You, Privacy, Terms, Refund and a 404 page.
- **SEO.** Each page has its own title, description, keywords, canonical URL, Open Graph and Twitter tags. Structured data (JSON-LD) covers Organization, WebSite, WebPage, Service, FAQPage and BreadcrumbList. The site also has a dynamic `/sitemap.xml`, a `robots.txt`, 301 redirects for alias URLs and one canonical URL per page (no trailing slashes).
- **Lead capture.** Forms appear in the hero, on service pages, in a popup modal, on the contact page and in the footer newsletter. Every form posts to one `/submit` endpoint, using AJAX with a normal-POST fallback.
- **Security.** Forms use a CSRF token, a honeypot field, a minimum time-to-submit check and a per-session rate limit. All input is validated on the server.
- **Lead details.** Each lead records UTM parameters and gclid, the landing page and the referrer. A `generate_lead` event fires to GTM/GA4 on the thank-you page.
- **Supabase storage.** Leads are saved through the REST API using the service-role key on the server only, with RLS turned on. If Supabase isn't configured or fails, leads are saved locally as JSON instead, so nothing is lost.
- **SMTP email.** New leads send a notification to your team and a branded auto-reply to the author.
- **Admin panel** (`/admin`). It has a password login, lead search and filters, a lead detail page with status and notes, a newsletter subscriber list and CSV export.
- **Responsive design.** The site works on desktop, tablet and mobile. It includes a mega menu, an off-canvas mobile menu, a testimonial slider, animated counters, reveal-on-scroll effects and floating call/WhatsApp buttons.

## Brand

| Token | Value |
|---|---|
| Navy | `#071c36` |
| Red | `#e30b1f` |
| Headings | DM Serif Display |
| Body | Montserrat |
| Accent (quotes) | Lora italic |

The logo files are in `assets/img/` (`logo.png`, `logo-white.png`, `logo-full-white.png`, plus favicons).

## Project structure

```
index.php              Front controller / router (all URLs)
router.php             Router for PHP's built-in dev server
.htaccess              Apache rewrites, security headers, caching
config/config.php      .env loader + config()
includes/              bootstrap, helpers, SEO, header/footer, icons, admin, components/
lib/                   Supabase client, Mailer (PHPMailer), LeadService
pages/                 One file per page (+ service.php template for all services)
data/                  Editable content: services, packages, books, testimonials, faqs, stats
assets/                css, js, img (logos, favicons, OG image, book covers)
supabase/migrations/   Database schema (leads, newsletter_subscribers)
storage/               Local lead fallback + logs (not web-accessible)
tools/                 generate-covers.php (rebuilds placeholder SVG covers)
```

## Setup

1. Upload the files to your web root (Apache with `mod_rewrite`, PHP 8.1+ with the `curl` extension).
   The `vendor/` folder (PHPMailer) is committed, so `composer install` is optional.
2. Copy `.env.example` to `.env` and fill in the values:
   - **Contact details:** phone, email, address, hours, WhatsApp and social links.
   - **SMTP:** host, port, `ssl`/`tls`, username, password and the address that receives lead notifications.
   - **Supabase:** `SUPABASE_URL` and `SUPABASE_SERVICE_ROLE_KEY`.
   - **Admin:** generate a password hash with:
     ```bash
     php -r "echo password_hash('your-strong-password', PASSWORD_DEFAULT), PHP_EOL;"
     ```
3. **Supabase:** open your project's SQL Editor and run `supabase/migrations/001_init.sql`.
4. **Production:** in `.htaccess`, uncomment the HTTPS and non-www redirects. Then update the domain in `robots.txt` and `SITE_URL`.
5. Make sure the web server user can write to `storage/`.

### Run locally

```bash
php -S localhost:8000 router.php
```

## Before launch: replace the placeholder content

- `data/testimonials.php` holds **placeholder** reviews. Replace them with real client reviews used with permission. Publishing invented reviews is misleading and breaks FTC rules.
- `data/books.php` holds **sample** titles with generated covers. Replace them with real client books, and set `'image' => '/assets/img/books/your-cover.jpg'` for each.
- `data/packages.php` and `data/stats.php`: set your real prices, inclusions and numbers.
- `.env`: set your real phone, email and address.
- `pages/privacy-policy.php`, `terms.php` and `refund-policy.php` are templates. Have a lawyer review them.

## Editing content

Each service page is one entry in `data/services.php`, keyed by its URL slug. An entry holds the meta title, description, keywords, H1, hero text, bullets, intro, features and FAQs. To add a service, add an entry: the page, menu, sitemap, form options and schema update automatically.
