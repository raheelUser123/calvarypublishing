# Calvary Publishers — Website & Lead App

*Faith. Hope. Inspiration. — one story at a time.*

A full-service book publishing website built in plain **PHP 8**. It has SEO-friendly URLs, a **quote-request system** (no shopping cart or online payments), **SMTP** email through PHPMailer, and a built-in **admin panel**. It needs no outside database service: quote requests are stored in a local SQLite file on your own hosting.

## Features

- **23 pages.** There's a home page, a services overview, 10 service landing pages (each with unique SEO), Packages, Portfolio (with genre filters), About, Contact, FAQ, Get Started, Thank You, Privacy, Terms, Refund and a 404 page.
- **SEO.** Each page has its own title, description, keywords, canonical URL, Open Graph and Twitter tags. Structured data (JSON-LD) covers Organization, WebSite, WebPage, Service, FAQPage and BreadcrumbList. The site also has a dynamic `/sitemap.xml`, a `robots.txt`, 301 redirects for alias URLs and one canonical URL per page (no trailing slashes).
- **Blog.** There's a `/blog` listing with a featured post, category filters and pagination, plus category pages at `/blog/category/{slug}`, article pages at `/blog/{slug}` and an RSS feed at `/blog/feed.xml`. Each article gets a table of contents, an FAQ section, a reading-progress bar, share links, an author box, a sticky quote-form sidebar and related posts. Articles include BlogPosting and FAQPage schema, `article:*` Open Graph tags and sitemap entries with images. The site launches with 8 SEO articles.
- **Quote requests instead of a cart.** Nothing is sold online. Every package and service button opens a quote form, and the chosen package is saved with the request. There is a dedicated `/get-a-quote` page (which also accepts `?package=Elite` or `?service=book-editing-services`). Old cart-style URLs such as `/cart`, `/checkout` and `/get-started` redirect to it.
- **Forms everywhere.** Quote forms appear in the hero, on every service page, in a pop-up, on the contact and quote pages, and as a footer newsletter signup. Every form posts to one `/submit` endpoint, using AJAX with a normal-POST fallback.
- **Security.** Forms use a CSRF token, a honeypot field, a minimum time-to-submit check and a per-session rate limit. All input is validated on the server.
- **Lead details.** Each lead records UTM parameters and gclid, the landing page and the referrer. A `generate_lead` event fires to GTM/GA4 on the thank-you page.
- **Local storage (no Supabase or external database).** Quote requests and newsletter signups are saved in `storage/database/calvary.sqlite`, which is created automatically and blocked from web access. If SQLite is ever unavailable, requests are saved as JSON files in `storage/leads/` instead, so nothing is lost.
- **SMTP email.** Each quote request emails your team with all the details (including the package chosen) and sends the author a branded confirmation.
- **Admin panel** (`/admin`). It has a password login, status summary cards, search and filters, a detail page for each quote request (with status, internal notes and quick reply/call buttons), a newsletter subscriber list and CSV export.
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
lib/                   Database (SQLite), Mailer (PHPMailer), LeadService
pages/                 One file per page (+ service.php template for all services)
data/                  Editable content: services, packages, books, testimonials, faqs, stats
assets/                css, js, img (logos, favicons, OG image, book covers)
storage/               SQLite database, JSON fallback, logs (not web-accessible)
tools/                 generate-covers.php (rebuilds placeholder SVG covers)
```

## Setup

1. Upload the files to your web root (Apache with `mod_rewrite`, PHP 8.1+ with the `pdo_sqlite` extension, which is on by default with most hosts, including Hostinger).
   The `vendor/` folder (PHPMailer) is committed, so `composer install` is optional.
2. Copy `.env.example` to `.env` and fill in the values:
   - **Contact details:** phone, email, address, hours, WhatsApp and social links.
   - **SMTP:** host, port, `ssl`/`tls`, username, password and the address that receives lead notifications.
   - **Admin:** generate a password hash with:
     ```bash
     php -r "echo password_hash('your-strong-password', PASSWORD_DEFAULT), PHP_EOL;"
     ```
3. **Production:** in `.htaccess`, uncomment the HTTPS and non-www redirects. Then update the domain in `robots.txt` and `SITE_URL`.
4. Make sure the web server user can write to `storage/` (the database file is created there on the first quote request).
5. Back up `storage/database/calvary.sqlite` regularly, or use **Export CSV** in the admin panel.

### Run locally

```bash
php -S localhost:8000 router.php
```

## Running locally in XAMPP / WAMP (sub-folder)

Put the project in `htdocs/calvarypublishing` and open `http://localhost/calvarypublishing/`. The site detects the sub-folder by itself and prefixes every link, image, form and redirect, so nothing needs editing. Apache needs `mod_rewrite` on and `AllowOverride All` for `htdocs` (both are the XAMPP defaults). At a domain root, on live hosting, no prefix is added.

