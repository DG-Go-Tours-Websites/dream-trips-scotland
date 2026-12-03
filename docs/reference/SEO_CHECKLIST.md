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

### On the Hostinger preview, 3 December 2026 (mobile)

Lighthouse 12.8.2, mobile settings, run from the development PC against the live preview after the package page, menu and pop-up changes. Each page was run more than once because the first run after a deploy is slower (the server is still warming up).

| Page | Run | Performance | Accessibility | Best practices | SEO |
|---|---|---|---|---|---|
| Home | 1 (first after deploy) | 94 | 96 | 100 | 69 |
| Home | 2 | 98 | 96 | 100 | 69 |
| Home | 3 | 99 | 96 | 100 | 69 |
| Package (Castles, Cliffs & Celtic Dreams) | 1 | 99 | 97 | 100 | 69 |
| Package (Castles, Cliffs & Celtic Dreams) | 2 | 99 | 97 | 100 | 69 |

Timings on the settled runs: home LCP 1.9 s, TBT 80–120 ms; package LCP 1.9–2.0 s, TBT 30–80 ms; CLS 0 on every run. The first home run (LCP 2.4 s, TBT 210 ms) had a slow first response from the server (TTFB 0.6 s).

- **SEO 69** has one cause only: `is-crawlable` ("Page is blocked from indexing"), because the preview sends `noindex` on purpose (`SITE_NOINDEX=true`). Every other SEO audit passes. It becomes 100 when the real domain is published with `SITE_NOINDEX=false` (see Before launch).
- **Accessibility 96–97**: the only failing audit is colour contrast: white text on the red buttons (`#E64A42`, see Open choices) and on the orange "$… off" badge (`bg-rating`) on package pages.
- **Possible speed gains if needed later**: home page images sent larger than shown (about 200 KB, mostly 800px photos in narrow cards); about 1,900 elements on the home page (the package rows are about 800 of them).
## On-page SEO pass, 3 December 2026

Every page in the sitemap (52) was checked for title and description length, duplicates, one H1, canonical and social tags, image descriptions, structured data and broken internal links. Changes:

- **Titles fit search results.** A title over 60 characters drops its " | Dream Trips Scotland" ending (in the page layout), so the keywords stay visible. This fixed 17 package and article titles. Home ("Scotland Tours | Self-Drive, Chauffeur Driven & Coach Tours") and Self Drive (without "Book Now!") were shortened to fit; FAQs now says what it covers ("Scotland Tour FAQs: Booking, Payment & Travel"); the two longest article titles have shorter search titles.
- **Article addresses describe the article.** The three articles kept the old site's Ireland addresses although they are about Scotland. They now live at `/top-10-must-see-destinations-in-scotland`, `/guide-to-scottish-cuisine` and `/best-castles-in-scotland`; the old addresses redirect permanently (301) in `config/redirects.php`.
- **Structured data.** Articles now describe themselves as `BlogPosting` (headline, image, dates, publisher); the home page adds a `WebSite` entity linked to the company. Packages already had `TouristTrip` with an `Offer`, FAQs `FAQPage`, every page `BreadcrumbList`.
- **Already in order:** descriptions 70–160 characters and all different, one H1 per page, canonical, Open Graph and Twitter tags, every image has a description (or is marked decorative), no broken internal links, sitemap with dates, `robots.txt` hiding `/admin` and `/thank-you`.
- **Left as is:** the Get Quote page is short (about 165 words); it is a form page, so that is expected.
## Open choices (design versus score)

- **Button colour contrast.** White on the red buttons (`#E64A42`) is 3.9:1 (also the orange "$… off" badge on package pages); the accessibility standard asks 4.5:1. `#D23C34` passes. Change the `cta` token in `resources/css/app.css`. Kept as the old site until approved.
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
