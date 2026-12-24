<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * Email campaigns and transactional messages via the BOSS API v2.
 *
 * Uses:
 *   $boss->emails()->listCampaigns()
 *   $boss->emails()->send(['to' => '...', 'subject' => '...', 'body' => '...'])
 */
final class Emails extends AbstractResource
{
    // -------------------------------------------------------------------------
    // Campaign CRUD
    // -------------------------------------------------------------------------

    /**
     * List email campaigns for the configured company.
     *
     * @param array $params Optional filters: status, limit
     */
    public function listCampaigns(array $params = []): array
    {
        return $this->client->call('GET', '/email/campaigns', $params);
    }

    /**
     * Create a new campaign (initially in draft status).
     *
     * @param array $data name, subject, body (HTML), target_type, scheduled_at, frequency, config_id
     */
    public function createCampaign(array $data): array
    {
        return $this->client->call('POST', '/email/campaigns', [], $data);
    }

    /**
     * Get a campaign by ID.
     */
    public function getCampaign(int $id): array
    {
        return $this->client->call('GET', "/email/campaigns/{$id}");
    }

    /**
     * Update a campaign. Only the fields you pass are changed.
     *
     * @param array $data Any updatable campaign fields: name, subject, body, target_type, scheduled_at, frequency, config_id, status
     */
    public function updateCampaign(int $id, array $data): array
    {
        return $this->client->call('PUT', "/email/campaigns/{$id}", [], $data);
    }

    /**
     * Delete a campaign (only draft or paused campaigns may be deleted).
     */
    public function deleteCampaign(int $id): array
    {
        return $this->client->call('DELETE', "/email/campaigns/{$id}");
    }

    // -------------------------------------------------------------------------
    // Send
    // -------------------------------------------------------------------------

    /**
     * Trigger delivery of a campaign. Enqueues it for the queue worker.
     */
    public function sendCampaign(int $id): array
    {
        return $this->client->call('POST', "/email/campaigns/{$id}/send");
    }

    /**
     * Send a single transactional email immediately.
     *
     * @param array $data to (required), subject (required), body HTML (required), from (optional)
     */
    public function send(array $data): array
    {
        return $this->client->call('POST', '/email/send', [], $data);
    }

    // -------------------------------------------------------------------------
    // Logs / messages
    // -------------------------------------------------------------------------

    /**
     * Get delivery log entries for a specific campaign.
     *
     * @param array $params Optional: status, limit
     */
    public function getCampaignLogs(int $id, array $params = []): array
    {
        return $this->client->call('GET', "/email/campaigns/{$id}/logs", $params);
    }

    /**
     * List all email messages (log entries) for the company.
     *
     * @param array $params Optional: recipient, campaign_id, status, limit
     */
    public function listMessages(array $params = []): array
    {
        return $this->client->call('GET', '/email/messages', $params);
    }
}
