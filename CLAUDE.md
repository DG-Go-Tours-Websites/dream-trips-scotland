# Dream Trips Scotland — project map

Rebuild of dreamtripsscotland.com (the owner's own site) as a Google Ads landing site: Scotland self drive, chauffeur driven and coach tours, USD, US/Canada travellers.

**Update this file when you change anything it describes.**

## Status (1 December 2026)

| Phase | State |
|---|---|
| 1 Foundation, database, content recovery | Done |
| 2 Public pages and design | Done |
| 3 Quiz and forms | Done (reCAPTCHA, consent evidence, email) |
| 4 Admin | Done |
| 5 Tracking, cookie banner, GoHighLevel | Done; GoHighLevel never run against a real account |
| 6 SEO, performance, tests, Lighthouse | Done (mobile performance 91+ locally; see SEO_CHECKLIST.md) |
| 7 Docs | Done |

**Not ready for ads** until the items in CONTENT_TO_CONFIRM.md are cleared and live keys, mail, Tag Manager and images are in place.

## Stack

Laravel 12, Blade, Tailwind 4 + Vite, Alpine.js (with the focus plugin), MariaDB. SQLite in memory for tests only.

## Run

See [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md) (staff: [ADMIN_GUIDE.md](docs/reference/ADMIN_GUIDE.md)). Daily use: `php artisan serve` plus `npm run dev`. Tests: `php artisan test`. Format: `./vendor/bin/pint`.

## Preview server

https://hushed-slategray-stork-91.hostingersite.com (`SITE_NOINDEX=true`). Publish with `deploy/hostinger/deploy.sh`; see [docs/reference/DEPLOYMENT.md](docs/reference/DEPLOYMENT.md). The hosting account holds other sites. Never commit server credentials.

## Folder map

| Path | Holds |
|---|---|
| `app/Models` | Eloquent models |
| `app/Services/MediaLibrary.php` | Image to responsive WebP; placeholders |
| `app/Services/PageSections.php` | Prepares a page's sections and the records they need |
| `app/Http/Controllers` | `Page` (pages, articles, redirects), `Package`, `Sitemap`, `Enquiry`; `Admin/` for the staff area |
| `app/Services/EnquiryService.php`, `Recaptcha.php`, `Ghl/`, `Sheets/` | Saving enquiries, robot check, GoHighLevel, Google Sheet (`resources/google-sheets/Code.gs` is the Apps Script staff paste into their sheet) |
| `app/Jobs`, `app/Console/Commands` | Email and CRM jobs; `admin:create`, `ghl:setup`, `ghl:test`, `media:import` |
| `app/Admin` | `ContentTypes` (simple admin lists), `SectionData`, `Ordering`, `DashboardStats` (dashboard numbers) |
| `app/Models/CodeSnippet.php`, `app/Services/CodeSnippets.php`, `app/Admin/SnippetTargets.php` | The Header & Footer tab (code added to public pages) |
| `app/Support/Analytics/VisitorCounter.php`, `app/Http/Middleware/CountVisit.php`, `app/Admin/TrafficReport.php` | The Analytics tab (`AnalyticsController`): monthly visits and unique visitors |
| `app/Support/Audit/ActivityRecorder.php` | The admin History tab (`activity_logs`, `HistoryController`) |
| `app/Support/Versioning/` | `Snapshot` (before/after copies), `Restorer`, `Trash` (`TrashController`, `trash:purge`) |
| `app/Support/Security/` | Sign-in security: `LoginGuard` (lockout + alert), `ThreatNetwork` (AbuseIPDB), `TwoFactor`, `Passkeys`, `LoginAddress`, `PasswordPolicy`, `SecuritySettings`; controllers `Admin/AuthController`, `AccountController`, `SecurityController`, `SessionController` (keep-alive/status); `DraftController`; `Http/Middleware/EnforceIdleTimeout`, `RestoreDraft`; `Models/AdminDraft`; `resources/js/admin/idle-timeout.js`, `drafts.js` |
| `routes/admin.php`, `resources/views/admin`, `resources/js/admin` | The admin (own CSS and JS) |
| `app/Support` | `Site` settings (`site('phone')`), `Consent`, `Attribution`, `CookieChoice`, `PhoneNumber`, `HtmlSanitizer`, `Icons` |
| `database/seeders` | Starting content; `pages/` (one definition per page), `data/packages.json` (34 packages; a row with `"draft": true` is created unpublished), `data/content/` (article and legal text), `media/` (source images) |
| `resources/views/components` | Reusable Blade components |
| `resources/views/sections` | One partial per page section type |
| `resources/views/pages` | `show` (designed and text pages), `article`, `packages`, `package` |
| `resources/css/app.css` | Design tokens |
| `resources/js/components` | One Alpine component per file |
| `config/site.php` | Preview switch, menu packages, country codes, form options, admin seed |
| `config/redirects.php` | Old site addresses and where they now go |
| `deploy/hostinger` | Publish scripts and the server front controller |

## How pages work

- `pages` + `page_sections`. A section's type is its key unless data has `type`; it renders `resources/views/sections/{type}.blade.php`.
- Data `{"shared": "home.payments"}` reuses another page's section; other keys override it. Common blocks live on the `shared` page.
- The header's two mega menus are the `menu` section of the `shared` page (no view; `AppServiceProvider` feeds the header).
- `package-template` holds wording used by every package page. `shared`, `package-template` and `packages` are not served as pages (`Page::HIDDEN`).
- Legal pages use `pages.body`; `{company}`, `{phone}`, `{email}`, `{address}` come from settings.
- The home `packages` section shows each tour type as a carousel. On a phone each block is instead a list of 4 cards a page with a left-aligned "Showing 1–4 of N Packages" counter and page buttons (`package-pager.js`; without JavaScript every card is listed). Names in that component must not clash with `carousel.js` (it is nested inside it).
- `hide_on_mobile` (true) in a section's data hides the `gallery` or `articles` section below 768px. The home page sets it; the About page reuses the home articles section and sets it to false. (Shown as a tick box in the admin.)
- A `package-grid` section picks tours by `tour_type` / `destination` / `featured`, or exactly the addresses in its `packages` list, in that order.
- **Landing pages:** a page with an active `landing` section (no view; data `tagline` and `button`) gets a header with no menu and a short footer (`x-site.header` / `x-site.footer` `landing` prop, read in `pages/show`). `small-group-tours` is one; its own sections are `figures`, `guided-journeys`, `benefits`, `faq-image`, `group-reviews`, `closing`. Switch `landing` off in the admin to restore the normal header. A section's data key `'fit' => 'sgt'` switches the shared partials (hero, split, package-grid, custom-cta, payments, why, gallery) to this page's measured sizes; `section-heading` takes `size` and `intro` for the same reason. The phone shows a sticky white bar instead of the header, and on scroll the desktop header becomes a white 100px bar (`landing` data `mobile_tagline`, `sticky_text`, `logo`). On the phone the `figures` stats are a one-at-a-time slider with dashes (carousel below 1024px), the `closing` section draws `2026/06/scotland-3` as a faded skyline behind it (data `image`), and the hero `quiz_heading` replaces the shared survey card title and switches it to the compact size. `section-heading` takes `semibold` (600) for the headings the original sets lighter; the default is 700. Seeded by `pages/35-small-group-tours.php`; an existing database gets it from the `create_small_group_tours_page` migration (creates only that page, only if the address is free).
- `/{slug}` serves a page, then an article, then a redirect, then 404. New fixed routes go above it.

## Business rules

- **Consent:** exact wording lives in `App\Support\Consent`. `[Company Name]` is the `legal_name` setting. Change `VERSION` when the text changes. Unticked and required on every form.
- **oai-* classes:** the enquiry form's fields carry classes an outside tool (the owner's) looks for: `oai-first-name`, `oai-last-name`, `oai-email`, `oai-phone-cc` (country box), `oai-phone`. `oai-full-name` and `oai-postal-code` were also requested but no form has those fields. Keep them when editing the form.
- **One form:** every enquiry form uses `<x-enquiry-form>`, `StoreEnquiryRequest` and `EnquiryService`. Never add a way to submit without consent and a passed reCAPTCHA, and keep it failing closed. The only exception is the owner's "Use reCAPTCHA on my forms" switch (admin reCAPTCHA tab, setting `recaptcha_enabled`, on by default, for testing); `Recaptcha::enabled()` is the only place that honours it, and the dashboard warns while it is off. Keys live in that tab (`RecaptchaController`), not in Site settings.
- **Travel date:** required on every form (`required` on the input with its own message in `enquiry-form.blade.php`, and `travel_date` in `StoreEnquiryRequest`). Old enquiries without one stay valid (the column is nullable).
- **Phone field:** the country box (`config/site.php` `country_codes`: label, dialling code, digits after it) puts the code in the phone box, which accepts digits only up to that length (`enquiry-form.js`). `PhoneNumber::toE164` re-checks the exact length on the server; the error is "Please use a correct phone number." Add a country in both places.
- **Survey:** steps and options come from `quiz_steps` / `quiz_options`. Answers post as `quiz[key]`. Step keys and option values never change once created. Without JavaScript only the contact form shows (which then asks the visitor to call, as reCAPTCHA needs it). Option icons are images from `database/seeders/media/2026/12/quiz` (the `QuizSeeder` also fills them into an existing survey that has none). The two drop-down questions have no Next button and move on when an option is chosen.
- **History:** every Eloquent create, update and delete in a signed-in admin request (`RecordAdminActivity` on the admin route group) is recorded automatically, one entry per item, in the same database transaction as the change (routes that call outside services are listed in `NO_TRANSACTION`). Unchanged saves add nothing. Rows with a cascading foreign key show under their owner; rows keyed by name (settings) are one entry. Write admin changes through models (not query-builder `update`/`delete`) so they are recorded. Secrets are never copied (`ActivityRecorder::SECRET`; shown as "changed (value hidden)"). Entries are read-only.
- **Versions and Trash:** models in `Snapshot::VERSIONED` keep full before/after copies; a new related list must be added to `Snapshot::take` and `Restorer`. A restore goes through the same controller save code as the form (validation and `HtmlSanitizer`), never straight from the copy. Those models (except pages) are soft-deleted: use `withTrashed()` for uniqueness checks and seeders. Enquiries are never versioned or trashed.
- **Roles:** `admin_users.role` is `admin` or `editor`. Restore, permanent delete and account management use the `AdminsOnly` middleware (403).
- **Sign-in security:** every password, code and passkey try is logged (`login_attempts`); `LoginGuard` blocks an IP after the Security tab's limit (`blocked_ips`), emails the alert address and may report to AbuseIPDB; the threat network and its failures must never lock staff out (fail open) and allowlisted IPs are never blocked. 2FA secrets are encrypted, recovery codes hashed, TOTP codes cannot be replayed. A secret sign-in address (`admin_login_path` setting) is served by `PageController::show` / `login.custom` (no route registration, routes are cached) and makes `/admin/*` 404 for guests. All admin passwords go through `PasswordPolicy`. **Auto sign-out:** `EnforceIdleTimeout` (session key `admin.last_activity`) ends a session idle longer than the `security_idle_minutes` setting (default 30, 5 to the session lifetime) and sends the person to `LoginAddress::url()` with a notice (401 JSON for fetch requests); `idle-timeout.js` warns 60 seconds before and pings `admin.session.keep-alive`; `admin.session.status` does not count as activity. A session restored only from a remember cookie must sign in again. **Drafts:** when the warning opens, `drafts.js` posts the unsaved values of the page's `<form data-draft>` to `admin.session.draft.store` (`admin_drafts`, one per person and page; passwords and `ActivityRecorder::SECRET` names are stripped; kept 7 days; not in History; the draft routes do not count as activity). Signing in returns to the newest draft under 24 hours old, and `RestoreDraft` refills the form through `old()` (so only forms built with `x-admin::field` / `old()` can take part; add `data-draft` to a new edit form and check it restores), with a banner and a Discard button. Saving the form or choosing Stay signed in deletes the draft. `php artisan admin:reset-security` is the lockout escape hatch. Behind a proxy set `TRUSTED_PROXIES`.
- **Visitor analytics:** `CountVisit` (terminable, so it runs after the page is sent and never breaks it) asks `VisitorCounter` to count public HTML page views into `analytics_months` (visits, page views, unique visitors) and `analytics_visitors`. No cookies and no address stored: a visitor is `HMAC(ip|user agent, app key|month)`, so it changes every month; old fingerprints are pruned. A visit starts after 30 minutes of nothing. Robots, signed-in staff, `/admin`, the secret sign-in address, prefetches, non-document requests and non-200/non-HTML responses are skipped. Written with the query builder (not admin changes, so not in History). Admins can pause it (`analytics_enabled` = 0). Monthly totals are kept; they cannot be rebuilt, so never truncate `analytics_months`. The privacy policy should mention this counting (CONTENT_TO_CONFIRM.md).
- **Admin HTML** is cleaned by `HtmlSanitizer` before saving; anything printed with `{!! !!}` must have gone through it.
- **Header & Footer code** (`CodeSnippet`, admin tab, `CodeSnippetController`, Admins only via `AdminsOnly`) is the one exception to the line above: scripts must run, so it is stored and printed exactly as typed by `x-custom-code` (three places in `layouts/app`: end of head, start and end of body; never the admin layout). Never open it to Editors or to visitor input. It ignores the cookie banner, so tracking that sets cookies belongs in Tag Manager. A script or style without tags is wrapped by `CodeSnippet::output()`. Page targeting is by address (`SnippetTargets`).
- **Countdowns:** derived from `packages.offer_ends_at`; they disappear after that date. Never hard-code urgency wording.
- **Scotland content only:** the old site's Ireland-brand text and other companies' reviews were left out on the owner's instruction (see COPY_CHANGES.md). Do not copy them back. The one exception: in December 2026 the owner asked for the Coach Tours menu to be "Scotland and Ireland Coach Tours" with the tours The Emerald & Highland Experience, Southern Loop Ireland, Classic Scotland Loop and Full Loop Ireland (added from the owner's saved copies of the old pages; the menu skips any that are unpublished).
- **FAQs** are answered from the Terms; keep them in step.
- **Claims** (ratings, counts, testimonials): copied on the owner's confirmation. Never add or alter figures. Unknowns are written `[CONFIRM: ...]` and listed in [CONTENT_TO_CONFIRM.md](docs/reference/CONTENT_TO_CONFIRM.md).
- **Google Sheet:** each enquiry is posted to the owner's Apps Script web app (admin Google Sheets tab: address and secret stored encrypted, `SheetsClient::enabled()` is the only check). Rows are keyed by column label and the Enquiry ID (column A) so a re-send updates its row; `SheetRow::tab()` picks the tab (Main Quiz, Get Quote / Instant Quote, Self Drive, Chauffeur Driven, Coach Tour). Values starting with = + - @ are written as text. Columns live only in `SheetRow`.
- **GoHighLevel:** must stay off while the token or location id is empty (saved in the admin GHL Integration tab, token encrypted, `GhlController`; else `GHL_API_TOKEN` / `GHL_LOCATION_ID` in `.env`), and while staff pause it (`ghl_enabled` = 0). `GhlClient::enabled()` is the only check. `phpunit.xml` forces both blank. Field names live only in `GhlFields`. Tags are added separately, never sent with the upsert.

