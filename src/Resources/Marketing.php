<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * Marketing campaigns and promo/discount code management.
 *
 * Marketing campaigns are the discount system in BOSS — discount_code,
 * discount_type (percent|fixed|free), discount_value, max_uses etc. all
 * live on a campaign row. Use validatePromo() at checkout and
 * createCampaign() / updateCampaign() to manage them.
 *
 * Routes: /marketing/campaigns (CRUD) + /marketing/promo/validate
 */
final class Marketing extends AbstractResource
{
    /**
     * Validate a promo/discount code. This is the general-purpose promo check
     * (products, services, first-purchase-only codes, etc.) and the one new
     * integrations should call. `Payments::validateDiscount()` hits the same
     * underlying PromoService but only exists for the Stripe one-time
     * payment-intent flow, where the amount is already known and the same
     * promo_code is about to be handed to `createIntent()`.
     *
     * @param array $data Keys: code (required), amount_cents?, product_id?, service_id?,
     *                    service_type?, customer_email?, customer_ref?, is_first_purchase?,
     *                    apply_session? (bool — seeds legacy session for BOSS UI callers)
     */
    public function validatePromo(array $data): array
    {
        return $this->client->call('POST', '/marketing/promo/validate', [], $data);
    }

    /**
     * List marketing campaigns.
     *
     * @param array $query Filters: status, company_id, has_discount (1=only campaigns with a discount code)
     */
    public function campaigns(array $query = []): array
    {
        return $this->client->call('GET', '/marketing/campaigns', $query);
    }

    /** Get a single campaign by id. */
    public function getCampaign(int $id): array
    {
        return $this->client->call('GET', "/marketing/campaigns/{$id}");
    }

    /**
     * Create a marketing campaign.
     *
     * @param array $data Keys: name (required), tracking_code (auto-generated if omitted),
     *                    description?, start_date?, end_date?, budget?, status?, company_id?,
     *                    discount_code?, discount_type (percent|fixed|free|none)?, discount_value?,
     *                    discount_description?, max_uses?, public_title?, min_amount_cents?,
     *                    applies_to?, first_customer_use_only?,
     *                    destination_url? (https only, must be on a domain approved for the company).
     *                    The response includes tracking_url — e.g. https://zeroaiboss.com/go/TC36F088D4.
     *                    Opening that link counts the click and 302-redirects to destination_url with
     *                    UTM params, the discount code and a boss_click ID appended.
     */
    public function createCampaign(array $data): array
    {
        return $this->client->call('POST', '/marketing/campaigns', [], $data);
    }

    /**
     * Update a marketing campaign.
     *
     * @param array $data Any subset of createCampaign fields (name, discount_code, status,
     *                    destination_url, etc.). tracking_url is recomputed and returned.
     */
    public function updateCampaign(int $id, array $data): array
    {
        return $this->client->call('PATCH', "/marketing/campaigns/{$id}", [], $data);
    }

    /** Deactivate (soft-delete) a campaign. Sets status to inactive. */
    public function deleteCampaign(int $id): array
    {
        return $this->client->call('DELETE', "/marketing/campaigns/{$id}");
    }

    // ── Message templates ─────────────────────────────────────────────────────

    /**
     * List message templates.
     *
     * @param array $query Filters: channel (email|sms), status (default: active; pass 'all' for all),
     *                     company_id.
     */
    public function listTemplates(array $query = []): array
    {
        return $this->client->call('GET', '/marketing/templates', $query);
    }

    /** Get a single message template by id. */
    public function getTemplate(int $id): array
    {
        return $this->client->call('GET', "/marketing/templates/{$id}");
    }

    /**
     * Create a message template.
     *
     * @param array $data Keys: name (required), channel (email|sms, default email),
     *                    subject?, html_body?, text_body?,
     *                    variables? (string[] — auto-detected from body if omitted),
     *                    status (active|draft|archived), company_id?.
     */
    public function createTemplate(array $data): array
    {
        return $this->client->call('POST', '/marketing/templates', [], $data);
    }

    /**
     * Update a message template.
     *
     * @param array $data Any subset of createTemplate fields.
     */
    public function updateTemplate(int $id, array $data): array
    {
        return $this->client->call('PATCH', "/marketing/templates/{$id}", [], $data);
    }

    /** Archive (soft-delete) a message template. Sets status to archived. */
    public function deleteTemplate(int $id): array
    {
        return $this->client->call('DELETE', "/marketing/templates/{$id}");
    }

