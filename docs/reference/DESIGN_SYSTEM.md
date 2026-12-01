# Design system

Matched to the previous site using its computed styles at 1280px and 390px.

## Tokens

Defined once in the `@theme` block of `resources/css/app.css`.

| Token | Value | Use |
|---|---|---|
| `navy` | #012C49 | Top bar, sticky header |
| `ink` | #021A29 | Body text |
| `heading` | #0B293D | Section headings, review cards |
| `brand` | #046CAC | Links, rules |
| `brand-bright` | #0973BD | Icon tiles, carousel dots |
| `brand-deep` | #004E80 | Blue sections, survey card |
| `brand-card` | #045C99 | Cards on blue |
| `brand-dark` | #01406E | Outline buttons |
| `cta` / `cta-dark` | #E64A42 / #CB4C46 | Primary buttons |
| `accent` | #F06A63 | Hero highlight |
| `urgent` | #DC1F34 | Offer countdown |
| `mist`, `wash`, `pale`, `card` | #C5D4E0, #F9FCFF, #EDF4FA, #F7FAFC | Soft text and backgrounds |
| `footer`, `deep` | #0B3450, #002540 | Footer, testimonials, package pages |
| `rating` | #F0700A | Package page rating and saving badge |
| `trust` | #1C6B37 | Overall review stars |

| Font token | Family | Use |
|---|---|---|
| `font-display` | Marcellus | Headings (heavier weights are browser-synthesised, as before) |
| `font-sans` | DM Sans | Body, buttons |
| `font-ui` | Inter | Navigation, cards, forms |
| `font-tight` | Inter Tight | Supporting text |
| `font-label` | Jost | Some eyebrows |
| `font-figure` | Raleway | Large figures |

Layout: sections are 1390px wide at most, set by the `--container-site` token (used by `.container-site` and `max-w-site`); the top bar and header contents use the same width while their backgrounds span the full screen; the home page tour type cards are the exception and run edge to edge; the main breakpoint is `lg` (1024px); the full navigation appears at `xl` (1280px).

## Components (`resources/views/components`)

| Component | Purpose |
|---|---|
| `layouts.app` | Head tags, header, footer, quote pop-up |
| `site.header`, `site.footer` | Top bar, navigation, footer |
| `section-heading` | Eyebrow, H2, intro |
| `button`, `enquiry-link` | Buttons; links that open the quote pop-up |
| `package-card` | Package summary |
| `carousel` | Scroll-snap row with dots |
| `media` | Responsive image or labelled placeholder |
| `icon` | Inline and file icons |
| `quiz`, `modal`, `enquiry-form`, `form.field`, `form-card` | Survey and forms |
| `page-banner` | Title band for pages without a photo opening |
| `disclosure` | Collapsible item (FAQs, itinerary days) |
| `prose` | Legal and article text (`.prose-site` styles) |
| `stars`, `json-ld` | Star rating; structured data |

Page section types are the partials in `resources/views/sections`.

Also: `cookie-banner` and `tracking-head` (cookie choices; Tag Manager with Consent Mode) and `package-schema` (structured data).

The admin has its own stylesheet (`resources/css/admin.css`) and components (`resources/views/admin/components`, used as `<x-admin::…>`).

## Re-skin for another brand

1. Change the colour and font tokens (and the `@font-face` rules and font packages).
2. Replace logo settings, `public/favicon.png` and `public/images`.
3. Replace the seeders' content.
4. Update the consent company name (`legal_name` setting).

Some one-off shades are written inline as `text-[#...]`; search for `[#` and replace them too.
