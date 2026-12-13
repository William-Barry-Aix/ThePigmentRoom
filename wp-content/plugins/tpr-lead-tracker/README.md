# TPR Lead Tracker

WordPress plugin that captures Amelia Step-by-step booking leads for The Pigment Room before payment. It stores leads in a private table, shows them under **TPR Leads**, exports CSV, and fires a consent-gated Meta Pixel `Lead` event.

Square integration and payment confirmation are **not implemented**. `payment_status` is always `unknown`.

## Installation

1. Copy the `tpr-lead-tracker/` folder to `wp-content/plugins/`, or upload the ZIP in **Plugins > Add New > Upload Plugin**.
2. Activate **TPR Lead Tracker**. Activation creates the `{prefix}tprlt_leads` table and schedules the daily retention job.
3. Open **TPR Leads > Settings** and configure the options below.

Requirements: WordPress 6.0+, PHP 7.4+, Amelia 9.7 (Step-by-step booking).

## Configuration

| Setting | Purpose |
|---|---|
| Consent cookie name / value | Cookie set by the site's CMP when marketing consent is given. **Required.** If empty, consent is never granted and no attribution or Pixel is used. |
| Pause consent check | Temporary debug switch. When on, every visitor is treated as consented (server and client), so attribution, the Pixel and `consent_status = granted` apply without the CMP cookie. Off by default. |
| Meta Pixel ID | 8 to 20 digits. Empty disables the Pixel. |
| Retention (days) | Leads not updated for this many days are deleted daily. Range 30 to 1095, default 365. |
| Delete data on uninstall | Off by default. When on, uninstalling drops the leads table and options. |
| Debug logging | Logs only the event name and outcome, never personal data. |

## Consent

- The server checks consent from the CMP cookie. The client reads the same cookie with the same rule (exact or token match on `,`, `|`, `:`, or whitespace).
- Without consent: no UTM or Meta attribution is stored, no Pixel loads, and the lead is still recorded. Lead capture is not gated by consent, so the CMP and the privacy notice must cover it.
- Attribution is first-touch, stored in `sessionStorage` for 30 days, and cleared when consent is missing.

## Meta Pixel

- Only `Lead` is sent, once per journey, with `eventID` `tprlt-<journey_id>`.
- No `PageView` and no `Purchase` are sent.
- Amelia's own Facebook Pixel integration sends `InitiateCheckout`. Do not enable both `Lead` and a second `InitiateCheckout` source without checking for double counting.
- If the site already defines `window.fbq` (theme or another plugin), the plugin reuses it. Lead then goes to that Pixel, not necessarily the one configured here. Check this on the live site.

## Amelia compatibility

Verified in the Amelia 9.7 Step-by-step bundle (`v3/public/assets/stepForm-*.js`):

- Hooks are called as `window.ameliaActions[name](success, error, data)`. If no handler exists, Amelia calls `success()` itself.
- The plugin registers handlers that chain to any earlier handler and always call `success()`. Otherwise the booking flow stalls.
- `InitiateCheckout` runs after the customer step validates, on the payment step. It sends `checkout_started`.
- `beforeBooking` runs on Confirm. It sends `booking_submitted`, then the journey ends.

**Not verified:** the payload shape. The plugin reads `data.booking.customer` (falling back to `data.customer`), `data.booking.id`, and `data.service`. These paths must be checked in a browser on the live site.

## Data and REST

- Endpoint: `POST /wp-json/tpr/v1/event`.
- Checks in order: `X-WP-Nonce` (403), body size of 8 KB (413), rate limit of 30 requests per 10 minutes per IP hash (429), JSON object (400), field validation (422), consent, then upsert.
- Leads are keyed by `journey_id` only. There is no merge by email, so one customer can have several rows.
- `payment_status` is always `unknown`.
- Exports: CSV, with formula-injection neutralisation (`= + - @`, tab, CR).
- Privacy: registered with WordPress exporter and eraser, matched by email.

## Caching

The nonce is injected into the page. **Exclude the booking page (and anything that serves it) from full-page caching**, or cached pages will return 403 on lead submission.

## Limits

- No Square integration and no payment confirmation.
- No e-mail based de-duplication.
- No browser or live tests have been run. Only the JS syntax check was run (see the validation list below).

## Manual test checklist (live site)

1. Activate the plugin with no PHP errors.
2. Set the consent cookie name and value. Visit with a `utm_source` and `fbclid` in the URL. Check that attribution is stored in `sessionStorage`.
3. Go through the Step-by-step booking form to the payment step. Check that **TPR Leads** shows one row with stage `lead_captured`.
4. Click Confirm. Check that the row moves to `booking_submitted` and the booking still completes.
5. With the Pixel configured and consent given, check Events Manager for one `Lead` with the expected `eventID`. Check that there is no `Purchase`.
6. Without consent, confirm that no attribution is stored and that no Pixel request is made.
7. Export CSV. Open it and check that the BOM and columns are correct.
8. Use the privacy tools to export and erase one e-mail.
9. Deactivate and reactivate. Confirm that the table and data are kept.

## Files

- `tpr-lead-tracker.php`: bootstrap.
- `includes/`: settings, consent, database, Amelia adapter, REST controller, privacy, plugin, admin.
- `assets/js/tprlt-frontend.js`: Amelia hooks, attribution, Pixel.
- `assets/css/tprlt-admin.css`: admin styles.
- `uninstall.php`: optional data removal.

To add another lead source, add an adapter that returns the same normalised array as `TPRLT_Amelia_Adapter::parse()`, and route it through the REST controller.
