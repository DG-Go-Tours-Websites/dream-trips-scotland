# Admin guide

For staff. The admin is at **/admin** on the website (on your own PC: http://127.0.0.1:8000/admin).

## Clear cache (Admins only)

The dashboard's **Clear cache** button empties the site's stored copies of page templates and its short list of lookups; they rebuild on the next visit, so the first visits can be a little slower. Use it if a change looks old on the site. It cannot clear Hostinger's own cache (hPanel > Cache) or a visitor's browser. Images change address when they are replaced, so a new photo shows without clearing anything.

## Signing in

Use your email and password (or a passkey, if you added one). If your account has two-step sign-in, you are then asked for the 6 digit code from your authenticator app, or one of your recovery codes. After five wrong tries you must wait a minute. Ask another admin to reset a forgotten password (**Admin users** > Edit).

If the owner has set a **secret sign-in address** (Security tab), use that address instead of /admin/login. /admin/login and the admin pages then show "not found" to anyone who is not signed in.

## My account

Open **My account** (left menu, under your name).

- **Password:** change it. It must be 12+ characters with upper and lower case, a number and a symbol, must not be a known leaked password, and must not contain your name or email.
- **Authenticator app:** press *Set up*, scan the QR code with an authenticator app (Google Authenticator, Microsoft Authenticator, 1Password, Authy), enter the 6 digit code, then save the 8 recovery codes shown. Each recovery code works once and they are never shown again.
- **Passkeys:** sign in with a fingerprint, face, screen lock or security key. Needs https (works on localhost). Name each one and enter your password to add it.

## Security

- **Brute-force protection:** an address that fails to sign in too many times (default 10 in 15 minutes) is blocked (default 60 minutes) and the alert email is sent with the address, the number of tries and the accounts it tried. Addresses in *Never block these addresses* are exempt (add the office IP). Blocked addresses can be unblocked, and you can block one by hand. Alert emails need working mail settings.
- **Shared threat network:** with a free key from abuseipdb.com, addresses that other websites have reported as attackers are refused at sign-in, and addresses blocked here can be reported to it (only the address and a fixed sentence are sent). If the service is down, sign-in carries on normally.
- **Secret sign-in address:** write it down before saving. Locked out? On the server run `php artisan admin:reset-security` (add `--email=you@example.com` to also remove that person's authenticator app and passkeys).
- **Automatic sign-out:** staff are signed out after a period with no activity (default 30 minutes, set 5 to 120 under "Automatic sign-out"; it cannot exceed the session lifetime). A minute before, an "Are you still there?" box counts down with a "Stay signed in" button; otherwise they return to the sign-in page with a message. The server enforces it too, so closing the tab or a stale page cannot keep a session alive.
- **Unsaved changes are kept as a draft:** when the warning appears, anything typed but not saved in the page's form (pages, packages, articles and other lists, site settings, Header & Footer, admin users) is saved on the server, never passwords or keys. After signing in again you land on that same page with the changes filled in and a yellow note; review them and press Save, or press "Discard restored changes". Nothing on the website changes until you save. "Stay signed in" throws the draft away because you are still there. A draft is kept for 7 days, and signing in only takes you back to it within 24 hours. If a computer sleeps through the whole period there was no warning, so the draft is made only if the server still accepts it; save before leaving a long edit unattended.
- **Everyone must use an authenticator app or a passkey:** people without one are sent to My account until they set it up. You must have one yourself first.

## Dashboard

Choose **7, 30 or 90 days** at the top right (30 is the default). Everything except "New, not yet actioned" and the banner is for that period.

- **Needs your attention** banner: new enquiries that have waited more than 24 hours. It links to the inbox.
- **Four numbers:** enquiries in the period (and how many are still new), new ones nobody has actioned, enquiries from Google Ads (a Google click id or a paid medium on either visit), and Won, with percentages.
- **Enquiries per day** chart and the **Pipeline** (New, Contacted, Quoted, Won, Lost). Click a pipeline row to open those enquiries.
- **Where they came from**, **Campaigns** (utm_campaign), **Forms** and **Popular journeys** (enquiries naming a package): the top five of each.
- **Recent enquiries**: the latest ten.
- **Site health**: a checklist (reCAPTCHA keys, GoHighLevel, phone, Tag Manager, notification email, email sending, images, [CONFIRM] placeholders). Anything that needs doing has a **Fix** link to the right tab.

## Analytics

Visits and unique visitors to the public website for each month, with the change from the month before, so you can see whether traffic is rising or falling. Choose 6, 12 or 24 months. The current month says "so far" and usually looks lower until it ends.

- **Visit:** someone's first page view, or their first after 30 minutes of nothing (looking at five pages in one sitting is one visit).
- **Unique visitor:** one browser on one connection, once a month. A person on a phone and a laptop counts twice, so treat it as a close estimate.
- **Not counted:** search engines and other robots, signed-in staff, the staff area and files such as images.
- **Privacy:** no cookies are set by the counting and no address is kept, only a scrambled code that changes every month.
- **History starts the day this tab was added.** Earlier months cannot be filled in. Admins can untick "Count visitors" to pause counting; nothing is deleted.

## Enquiries

- **Find:** search by name, email, phone or package; filter by status, source, form and date. **Reset** clears them.
- **Open** one to see what was asked, the survey answers, the consent record, where the visitor came from and whether it reached GoHighLevel.
- **Status:** New, Contacted, Quoted, Won, Lost. Change it as you work so "New" means "nobody has dealt with this".
- **Notes:** add what happened. Notes show who wrote them.
- **Send now / Send again:** retries GoHighLevel.
- **Export CSV** (top right): downloads the list as it is filtered now, or everything when nothing is filtered.
- **Export to CSV… (choose the dates and forms):** pick a date range (or none for everything), then press **Export CSV** beside a form to download only that form's enquiries, or beside **All forms**. The search, status and source filters already applied are kept. Each form's file is named after it and the date (for example `hero-quiz-form-enquiries-2026-12-08.csv`) and has only that form's columns; the survey file has one column per question. Every file has the received date and time and the status. Files are UTF-8 with a BOM, so accents, line breaks and other languages open correctly in Excel. The button shows "Preparing…" until the download starts.
- **Delete:** removes the enquiry and its consent record for good. Only delete when required, such as at the person's request.

Times are shown in UTC.

## Packages

- **Add package**, or **Duplicate** an existing one and change it. A copy starts hidden.
- **Edit** (or the package name) opens every part of a package: wording, prices, lists, images, itinerary days and their photos, questions, search settings and display options. **Save changes** updates that same package, and the website shows the change at once. **Cancel** leaves without saving (it asks first if you changed anything). If something is wrong, nothing is saved and the problems are listed at the top. **View** opens the public page.
- **Published** controls whether visitors can see it. **Home page** controls whether it appears on the home page.
- The **arrows** change the order within a tour type.
- Each package page ends with **You Might Also Like**: up to six other published packages of the same tour type (a package with no tour type shows none). Its heading is in Pages > Package page wording > Related.
- **Prices:** whole dollars. "Earlier price" is crossed out; only enter a price you really charged.
- **Countdown line:** choose a style and an end date and time. It disappears by itself after that time.
- **Lists** (highlights, overnights, included, not included, card ticks): one item per line.
- **Gallery, itinerary, questions:** use Add, the arrows and Remove, then **Save changes** (**Save package** for a new one). Every photo needs a description.

## Pages

Pick a page, open a section, change the wording or images and **Save page**.

- **Show this section** hides it without deleting anything. **Position** changes the order.
- **Hide on phones** (on sections that have it, such as the Self Drive page's three-item strip next to the hero) hides the section below 640px wide only.
- In lists (bullets, steps, tiles) use **Add entry**, the arrows and **Remove**.
- A blue note means the block is **shared** by several pages: edit it where the note links.
- **Shared blocks** holds the "how to book" steps, review strip and similar. **Home** holds the survey card wording. **Package page wording** applies to every package.
- **Terms** and **Privacy Policy** are plain text with formatting buttons. `{company}`, `{phone}`, `{email}` and `{address}` fill themselves in from Site settings. Have a lawyer check changes.

**Header menus:** the Coach Tours and About Us drop-downs are the **Menu** block on the **Shared blocks** page. Each card has a title, address, short text and photo; the coach menu also lists packages: the address (the part after `/package/`) and the wording to show. A blank wording shows the package title, and unknown or unpublished packages are skipped.

The editor cannot add a new section or a new page; ask a developer.

## Survey

The questions in the box at the top of pages.

- Edit a question, choose tiles or a drop-down list (both move to the next question as soon as an answer is chosen), untick **Show** to hide it, or move it with the arrows.
- Open **Options** to add, rename, reorder, hide or delete answers, and pick an icon or your own image.
- A new question stays hidden until you add options and tick **Show**.
- If GoHighLevel is connected, ask a developer to run `php artisan ghl:setup` after adding a question.

## Tour types, destinations, articles, testimonials, staff, partners, FAQs

Each has a list: **Add**, **Edit**, arrows to reorder, **Delete**.

- A tour type's address cannot be changed after it is created. A new tour type also needs a developer to give it a page.
- **Testimonials:** "Shown on" chooses the page. Publish only real reviews, in the guest's words, with their permission.
- **FAQs:** each question has a **Category** (the heading it sits under on the FAQs page; questions with the same category are grouped, in position order, and the first of each group opens first). The page numbers them automatically, so type the question without a number. Answers can use bold, italic, links and lists. The answers should agree with the Terms and Conditions; keep both in step.

## Images

- Upload JPG, PNG, WebP or GIF up to 10 MB. The site makes phone and desktop sizes itself.
- Write a **description** for each: it is read aloud to blind visitors and used by search engines.
- **Missing files only** lists pictures still waiting. Open one and upload the file.
- An image in use cannot be deleted; the page shows where it is used.
- Use only photos the company has the right to use.

## Site settings

| Setting | Notes |
|---|---|
| Company details | The legal name appears in the consent sentence |
| Logo, tab icon | |
| Social profiles | Shown in the footer when filled in |
| Send new enquiries to | One or more email addresses |
| Search title, description, sharing image | Used where a page has none of its own |
| Google Tag Manager ID | Measurement and advertising tags load only when set |

## Header & Footer (Admins only)

Adds scripts (tracking, chat widgets, pixels), styles or any HTML to the public pages. Editors do not see this tab.

1. **Add code**, then give it a **Name** (only you see it).
2. **Type**: Script, Style or HTML. Script or Style code pasted without its `<script>` or `<style>` tags is wrapped for you; code that already has tags, and all HTML, is added exactly as pasted.
3. **Placement**: in `<head>`, at the start of `<body>`, or at the end of `<body>`.
4. **Runs on**: the entire website, or only the pages you tick (pages, tour packages, articles). Tick **Thank You** for a conversion pixel.
5. Keep **Run this code on the website** ticked and **Save**.

In the list, click **Active** / **Paused** to switch an entry off or on at once (do this first if a page looks broken after adding code). Entries are printed in the order they were added.

The code runs in every visitor's browser as typed and **whatever cookie choice they made**. For tracking that sets cookies, add it in Google Tag Manager (Site settings), which follows the cookie banner. It is never added to the admin area.

## GHL Integration

The **GHL Integration** tab connects every form to GoHighLevel.

- Enter the **Location ID** and the **API token** (a Private Integration token), tick **Send enquiries to GoHighLevel** and Save. The token is stored encrypted; only its last four characters are shown. Leave it blank to keep it, or tick **Remove the saved token** (then clear the Location ID too).
- Leaving both empty uses the values in the server's `.env` file.
- Untick the switch to pause sending without losing the credentials. Enquiries are always saved here first, so nothing is lost; open one and press **Send now** to send it later.
- **Test connection** checks the token, the Location ID and that the custom fields exist. It creates nothing and sends no contact.
- **Create missing custom fields** adds the fields enquiries use. Safe to repeat. Do not rename them in GoHighLevel.
- The tab also counts enquiries sent, waiting and failed.

## Google Sheets

The **Google Sheets** tab adds every enquiry, from every form, as one row of a Google Sheet, on its own tab (Main Quiz for the hero survey; Self Drive, Chauffeur Driven or Coach Tour for an enquiry about a package of that type or sent from that tour page; Get Quote / Instant Quote for everything else), each tab with the same columns: with the form, package and tour type, contact details, survey answers, consent record, and the UTM values (utm_source, utm_medium, utm_campaign, utm_term, utm_content) and ad click ids of the first and the last visit in their own columns.

- **Setting up (once, about 5 minutes):** follow "Set up your Google Sheet" at the bottom of the tab. You create a blank sheet, paste the script shown there into Extensions > Apps Script, add the secret key, deploy it as a web app, and paste its address into **Web app URL**.
- **Secret key:** press **Generate**. The key is shown once so you can paste it into the script; after that only its last four characters are shown. The address and key are stored encrypted.
- **Send enquiries to Google Sheets** pauses the sheet without losing the connection. Enquiries are always saved in the admin first.
- **Send a test row** adds a line marked TEST on every tab. **Send past enquiries** adds those received before the sheet was connected (or that failed), 25 per press.
- An enquiry's own page shows whether it reached the sheet and has **Send to sheet**. Sending again updates its row; it never adds a duplicate.
- Keep **Enquiry ID** in column A. Other columns may be moved; new ones are added at the end.

## reCAPTCHA

The **reCAPTCHA** tab holds the "I'm not a robot" check for every form (quiz, quotes, questions, contact).

- **Site key** and **Secret key** come from a reCAPTCHA v2 "I'm not a robot" checkbox pair at google.com/recaptcha/admin. Enter both. The secret is stored encrypted and only its last four characters are shown. Leave it blank to keep it, or tick **Remove the saved secret** (then clear the site key too).
- Leaving both keys empty uses the keys in the server's `.env` file.
- **Use reCAPTCHA on my forms** is on by default. Untick it only while testing: forms then accept any visitor, and the dashboard warns until it is back on. Never leave it off on the live site.
- **Test secret key** asks Google whether the secret is recognised. It creates no enquiry.

## Admin users

Only Admins see this tab. **Role:** an **Admin** can do everything. An **Editor** can edit content and read History and Trash, but cannot restore, delete permanently or manage accounts. Editors also do not see the reCAPTCHA, GHL Integration, Google Sheets, Security or Header & Footer tabs, because they hold keys and sign-in rules.

Add people with a strong password (12+ characters, upper and lower case, a number and a symbol) and give it to them privately. **Reset 2-step** removes someone's authenticator app and passkeys if they lose their phone. You cannot delete yourself or the last account.

## History

Every change made in the admin is listed here, newest first: when (UTC), who, what they did (Created, Updated, Duplicated, Deleted, Restored, Deleted permanently) and which item. For an update, press **changes** to see each field with its value before and after. Edits to a package's itinerary days, gallery and questions, a page's sections, a survey question's answers or an enquiry's notes are shown under the package, page, question or enquiry they belong to. Settings saved together are one entry.

- **Filter** by user, action, item type and dates, or **search** item names, fields and values.
- Entries are added automatically and cannot be edited or removed.
- Passwords, two-step secrets and recovery codes, tokens, secret keys and the Google Sheet address are never stored: they show as "changed (value hidden)".
- Only changes made in the admin are recorded, not enquiries sent from the website or anything changed directly on the server.

### Restoring an earlier version (Admins only)

1. Press **Restore this version** on the entry.
2. Choose the version as it was **before** or **after** that change. The item now is on the left, the version on the right.
3. Untick any field you want to keep as it is now, tick the confirmation and press **Restore this version**.

The restore is listed as its own entry, so it can be undone the same way. It is checked like a normal save. If a picture or a linked record has since been deleted you are warned and it is left empty; if the web address is now used by something else you are asked for a new one.

Can be restored: packages, pages and their sections, survey questions and options, articles, testimonials, staff, partners, FAQs, tour types, destinations, image descriptions and Site settings. Not: enquiries, admin accounts, Security, reCAPTCHA, GHL and Google Sheets settings, replaced image files, or entries made before this feature.

## Trash

Deleted content (not enquiries) waits in **Trash** and is hidden from the website. An Admin can **Restore** it, or **Delete permanently** after entering their password or using a passkey. After 60 days it is removed automatically (this needs the server cron job, see DEPLOYMENT.md).
