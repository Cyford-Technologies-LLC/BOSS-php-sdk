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
}
