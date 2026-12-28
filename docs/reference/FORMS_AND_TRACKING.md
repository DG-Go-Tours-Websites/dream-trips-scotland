# Forms and tracking

## Forms

One component, `<x-enquiry-form>`, used by: the survey's last step (`Hero quiz`), the pop-up (named after the button that opened it, for example `Package quote`), package pages (`Package page`), the contact page (`Contact page`) and the quote page (`Quote page`).

All post to `POST /enquiry` (`EnquiryController` → `StoreEnquiryRequest` → `EnquiryService`).

### Fields

First name, last name, email, country code, phone and preferred travel date (all required; the date must be today or later); second quote from a partner, special request. Pop-up, package, contact and quote forms also ask time of year, group size and nights. The survey sends `quiz[key]`; package forms send the package id (the name is read from the database).

### Protection

| Check | Behaviour |
|---|---|
| Consent box | Required in the browser and on the server; unticked. The form also sends the wording version, and an out-of-date version is rejected |
| reCAPTCHA v2 checkbox | Verified with Google on the server, after all other checks. **Fails closed**: no keys, no token, an error or no reply from Google all reject. Google's script loads only when a form is near the screen or being used |
| Honeypot | A hidden `website` field; if filled, nothing is saved and the sender is not told |
| Rate limit | 5 attempts a minute and 30 an hour per IP address |
| Other | CSRF token, server validation, markup stripped, phone converted to E.164 |

Without JavaScript the reCAPTCHA cannot run, so the form asks the visitor to call or email.

Errors return to the same form, beside the field, with typing kept and the consent box unticked.

### Stored for each enquiry

Contact and trip details, survey answers with the question wording, package, consent (yes), the exact consent text, its version, time, IP address, browser, page address, source, first and latest touch, GoHighLevel state.

Consent wording: `app/Support/Consent.php`. Change `VERSION` whenever `TEXT` changes.

### Email

The addresses in **Site settings** get one email per enquiry, with reply-to set to the visitor. `MAIL_MAILER=log` writes emails to `storage/logs` and sends nothing. For real email set `MAIL_MAILER=smtp` and the `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` values, then `php artisan config:cache`.

With `QUEUE_CONNECTION=sync`, email and CRM calls run after the visitor's page is sent and are **not retried**. For retries use the database queue (see DEPLOYMENT.md).

## Where visitors come from

`CaptureAttribution` records on each page view: `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `gclid`, `gbraid`, `wbraid`, `referrer` (outside sites only), `landing_page`.

- **First touch:** the first visit, kept 30 days, never overwritten.
- **Latest touch:** replaced by any later visit with a campaign tag, click id or outside referrer. Direct visits change nothing.
- Stored in the encrypted cookies `dts_first` and `dts_last`. If the visitor refuses advertising cookies, they are kept only for the current session and the cookies are removed.

The inbox "source" is `utm_source`, else `google ads` (click id), else the referring site, else `direct`.

## Cookie banner and Consent Mode

Choices: Accept All, Reject All, or Customise (analytics, advertising). Saved for six months in `dts_consent`. "Cookie settings" in the footer reopens it.

When a Tag Manager ID is saved, the page sets Consent Mode defaults to **denied** for `analytics_storage`, `ad_storage`, `ad_user_data` and `ad_personalization` (or to the saved choice) before loading the container, and pushes an update when the visitor chooses. The `<noscript>` tag frame is left out so nothing loads without a choice.

## Events for Google Tag Manager

| `event` | When | Extra values |
|---|---|---|
| `enquiry_submit` | A form passes the browser checks and is sent | `form_name`, `package_name` |
| `enquiry_conversion` | Thank-you page, only straight after a saved enquiry | `form_name`, `package_name`, `enquiry_id` |
| `cookie_consent_update` | A cookie choice is saved | |

No names, emails or phone numbers are pushed.

### Setting up the Google Ads conversion

1. Save the container ID in **Site settings**.
2. In Tag Manager add a **Custom Event** trigger for `enquiry_conversion`.
3. Add a **Google Ads Conversion Tracking** tag using that trigger, with `enquiry_id` as the transaction ID so reloads are not counted twice. Add a Conversion Linker tag on all pages.
4. Publish, send a test enquiry and check it in Tag Manager preview.

The old site used container `GTM-5H6JFD5G` and Ads tag `AW-18122968942`. Confirm which to use.

## Tests

`php artisan test --filter=EnquiryTest`. Google and GoHighLevel are always faked.
