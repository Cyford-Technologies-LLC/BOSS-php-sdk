<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * BOSS project 43 feature #121. Wraps dynamic/funnels server-side reporting
 * (event()/list()/entries() side - see the JS SDK for the client-side
 * event() equivalent). NOTE: the funnels integration's own AI_CONTEXT.md
 * admits a FunnelEngine.php referenced in its docs does not exist - verified
 * 2026-08-31 that these 4 routes do respond with real data server-side, but
 * treat "does enrollment/stage-advancement actually fire" as unconfirmed
 * beyond that.
 *
 * enroll() and list() are auth "token_or_session"-only (bearer/session, no
 * signed-client credential) - operator-only actions. event() and entries()
 * accept a signed-client credential.
 */
final class Funnels extends AbstractResource
{
    /** @param array $data Required: event ('lead_created'|'page_visit'|'email_click'|'email_open'|'form_submit'|'booking_event'). */
    public function event(array $data): array
    {
        return $this->client->call('POST', '/funnels/event', [], $data);
    }

    /** @param array $data Required: funnel_id and a way to identify the lead. Bearer/session only. */
    public function enroll(array $data): array
    {
        return $this->client->call('POST', '/funnels/enroll', [], $data);
    }

    /** Bearer/session only. */
    public function list(array $query = []): array
    {
        return $this->client->call('GET', '/funnels', $query);
    }

    public function entries(array $query = []): array
    {
        return $this->client->call('GET', '/funnels/entries', $query);
    }

    // ── Feature 222 additions ─────────────────────────────────────────────────

    /**
     * Create a funnel.
     * @param array $data Keys: name (required), trigger_type?, trigger_config?, is_active?, company_id?
     */
    public function create(array $data): array
    {
        return $this->client->call('POST', '/funnels', [], $data);
    }

    /** Get a single funnel (with stages). */
    public function get(int $id): array
    {
        return $this->client->call('GET', "/funnels/{$id}");
    }

    /** Update a funnel. */
    public function update(int $id, array $data): array
    {
        return $this->client->call('PATCH', "/funnels/{$id}", [], $data);
    }

    /** Deactivate (soft-delete) a funnel. */
    public function delete(int $id): array
    {
        return $this->client->call('DELETE', "/funnels/{$id}");
    }

    /** Clone a funnel and its stages. body: name? */
    public function copy(int $id, array $data = []): array
    {
        return $this->client->call('POST', "/funnels/{$id}/copy", [], $data);
    }

    /** Get funnel conversion stats. */
    public function stats(int $id): array
    {
        return $this->client->call('GET', "/funnels/{$id}/stats");
    }

    /** List stages for a funnel. */
    public function listStages(int $funnelId): array
    {
        return $this->client->call('GET', "/funnels/{$funnelId}/stages");
    }

    /** Add a stage. body: name, sort_order?, config? */
    public function addStage(int $funnelId, array $data): array
    {
        return $this->client->call('POST', "/funnels/{$funnelId}/stages", [], $data);
    }

    /** Update a stage. */
    public function updateStage(int $funnelId, int $stageId, array $data): array
    {
        return $this->client->call('PATCH', "/funnels/{$funnelId}/stages/{$stageId}", [], $data);
    }

    /** Remove a stage. */
    public function removeStage(int $funnelId, int $stageId): array
    {
        return $this->client->call('DELETE', "/funnels/{$funnelId}/stages/{$stageId}");
    }

    /** Move an entry to a different stage. body: stage_id */
    public function move(int $entryId, int $stageId): array
    {
        return $this->client->call('POST', "/funnels/entries/{$entryId}/move", [], ['stage_id' => $stageId]);
    }

    /** Drop an entry from a funnel. */
    public function remove(int $entryId): array
    {
        return $this->client->call('DELETE', "/funnels/entries/{$entryId}");
    }

    /** Mark an entry as converted. body: amount?, metadata? */
    public function convert(int $entryId, array $data = []): array
    {
        return $this->client->call('POST', "/funnels/entries/{$entryId}/convert", [], $data);
    }
}
