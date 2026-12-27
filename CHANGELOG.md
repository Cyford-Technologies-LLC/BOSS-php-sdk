# Changelog

All notable changes to the BOSS PHP SDK. Format loosely follows Keep a Changelog.
Compatibility matrix: SDK version → minimum BOSS API version.

## [0.5.0] - 2026-12-27

### Added
- `Leads::list()` / `Contacts::list()` now document `company_id:"all"` and
  `company_ids:[..]` for cross-company lead/contact queries. Requires
  `cross_company_leads` enabled on the SDK client (tenant admin setting).
  Response now includes `per_page`, `page`, `total`, `pages` pagination metadata.
- `Marketing::getCampaignClicks()` — clicks, leads and conversions grouped by
  `source` and/or `post` for a campaign.
  (`GET /marketing/campaigns/{id}/clicks?group_by=source,post`)
- `Marketing::campaignLink($id, $params)` — builds a tracking URL with optional
  add-on parameters: `source`/`s`, `post`, `medium`, `term`, `coupon`, plus any
  `x_*` keys. Returns the finished link.
- Email campaigns: `audience:"all_companies"` and `company_ids:[..]` audience
  options (require `cross_company_leads`). `emails:[..]` items may now be objects
  `{email, name, business, external_id}` for per-address metadata (lead created
  on first click, not at send time).
- Per-recipient tracking URLs: each email gets a unique `/go/{code}?r={token}` link.
  Clicking it creates or updates the lead and records click attribution.

### Changed
- `/go/` link handler: tracking code is now extracted from the URL path, so a
  `?code=COUPON` query string never shadows the BOSS tracking code (bug fix).
- `/go/` accepts: `source`/`s`, `coupon`, `post`, `medium`, `term`, UTM params,
  and `x_*` params. `source` → `utm_source`, `post` → `utm_content`. Params are
  saved with the click.
- `GET /marketing/templates` now returns active + draft templates by default
  (previously active-only). Pass `status=archived` or `status=all` to adjust.

### Fixed
- Bug 544: `payment.completed` with `metadata.marketing_campaign_id` now
  increments `conversions` on the campaign. Full refund via `payment.refunded`
  decrements `conversions` back to zero (partial refund is not rolled back).
- Audience `"all"` for email campaigns no longer requires `marketing_consent=1`
  (was broken for existing tenants because the column defaults to 0).

## [0.4.1] - 2026-12-27

### Added
- `Marketing::getEmailCampaignRecipients` — count recipients before sending
  (was missing from the v0.4.0 tag).

### Changed
- `createEmailCampaign` / `updateEmailCampaign`: added `audience: "consented"` as a
  valid audience value. `"all"` now means every lead not unsubscribed/bounced;
  `"consented"` selects only leads with `marketing_consent=1`.

## [0.4.0] - 2026-12-27

### Added
- `Marketing::listTemplates/getTemplate/createTemplate/updateTemplate/deleteTemplate` —
  CRUD for `message_templates` (channel: email or SMS). Variables such as `{{first_name}}`
  are auto-detected from the template body.
- `Marketing::previewTemplate` — render a template with sample values; no email is sent.
- `Marketing::testTemplate` — send one test email to a given address
  (scope: `marketing.send`).
- `Marketing::listEmailCampaigns/getEmailCampaign/createEmailCampaign/updateEmailCampaign` —
  email campaign CRUD. Attach a `template_id` and optionally a `marketing_campaign_id`
  (auto-injects the BOSS tracking link, discount code, and UTM params).
  Audience selection: `audience:"all"`, `lead_ids:[..]`, or `emails:[..]`.
- `Marketing::getEmailCampaignRecipients` — count recipients before sending.
- `Marketing::sendEmailCampaign` — send now or schedule (ISO 8601 `scheduled_at`).
  Sends only to `marketing_consent=1` leads; `{{unsubscribe_url}}` and
  `{{postal_address}}` auto-injected; `mailgun_optouts` checked before send.
- `Marketing::getEmailCampaignResults` — delivery metrics: sent, delivered, opened,
  clicked, bounced, unsubscribed, complained, plus per-recipient failure reasons.
- `Communications::sendEmailTemplate` — convenience alias for `sendEmail` that
  makes `template_id` + `variables` intent explicit.
- New scopes: `marketing.templates.read`, `marketing.templates.write`, `marketing.send`.

### Fixed
- Bug 543 follow-up: `Marketing::validatePromo()` and `Payments::validateDiscount()`
  now cross-reference each other in their docblocks.

## [0.2.8] - 2026-12-24

### Added
- `Vault` resource (`vault()->list/get/set/delete`). Server-side only.
- `Companies` (`companies()->list/get/create/update`) and `Branding` (`branding()->get/save`) resources.
- `Employees` resource (`employees()->list/get/create/update/deactivate`).
- `EmployeeSignIn` resource (`employeeSignIn()->start/exchange`) - "Sign in with BOSS" with PKCE.

### Changed
- With a BOSS server that includes feature 228 part 1, a signed-client credential can call
  the vault, webhooks and `communications()->sendEmail()` routes.

## [0.2.6] - 2026-09-05

### Added
- `Products::setChannel()` - `PUT /inventory/products/{id}/channels/{channel}`.
  Per-platform product visibility (BOSS project 44): the same shared
  inventory_products row can be pushed to multiple sales channels
  (OpenCart, WooCommerce, Shopify, ...) while restricting specific
  products to a subset of them. `Products::import()`'s per-record
  `visible` bool (opencart/woocommerce schemas) sets this same thing at
  import time; a product with no channel row is visible everywhere by
  default, so this is purely additive/opt-out.

