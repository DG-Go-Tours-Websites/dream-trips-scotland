# SEO and performance checklist

## Built in

| Item | Where |
|---|---|
| Server-rendered pages, one H1 each | All views |
| Title and meta description per page, editable | Admin: Pages, Packages, Articles |
| Canonical address, Open Graph and Twitter tags | `components/layouts/app` |
| Structured data: TravelAgency, BreadcrumbList, FAQPage, TouristTrip with Offer | Layout, FAQ section, package pages |
| `sitemap.xml` (published, indexable addresses) and `robots.txt` (blocks `/admin`, `/thank-you`) | `SitemapController` |
| "Hide from search engines" per page, package and article | Admin |
| Preview servers hidden with `SITE_NOINDEX=true` | `.env` |
| Old addresses redirect (301) | `config/redirects.php` |
| Responsive WebP with dimensions, lazy loading, preloaded opening image | `MediaLibrary`, `components/media` |
| Self-hosted fonts with `swap`; reCAPTCHA and Tag Manager loaded only when needed | |
| Compression and long caching rules | `public/.htaccess` |

Review stars are deliberately **not** in structured data: Google does not allow businesses to mark up their own.

## Lighthouse (mobile), 1 December 2026

Run with Lighthouse 12.8.2 on the development PC, through a small proxy that adds the compression and caching the web server provides. Figures from the live server will differ.

| Page | Performance | Accessibility | Best practices | SEO |
|---|---|---|---|---|
| Home | 91–92 | 96 | 100 | 100 |
| Self Drive | 94 | 96 | 100 | 100 |
| Package (Scotland Explorer) | 94 | 97 | 100 | 100 |
| Coach Tours | 96 | 96 | 100 | 100 |
| Package list | 95 | 96 | 100 | 100 |
| Contact | 95 | 97 | 100 | 100 |
| About | 95 | 96 | 100 | 100 |

### On the Hostinger preview (same day, after publishing)

| Page | Performance | Accessibility | Best practices | SEO |
|---|---|---|---|---|
| Home | 95 | 96 | 100 | 69 |
| Self Drive | 100 | 96 | 100 | 69 |
| Package (Scotland Explorer) | 98 | 97 | 100 | 69 |
| Contact | 97 | 97 | 100 | 69 |

The SEO score is low only because the preview is deliberately blocked from indexing.

## Open choices (design versus score)

- **Button colour contrast.** White on the red buttons (`#E64A42`) is 3.9:1; the accessibility standard asks 4.5:1. `#D23C34` passes. Change the `cta` token in `resources/css/app.css`. Kept as the old site until approved.
- **Home page speed.** Merging the six fonts into fewer families would load faster but change the look slightly.

## Before launch

- [ ] Real domain in `APP_URL`, `SITE_NOINDEX=false`, then publish.
- [ ] Clear [CONTENT_TO_CONFIRM.md](CONTENT_TO_CONFIRM.md).
- [ ] Supply the missing images.
- [ ] Add the domain to Google Search Console and submit `sitemap.xml`.
- [ ] Re-run Lighthouse on the live address.
- [ ] Check structured data with Google's Rich Results Test.
- [ ] Check every Google Ads landing page address opens and tracks a test conversion.

## When adding a page

One H1, its own title and description, descriptions on images, internal links, and check it appears in the sitemap.