## Before launch: replace the placeholder content

- `data/testimonials.php` holds **placeholder** reviews. Replace them with real client reviews used with permission. Publishing invented reviews is misleading and breaks FTC rules.
- `data/books.php` holds **sample** books with generated covers. See "Replacing the sample books" below, and run `php tools/check-books.php` to list what is left.
- `data/packages.php` and `data/stats.php`: set your real prices, inclusions and numbers.
- `data/trust.php` holds **placeholder** trust numbers ("100+ authors"), review sites and the author video list. Set real figures, and add each video's YouTube/Vimeo embed URL or MP4 path in `'video'`. Show a review-site name only where you actually have reviews.
- `.env`: set your real phone, email and address.
- `pages/privacy-policy.php`, `terms.php` and `refund-policy.php` are templates. Have a lawyer review them.

## Layout and components

- Styles: `assets/css/style.css` is the base and `assets/css/theme.css` holds the current design (floating pill header, mega menu, marquees, carded footer). Edit colours in the `:root` tokens at the top of `theme.css`.
- Home section order lives in `pages/home.php`. Each section is a component in `includes/components/`: `trust-row`, `platforms` (retailer band), `why`, `author-videos`, `bookstore`, `services-split`, `client-books`, `reviews`, `resources` (latest blog posts) and `faq`. Reorder or remove them with one line each.
- The services mega menu and footer columns come from `service_groups()` in `includes/helpers.php`.
- `/bookstore` lists `data/books.php`. "Request a Copy" opens the quote form; there is no cart or payment.
- `/contact-us` uses the detailed `contact-form` component. Instead of a file upload, authors paste a manuscript link (Google Drive or Dropbox). The extra fields are added to the lead's message under "Project details".

- Font: Poppins (Google Fonts), loaded in `includes/header.php`. Big headings use the Light (300) weight; change that in the "Typography" block near the end of `theme.css`.
- Book pages: every book in `data/books.php` gets its own page at `/bookstore/{slug}`, using its `'blurb'` text.
- `/sms-terms` is a template, like the other legal pages. Have it reviewed and matched to your SMS provider before you send texts.

## Replacing the sample books

Every book appears in the Portfolio, the Bookstore, its own page (`/bookstore/{slug}`) and the scrolling book rows. Change it once and it updates everywhere.

1. **Cover:** save the real cover in `assets/img/books/` named after the book's slug, e.g. `morning-mercies.jpg` (`.png` and `.webp` also work). It replaces the sample cover automatically. Use a portrait image, ideally 800×1200 px.
2. **Details:** edit the book's line in `data/books.php`: `title`, `author`, `genre`, `blurb` (description). If you change the `slug`, rename the image to match.
3. **Buy link (optional):** add `'buy_url' => 'https://www.amazon.com/...'` and the button becomes "Buy Now" instead of "Request a Copy".
4. **Add or remove books:** copy a line to add one, delete a line to remove one.
5. **Check:** `php tools/check-books.php` lists every book still using a sample cover or missing details. When it prints "All books are ready." you are done.

Only use covers and details of books you published or have permission to show.

## Editing content

Each service page is one entry in `data/services.php`, keyed by its URL slug. An entry holds the meta title, description, keywords, H1, hero text, bullets, intro, features and FAQs. To add a service, add an entry: the page, menu, sitemap, form options and schema update automatically.

## Writing a blog post

1. Create `data/blog/{url-slug}.php`. The file name becomes the URL (`/blog/{url-slug}`). Copy an existing article to start.
2. Fill in `title`, `meta_title`, `description`, `keywords`, `category` (one of `christian-publishing`, `self-publishing`, `writing`, `design`, `marketing`), `service` (an optional service slug, used for the call to action and the sidebar form), `date` (`YYYY-MM-DD`), `excerpt`, `content` (HTML; use `<h2>`/`<h3>` for headings, and the table of contents is built from the `<h2>` tags) and `faqs`.
3. Optional fields: `updated` (a last-modified date), `image` (a custom header image path) and `draft => true` (hides the post).
4. Posts with a future `date` stay hidden until that day, so you can schedule them.
5. Generate the branded 1200×630 header image with `python3 tools/generate-blog-images.py` (this needs Pillow; add `--force` to regenerate existing images). You can also drop your own JPG into `assets/img/blog/{url-slug}.jpg`.

The listing, category pages, RSS feed, sitemap and related posts update automatically.