## Conventions

- Page wording is data (`page_sections`), not Blade text. Image ids inside that data use a key named `image`.
- Page titles over 60 characters drop the " | brand" ending (layout); keep search titles short. Article addresses changed on 3 December 2026; the old ones are in `config/redirects.php`.
- Colours and fonts come from the `@theme` tokens. Fonts are self-hosted.
- Package URLs are `/package/{slug}`; tour type URLs are the tour type slug (`private-escorted` = Chauffeur Driven), matching the old site.

## Gotchas

- Windows Smart App Control blocks Rollup's native file on the development PC, so `package.json` overrides `rollup` with `@rollup/wasm-node`. Keep the override. The `sharp` library is blocked too; images are processed with PHP GD.
- `composer.json` pins `config.platform.php` to 8.2 because the server runs older PHP than the development PC.
- Seeders never overwrite existing records. `migrate:fresh --seed` resets everything and restarts countdowns.
- A database seeded before 1 December 2026's page build needs `migrate:fresh --seed` (new listing order and article addresses). Ask before doing this on a server.
- `/{slug}` excludes `admin`; admin routes are registered after the web routes (`bootstrap/app.php`).
- Page sections after the third use `content-visibility`, so full-page headless screenshots show them blank unless scrolled.
- 1 image is still a placeholder (`2025/02/travel-checklist-things-to-bring_`, see IMAGE_CREDITS.md); all Day by Day tour photos are in place ([PACKAGE_DAY_IMAGES.md](docs/reference/PACKAGE_DAY_IMAGES.md)). Images found only in `storage/app/import/uploads` are also kept as compact WebP in `database/seeders/media` so deploys and fresh installs get them. Plain scripted requests to the old live site were blocked earlier, but a real headless Chrome loads it, and the owner asked for its photos on 28 December 2026 (nine were fetched that way for Small Group Tours). Only do this when the owner asks; otherwise ask for `wp-content/uploads`.
