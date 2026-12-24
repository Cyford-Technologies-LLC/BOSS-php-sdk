<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * Wraps core/security vault routes: an encrypted store for keys and passwords.
 *
 * SERVER-SIDE ONLY - never call this from code whose output reaches a browser.
 *
 * A signed-client credential needs vault.read / vault.write plus a namespace scope
 * "vault.prefix:<name>", and can only touch keys starting with "<name>/".
 */
final class Vault extends AbstractResource
{
    /** Metadata only; values are never included. */
    public function list(): array
    {
        return $this->client->call('GET', '/vault/secrets');
    }

    /** @return array{key:string,value:string} A missing key throws an ApiException (404 secret_not_found). */
    public function get(string $key): array
    {
        return $this->client->call('GET', $this->path($key));
    }

    /** @param array $options type, label, username, url, notes */
    public function set(string $key, string $value, array $options = []): array
    {
        return $this->client->call('PUT', $this->path($key), [], ['value' => $value] + $options);
    }

    public function delete(string $key): array
    {
        return $this->client->call('DELETE', $this->path($key));
    }

    private function path(string $key): string
    {
        return '/vault/secret/' . implode('/', array_map('rawurlencode', explode('/', $key)));
    }
}
