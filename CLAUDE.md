# Dream Trips Scotland — project map

Rebuild of dreamtripsscotland.com (the owner's own site) as a Google Ads landing site: Scotland self drive, chauffeur driven and coach tours, USD, US/Canada travellers.

**Update this file when you change anything it describes.**

## Status (1 December 2026)

| Phase | State |
|---|---|
| 1 Foundation, database, content recovery | Done |
| 2 Public pages and design | **Home page only** |
| 3 Quiz and forms | Survey and form interface built; **sending is not connected** (`POST /enquiry` stores nothing and tells the visitor to call or email) |
| 4 Admin | Not started (table `admin_users` and seeder exist) |
| 5 Tracking, cookie banner, GoHighLevel | Not started |
| 6 SEO, performance, required tests, Lighthouse | Not started |
| 7 Remaining docs | Not started |

Links to other pages (packages, tour types, legal pages, articles) return 404 until built. **Not ready to take traffic.**

## Stack

Laravel 12, Blade, Tailwind 4 + Vite, Alpine.js (with the focus plugin), MariaDB. SQLite in memory for tests only.

## Run

See [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md). Daily use: `php artisan serve` plus `npm run dev`. Tests: `php artisan test`. Format: `./vendor/bin/pint`.

## Folder map

| Path | Holds |
|---|---|
| `app/Models` | Eloquent models |
| `app/Services/MediaLibrary.php` | Image to responsive WebP; placeholders |
| `app/Support` | `Site` settings (`site('phone')`), `Consent` wording |
| `app/Console/Commands/ImportMedia.php` | `php artisan media:import` |
| `database/seeders` | Starting content; `data/packages.json` (30 packages), `media/` (source images) |
| `resources/views/components` | Reusable Blade components |
| `resources/views/pages/home` | One partial per home section |
| `resources/css/app.css` | Design tokens |
| `resources/js/components` | One Alpine component per file |
| `config/site.php` | Country codes, form options, admin seed |

## Business rules

- **Consent:** exact wording lives in `App\Support\Consent`. `[Company Name]` is the `legal_name` setting. Change `VERSION` when the text changes. Unticked and required on every form.
- **One form:** every enquiry form uses `<x-enquiry-form>`. Phase 3 must add server validation, reCAPTCHA v2 (fail closed), honeypot check, E.164 phones and consent evidence there and in one controller.
- **Survey:** steps and options come from `quiz_steps` / `quiz_options`. Answers post as `quiz[key]`. Without JavaScript only the contact form shows.
- **Countdowns:** derived from `packages.offer_ends_at`; they disappear after that date. Never hard-code urgency wording.
- **Claims** (ratings, counts, testimonials): copied on the owner's confirmation. Never add or alter figures. Unknowns are written `[CONFIRM: ...]` and listed in [CONTENT_TO_CONFIRM.md](docs/reference/CONTENT_TO_CONFIRM.md).
- **GoHighLevel:** must stay off while `GHL_API_TOKEN` or `GHL_LOCATION_ID` is empty. `phpunit.xml` forces both blank.

## Conventions

- Home wording is data (`page_sections`), not Blade text. Image ids inside that data use a key named `image`.
- Colours and fonts come from the `@theme` tokens. Fonts are self-hosted.
- Package URLs are `/package/{slug}`; tour type URLs are the tour type slug (`private-escorted` = Chauffeur Driven), matching the old site.

## Gotchas

- Windows Smart App Control blocks Rollup's native file on the development PC, so `package.json` overrides `rollup` with `@rollup/wasm-node`. Keep the override. The `sharp` library is blocked too; images are processed with PHP GD.
- Seeders never overwrite existing records. `migrate:fresh --seed` resets everything and restarts countdowns.
- 176 images are placeholders. Do not fetch them by scripting the old live site: it blocked automated requests. Ask the owner for `wp-content/uploads`.
