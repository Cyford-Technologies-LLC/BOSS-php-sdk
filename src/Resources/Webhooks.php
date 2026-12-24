<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * BOSS project 43 feature #115. Wraps core/webhooks - subscribe your server
 * to BOSS events (lead created, payment captured, etc). See also
 * \ZeroAI\Boss\Sdk\WebhookHandler for verifying/parsing the deliveries this
 * receives.
 *
 * A signed-client credential needs webhooks.read / webhooks.write. One locked to a
 * company sees only its company's subscriptions and receives only its company's events.
 */
final class Webhooks extends AbstractResource
{
    public function eventTypes(): array
    {
        return $this->client->call('GET', '/webhooks/events');
    }

    public function list(array $query = []): array
    {
        return $this->client->call('GET', '/webhooks/subscriptions', $query);
    }

    public function create(array $data): array
    {
        return $this->client->call('POST', '/webhooks/subscriptions', [], $data);
    }

    public function get(int $id): array
    {
        return $this->client->call('GET', "/webhooks/subscriptions/{$id}");
    }

    public function update(int $id, array $data): array
    {
        return $this->client->call('PUT', "/webhooks/subscriptions/{$id}", [], $data);
    }

    public function delete(int $id): array
    {
        return $this->client->call('DELETE', "/webhooks/subscriptions/{$id}");
    }

    public function rotateSecret(int $id): array
    {
        return $this->client->call('POST', "/webhooks/subscriptions/{$id}/rotate-secret");
    }

    public function deliveries(array $query = []): array
    {
        return $this->client->call('GET', '/webhooks/deliveries', $query);
    }

    public function retryDelivery(int $id): array
    {
        return $this->client->call('POST', "/webhooks/deliveries/{$id}/retry");
    }
}