    /**
     * Render a template with sample values and return the filled subject, html_body, and text_body.
     * No email is sent.
     *
     * @param array $data Keys: sample_values (key/value map for {{placeholder}} substitution).
     */
    public function previewTemplate(int $id, array $data = []): array
    {
        return $this->client->call('POST', "/marketing/templates/{$id}/preview", [], $data);
    }

    /**
     * Send one test email to a given address using a template with sample values filled in.
     * Requires marketing.send scope.
     *
     * @param array $data Keys: test_email (required), sample_values (key/value map).
     */
    public function testTemplate(int $id, array $data): array
    {
        return $this->client->call('POST', "/marketing/templates/{$id}/test", [], $data);
    }

    // ── Email campaigns ───────────────────────────────────────────────────────

    /**
     * List email campaigns.
     *
     * @param array $query Filters: status, marketing_campaign_id, company_id.
     */
    public function listEmailCampaigns(array $query = []): array
    {
        return $this->client->call('GET', '/marketing/email-campaigns', $query);
    }

    /** Get a single email campaign by id. */
    public function getEmailCampaign(int $id): array
    {
        return $this->client->call('GET', "/marketing/email-campaigns/{$id}");
    }

    /**
     * Return the number of people this campaign will reach, before anything is sent.
     *
     * Response: {email_campaign_id, audience, recipient_count, sample[]}
     */
    public function getEmailCampaignRecipients(int $id): array
    {
        return $this->client->call('GET', "/marketing/email-campaigns/{$id}/recipients");
    }

    /**
     * Create an email campaign.
     *
     * @param array $data Keys: name (required), template_id (required, int),
     *                    postal_address (required — CAN-SPAM physical address),
     *                    marketing_campaign_id? (attaches BOSS tracking link + discount code),
     *                    subject? (overrides template subject), from_name?, reply_to?,
     *                    scheduled_at? (ISO 8601 — set status to scheduled),
     *                    Audience (pick one):
     *                      audience: "all"       — every lead not unsubscribed/bounced (default)
     *                      audience: "consented" — only leads with marketing_consent=1 (opted in)
     *                      lead_ids: [1,2,3]     — specific leads by id (skips only unsubscribed)
     *                      emails: ["a@b.com"]   — explicit addresses (bypasses leads table)
     *                    company_id?.
     */
    public function createEmailCampaign(array $data): array
    {
        return $this->client->call('POST', '/marketing/email-campaigns', [], $data);
    }

    /**
     * Update an email campaign. Only draft, scheduled, or paused campaigns can be updated.
     *
     * @param array $data Any subset of createEmailCampaign fields, including audience / lead_ids / emails.
     */
    public function updateEmailCampaign(int $id, array $data): array
    {
        return $this->client->call('PATCH', "/marketing/email-campaigns/{$id}", [], $data);
    }

    /**
     * Delete an email campaign. Only draft or paused campaigns can be deleted.
     *
     * @param int $id Campaign ID.
     */
    public function deleteEmailCampaign(int $id): array
    {
        return $this->client->call('DELETE', "/marketing/email-campaigns/{$id}");
    }

    /**
     * Send or schedule an email campaign.
     *
     * Omit scheduled_at (or pass null) to send immediately.
     * Pass scheduled_at (ISO 8601 future time) to schedule.
     * When sending, {{unsubscribe_url}} and {{postal_address}} are auto-injected;
     * the campaign's linked marketing_campaign supplies {{discount_code}} and {{tracking_url}}.
     * Only draft, scheduled, or paused campaigns can be sent.
     *
     * @param array $data Keys: scheduled_at? (ISO 8601 future time to schedule instead of send now).
     */
    public function sendEmailCampaign(int $id, array $data = []): array
    {
        return $this->client->call('POST', "/marketing/email-campaigns/{$id}/send", [], $data);
    }

    /**
     * Get delivery results for an email campaign.
     *
     * Returns: sent, failed, delivered, opened, clicked, bounced, unsubscribed,
     *          complained, total_recipients, status, failures (per-recipient errors).
     * Note: delivered/opened/clicked/bounced/unsubscribed are populated by Mailgun
     *       webhooks and may lag a few seconds behind a live send.
     */
    public function getEmailCampaignResults(int $id): array
    {
        return $this->client->call('GET', "/marketing/email-campaigns/{$id}/results");
    }

