# GoHighLevel integration

Every saved enquiry is sent to one GoHighLevel sub-account (API v2, `services.leadconnectorhq.com`, version `2021-07-28`). It is **off** while the token or Location ID is empty, and can be paused with a switch. Enter them in the admin **GHL Integration** tab (the token is stored encrypted and cannot be read back) or in `.env` (`GHL_API_TOKEN`, `GHL_LOCATION_ID`); values saved in the admin win.

> Built against HighLevel's published contact API documentation and tested with faked responses. It has **not** been run against a real sub-account. Run `ghl:test` when you add the token.

## Set up

1. In the **sub-account** go to **Settings > Private Integrations** and create an integration.
2. Give it these scopes:

   | Scope | Used for |
   |---|---|
   | `contacts.readonly` | Find an existing contact by email |
   | `contacts.write` | Create or update the contact, add tags, remove the test contact |
   | `locations.readonly` | `ghl:test` reads the sub-account name |
   | `locations/customFields.readonly` | List custom fields |
   | `locations/customFields.write` | `ghl:setup` creates missing fields |

   The contact scopes are stated on HighLevel's API pages. The three `locations` scopes could not be read from its scope list page: if a command reports 401 or 403, check them there.
3. Open the admin **GHL Integration** tab, enter the Location ID and the token, tick **Send enquiries to GoHighLevel** and Save. Use **Test connection** (checks the token, the Location ID and that the custom fields exist; creates nothing) and **Create missing custom fields**. Or, instead of the tab, put them in `.env` (never in the code):

   ```
   GHL_API_TOKEN=...
   GHL_LOCATION_ID=...
   ```
4. The same two checks exist as commands:

   ```bash
   php artisan config:cache     # on a server
   php artisan ghl:setup        # creates missing fields, lists what it made, safe to repeat
   php artisan ghl:test         # checks access with a test contact, then removes it (--keep to leave it)
   ```

## What is sent

1. Look up the contact by email.
2. Create or update it: first name, last name, email, E.164 phone, custom fields, and `source` (brand name) for new contacts only.
3. **Add** tags: brand name, enquiry source, the tour type of the package asked about (Self Drive, Chauffeur Driven or Coach Tours; none when no package), form name. The package name itself is in the Package custom field. Tags are added separately because the update call would otherwise replace existing tags.

HighLevel's duplicate setting decides whether a matching phone number also counts as the same contact.

## Custom fields

Names live in `app/Services/Ghl/GhlFields.php` and are matched **exactly**. Staff may move fields into folders in HighLevel but must **not rename** them. Field IDs are cached for an hour.

| Field | Type |
|---|---|
| Preferred Travel Date, Second Quote Preference, Package, Time Of Year, Group Size, Nights | Text |
| Special Request, Quiz Answers | Large text |
| Consent Given, Consent Timestamp, Consent Text Version | Text |
| `Quiz - <Question key>`, one per survey question: Quiz - Destination, Quiz - Season, Quiz - Travel Style, Quiz - Group Size, Quiz - Nights, Quiz - Flights, Quiz - Budget, Quiz - Likelihood | Text |
| `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `gclid`, `gbraid`, `wbraid`, `form_name`, each as `_first` and `_last` | Text |
| `referrer_first`, `referrer_last`, `landing_page_url_first`, `landing_page_url_last` | Large text |

- `_first` fields are written only while the contact has none, so the original touch is kept.
- `_last` fields are all rewritten each time (blank when unknown).
- Other empty values are not sent, so a short form does not erase earlier answers.
- After adding a survey question, run `php artisan ghl:setup`.

## Failures

The enquiry is saved first and the visitor is never held up. A failure marks the enquiry **Failed** with the reason (also in `storage/logs`; the token is never logged). On the database queue it is retried after 1, 5, 15 and 60 minutes; on `sync` it is not. Retry by hand with **Send now** on the enquiry.

## Tests

`phpunit.xml` blanks both settings, so tests cannot reach the live CRM. `tests/Feature/GhlTest.php` checks that tracking and consent fields are sent from every form.

## Sources

- [Upsert contact](https://marketplace.gohighlevel.com/docs/2021-07-28/ghl/contacts/upsert-contact.md)
- [Get duplicate contact](https://marketplace.gohighlevel.com/docs/2021-07-28/ghl/contacts/get-duplicate-contact.md)