## [0.2.5] - 2026-09-05

### Added
- `Financial` resource - `createInvoice()`/`listInvoices()`/`getInvoice()`/
  `updateInvoice()` (amount adjustment and status transitions; `status:
  'paid'` posts the Accounting ledger + fires the Funnels event),
  `createQuote()`/`listQuotes()`/`getQuote()`/`convertQuoteToInvoice()`
  (idempotent, 409 if already converted), `listSales()`, `listPayouts()`.
  This is the generic mechanism any tenant plugs their site/app's sales
  flow into the platform's Accounting ledger with - not internal-only,
  despite an earlier note on `Payments.php` (written before BOSS #537
  existed) suggesting otherwise for all of `dynamic/financial`. Corrected
  that docblock accordingly.

## [0.2.4] - 2026-09-03

### Fixed
- `Media::uploadFile()` (added in 0.2.3) sent the file as base64 inside a
  normal JSON call() body - the server hard-caps every v2 JSON body at 1MB,
  so this could only ever handle files under ~750KB, useless for the
  video-upload use case it was built for. Replaced with
  `Client::callMultipart()`, a real multipart/form-data POST to a dedicated
  endpoint (`/api/v2_media_upload.php`) that lives outside the normal v2
  route dispatch specifically because that dispatch refuses multipart
  bodies outright. `uploadFile()`'s own signature is unchanged.

## [0.2.3] - 2026-09-03

### Added
- `Media::listFolders()` - folder tree with per-folder file counts, for
  rendering a picker sidebar identical to the CRM's own media picker.
- `Media::uploadFile()` - upload a local file into the org's Media Manager
  library. Reads and base64-encodes the file itself (the v2 API has no
  multipart support, only JSON).

## [0.2.2] - 2026-09-02

### Added
- `Stripe` resource (`getConfig()`/`saveConfig()`) - lets an integrator
  connect their Stripe account (mode, account id, publishable/secret keys,
  webhook secret) directly through the SDK, without a CRM session login.
  Secrets are vaulted server-side and never echoed back.
- `Media::listFiles()`/`getFile()` - read-only access to the org's Media
  Manager library (previously `Media` only covered generating new
  images/avatars via Replicate). Never exposes the server-local file path,
  only `public_url`.

## [Unreleased]

### Added
- `customers()` resource. The leads v2 API (both `/crm/leads` and
  `/leads/{id}`) was expanded to accept and filter on `type` instead of
  BOSS building a separate customer API - see the leads/customers handler
  commit on 2026-08-29. `Customers::create()`/`list()` force `type=customer`
  regardless of caller input; `get()`/`update()`/`delete()` require
  `bearer_token` config, same restriction as `Leads`.
- `Leads::convertToCustomer()`.

### Changed
- `POST /crm/leads` now requires `type` explicitly - no server-side default
  on that route as of 2026-08-29 (an external/API caller must say what it
  means; only the internal `/leads` route still defaults to `lead`).
  `Leads::create()` now forces `type=lead` itself, same as
  `Customers::create()` forces `customer`, so this is invisible to an SDK
  consumer - only a direct `call('POST', '/crm/leads', ...)` caller needs
  to pass it.

### Removed
- `Customers::convertToLead()`. Conversion is one-way only - "a customer is
  a customer forever" (user direction, 2026-08-29). The server rejects a
  customer->lead transition with 422 `customer_conversion_not_allowed`, so
  this method would only ever fail.

### Fixed
- The "confirmed hard gap" below no longer applies - kept for history.
- `Leads::create()` and `Customers::create()` now return the created record
  directly with both object and array access, so documented examples like
  `$lead->id` expose the inserted record ID instead of reading as missing.

## [0.1.0] - 2026-08-29 (unreleased, not yet tagged/published)

Initial scaffold. Minimum API: v2 (current).

### Added
- `Client` - config resolution, signed-client HMAC + bearer auth, automatic
  `Idempotency-Key` on writes, retry with backoff on transport errors and
  429s, typed exception mapping, debug logging with credential redaction,
  and the `call()` escape hatch for any route not yet wrapped.
- Resources: `leads()`, `contacts()`, `visitors()`, `errors()`.
- `WebhookHandler` for verifying and dispatching inbound BOSS webhook
  deliveries.
- `MockHttpClient` for consumers to unit-test their own integration without
  hitting real BOSS infrastructure.
- `Import\DbConnectionImporter` - onboarding-import connector tier 1 (project
  43 decision #27): takes a business's own already-live PDO connection
  in-process, introspects columns, samples rows with sensitive columns
  (passwords, card numbers, SSNs, etc.) auto-redacted, and executes an
  already-approved column mapping in batches with per-row failure tracking.
  Field-mapping UI (manual, then AI-assisted) is separate work (tasks
  515/516) built on top of this.

### Known gaps (tracked on BOSS project 43)
- **No `customers()` resource.** As of this release there is no v2 API path
  that can create, read, update, or delete a `type='customer'` leads row —
  `/crm/leads` never writes `type` on create, and `/leads/{id}` hard-filters
  to `type='lead' OR type IS NULL`. Needs a server-side fix before this SDK
  can expose customers as their own concept.
- **`Leads::get()`/`update()`/`delete()` require `bearer_token` config** —
  they call `/leads/{id}`, which only accepts bearer/session auth, not a
  signed-client credential. `create()`/`list()` use `/crm/leads` instead,
  which accepts either.
- **No bulk-import route.** `Leads::bulkImport()` is intentionally not
  implemented rather than pointing at a route that doesn't exist yet.