    /**
     * Reject a campaign waiting for owner approval (pending_approval → draft).
     * The SDK is allowed to reject — but not approve — campaigns.
     * Approvals are CRM session-only (owner must approve in the CRM UI).
     *
     * @param string $rejectedBy Display name of the rejector (default 'owner').
     * @return array{email_campaign:array}
     */
    public function rejectEmailCampaign(int $id, string $rejectedBy = 'owner'): array
    {
        return $this->client->call('POST', "/marketing/email-campaigns/{$id}/reject", [], ['rejected_by' => $rejectedBy]);
    }

    // ── Test groups ──────────────────────────────────────────────────────────

    /**
     * List all test groups.
     *
     * @return array{test_groups:array,count:int}
     */
    public function listTestGroups(array $query = []): array
    {
        return $this->client->call('GET', '/marketing/test-groups', $query);
    }

    /**
     * Create a test group.
     *
     * @param array $data Keys: name (required), emails? (array or comma-separated string)
     * @return array{test_group:array}
     */
    public function createTestGroup(array $data): array
    {
        return $this->client->call('POST', '/marketing/test-groups', [], $data);
    }

    /** Get a single test group by id. */
    public function getTestGroup(int $id): array
    {
        return $this->client->call('GET', "/marketing/test-groups/{$id}");
    }

    /**
     * Add one or more emails to a test group.
     *
     * @param string|string[] $emails Single address, array, or comma-separated string.
     * @return array{test_group:array,added:int}
     */
    public function addTestGroupMembers(int $id, string|array $emails): array
    {
        return $this->client->call('POST', "/marketing/test-groups/{$id}/members", [], ['emails' => $emails]);
    }

    /**
     * Remove a single email from a test group.
     *
     * @return array{test_group:array,removed:int}
     */
    public function removeTestGroupMember(int $id, string $email): array
    {
        return $this->client->call('DELETE', "/marketing/test-groups/{$id}/members", [], ['email' => $email]);
    }

    /**
     * Delete a test group entirely.
     *
     * @return array{deleted:bool,id:int}
     */
    public function deleteTestGroup(int $id): array
    {
        return $this->client->call('DELETE', "/marketing/test-groups/{$id}");
    }

    // ── Campaign click analytics ───────────────────────────────────────────────

    /**
     * Return clicks, leads and conversions grouped by source and/or post for a campaign.
     *
     * @param array $query Keys: group_by ("source" | "post" | "source,post", default "source"),
     *                     limit (max rows, default 50, max 200).
     */
    public function getCampaignClicks(int $id, array $query = []): array
    {
        return $this->client->call('GET', "/marketing/campaigns/{$id}/clicks", $query);
    }

    /**
     * Build a campaign tracking link with optional add-on parameters.
     *
     * Fetches the campaign's tracking_url from the API, then appends the provided
     * parameters: source/s → utm_source, post → utm_content, medium → utm_medium,
     * term → utm_term, coupon → coupon, plus any x_* parameters.
     *
     * @param int   $id     Marketing campaign id.
     * @param array $params Supported: source, s, post, medium, term, coupon, plus x_* keys.
     * @return string       The finished link, e.g. https://zeroaiboss.com/go/TC36F088D4?source=fb&post=jan-5
     * @throws \ZeroAI\Boss\Sdk\Exceptions\ApiException if the campaign does not exist.
     */
    public function campaignLink(int $id, array $params = []): string
    {
        $campaign     = $this->getCampaign($id);
        $trackingUrl  = (string)(($campaign['campaign'] ?? $campaign)['tracking_url'] ?? '');
        if ($trackingUrl === '') {
            return '';
        }

        // Allowed pass-through keys (sanitized to [a-zA-Z0-9_-])
        $allowed = ['source', 's', 'post', 'medium', 'term', 'coupon'];
        $query   = [];
        foreach ($params as $k => $v) {
            $k = (string)$k;
            $v = preg_replace('/[^a-zA-Z0-9_-]/', '', substr((string)$v, 0, 40)) ?? '';
            if ($v === '') {
                continue;
            }
            if (in_array($k, $allowed, true) || strncmp($k, 'x_', 2) === 0) {
                $query[$k] = $v;
            }
        }

        if ($query === []) {
            return $trackingUrl;
        }
        $sep = str_contains($trackingUrl, '?') ? '&' : '?';
        return $trackingUrl . $sep . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
    }
}
