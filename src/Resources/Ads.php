<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * Ad campaigns of a company (BOSS /ads). Needs ads.read; anything that changes something needs ads.write.
 *
 * Every method takes the company id and works only on that company's ad accounts. Money is in the account
 * currency's smallest unit (cents). New campaigns, ad sets and ads are always paused. activate() and a budget
 * increase are refused unless they fit the spending limits a person set in BOSS; limits cannot be set from here.
 */
final class Ads extends AbstractResource
{
    public function accounts(int $companyId): array
    {
        return $this->read('accounts', $companyId);
    }

    public function campaigns(int $companyId, string $accountId): array
    {
        return $this->read('campaigns', $companyId, ['account_id' => $accountId]);
    }

    public function adSets(int $companyId, string $campaignId): array
    {
        return $this->read('adsets', $companyId, ['campaign_id' => $campaignId]);
    }

    public function ads(int $companyId, string $adSetId): array
    {
        return $this->read('ads', $companyId, ['adset_id' => $adSetId]);
    }

    public function limits(int $companyId): array
    {
        return $this->read('limits', $companyId);
    }

    /** $period: today, yesterday, last_7d, last_30d, this_month, last_month, maximum. $by: total, day, ad. */
    public function insights(int $companyId, string $id, string $period = 'last_7d', string $by = 'total'): array
    {
        return $this->read('insights', $companyId, ['id' => $id, 'period' => $period, 'by' => $by]);
    }

    public function results(int $companyId, string $campaignId): array
    {
        return $this->read('results', $companyId, ['campaign_id' => $campaignId]);
    }

    /** $data: account_id, name, objective, and optionally daily_budget_cents. */
    public function createCampaign(int $companyId, array $data, ?string $idempotencyKey = null): array
    {
        return $this->write('campaigns', $companyId, $data, $idempotencyKey);
    }

    /** $data: account_id, campaign_id, name, optimization_goal, targeting, and optionally daily_budget_cents. */
    public function createAdSet(int $companyId, array $data, ?string $idempotencyKey = null): array
    {
        return $this->write('adsets', $companyId, $data, $idempotencyKey);
    }

    /** $data: account_id, adset_id, name, page_id, link, message, and optionally headline, image_url, call_to_action. */
    public function createAd(int $companyId, array $data, ?string $idempotencyKey = null): array
    {
        return $this->write('ads', $companyId, $data, $idempotencyKey);
    }

    public function pause(int $companyId, string $id, ?string $idempotencyKey = null): array
    {
        return $this->write('pause', $companyId, ['id' => $id], $idempotencyKey);
    }

    public function activate(int $companyId, string $id, ?string $idempotencyKey = null): array
    {
        return $this->write('activate', $companyId, ['id' => $id], $idempotencyKey);
    }

    public function setBudget(int $companyId, string $id, int $dailyBudgetCents, ?string $idempotencyKey = null): array
    {
        return $this->write('budget', $companyId, ['id' => $id, 'daily_budget_cents' => $dailyBudgetCents], $idempotencyKey);
    }

    /** Ties a campaign to a BOSS marketing campaign so results include its /go link; 0 removes the tie. */
    public function linkMarketingCampaign(int $companyId, string $campaignId, int $marketingCampaignId, ?string $idempotencyKey = null): array
    {
        return $this->write('campaigns/link', $companyId, ['campaign_id' => $campaignId, 'marketing_campaign_id' => $marketingCampaignId], $idempotencyKey);
    }

    private function read(string $path, int $companyId, array $query = []): array
    {
        return $this->client->call('GET', "/ads/$path", ['company_id' => $companyId] + $query);
    }

    private function write(string $path, int $companyId, array $data, ?string $idempotencyKey): array
    {
        $options = $idempotencyKey === null ? [] : ['idempotency_key' => $idempotencyKey];
        return $this->client->call('POST', "/ads/$path", [], ['company_id' => $companyId] + $data, $options);
    }
}
