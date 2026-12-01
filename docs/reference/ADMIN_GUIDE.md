# Admin guide

For staff. The admin is at **/admin** on the website (on your own PC: http://127.0.0.1:8000/admin).

## Signing in

Use your email and password. After five wrong tries you must wait a minute. Ask another admin to reset a forgotten password (**Admin users** > Edit).

## Dashboard

Shows enquiries this week, new ones nobody has actioned, the latest ten, and a **Needs attention** list (for example missing email or tracking settings).

## Enquiries

- **Find:** search by name, email, phone or package; filter by status, source and date.
- **Open** one to see what was asked, the survey answers, the consent record, where the visitor came from and whether it reached GoHighLevel.
- **Status:** New, Contacted, Quoted, Won, Lost. Change it as you work so "New" means "nobody has dealt with this".
- **Notes:** add what happened. Notes show who wrote them.
- **Send now / Send again:** retries GoHighLevel.
- **Export CSV:** downloads the filtered list for Excel.
- **Delete:** removes the enquiry and its consent record for good. Only delete when required, such as at the person's request.

Times are shown in UTC.

## Packages

- **Add package**, or **Duplicate** an existing one and change it. A copy starts hidden.
- **Published** controls whether visitors can see it. **Home page** controls whether it appears on the home page.
- The **arrows** change the order within a tour type.
- **Prices:** whole dollars. "Earlier price" is crossed out; only enter a price you really charged.
- **Countdown line:** choose a style and an end date and time. It disappears by itself after that time.
- **Lists** (highlights, overnights, included, not included, card ticks): one item per line.
- **Gallery, itinerary, questions:** use Add, the arrows and Remove, then **Save package**. Every photo needs a description.

## Pages

Pick a page, open a section, change the wording or images and **Save page**.

- **Show this section** hides it without deleting anything. **Position** changes the order.
- In lists (bullets, steps, tiles) use **Add entry**, the arrows and **Remove**.
- A blue note means the block is **shared** by several pages: edit it where the note links.
- **Shared blocks** holds the "how to book" steps, review strip and similar. **Home** holds the survey card wording. **Package page wording** applies to every package.
- **Terms** and **Privacy Policy** are plain text with formatting buttons. `{company}`, `{phone}`, `{email}` and `{address}` fill themselves in from Site settings. Have a lawyer check changes.

The editor cannot add a new section or a new page; ask a developer.

## Survey

The questions in the box at the top of pages.

- Edit a question, choose tiles or a drop-down list, untick **Show** to hide it, or move it with the arrows.
- Open **Options** to add, rename, reorder, hide or delete answers, and pick an icon or your own image.
- A new question stays hidden until you add options and tick **Show**.
- If GoHighLevel is connected, ask a developer to run `php artisan ghl:setup` after adding a question.

## Tour types, destinations, articles, testimonials, staff, partners, FAQs

Each has a list: **Add**, **Edit**, arrows to reorder, **Delete**.

- A tour type's address cannot be changed after it is created. A new tour type also needs a developer to give it a page.
- **Testimonials:** "Shown on" chooses the page. Publish only real reviews, in the guest's words, with their permission.
- **FAQs:** answers are based on the Terms and Conditions; keep both in step.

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
| reCAPTCHA keys | The "I'm not a robot" check. Enter both. The secret cannot be read back |

GoHighLevel is switched on by a developer in the server's `.env` file; this page shows whether it is on and counts failures.

## Admin users

Add people with a password of at least 12 characters and give it to them privately. You cannot delete yourself or the last account.
