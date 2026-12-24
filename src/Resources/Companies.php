<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * Companies. Needs tenant.read / tenant.write. A client locked to a company sees and changes only that one,
 * cannot create companies, and cannot change status or parent_company_id.
 *
 * Fields: id, name, slug, logo, website, phone, email, street, street2, city, state, zip, country, address,
 * industry, size, founded_year, description, about, ein, business_id, linkedin, social_media, status.
 */
final class Companies extends AbstractResource
{
    public function list(array $query = []): array
    {
        return $this->client->call('GET', '/tenant/companies', $query);
    }

    public function get(int $id): array
    {
        return $this->client->call('GET', "/tenant/companies/{$id}");
    }

    public function create(array $data): array
    {
        return $this->client->call('POST', '/tenant/companies', [], $data);
    }

    public function update(int $id, array $data): array
    {
        return $this->client->call('PATCH', "/tenant/companies/{$id}", [], $data);
    }
}
