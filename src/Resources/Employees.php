<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * A company's employees (every BOSS admin included). Needs crm.employees.read / crm.employees.write.
 *
 * Fields: id, company_id, name, first_name, last_name, email, phone, job_title, status (active|inactive),
 * role, is_admin, is_owner, external_id, created_at, updated_at.
 *
 * Webhook events: employee.created, employee.updated, employee.deactivated.
 */
final class Employees extends AbstractResource
{
    /** @param array $query status, email, updated_since, page, per_page */
    public function list(array $query = []): array
    {
        return $this->client->call('GET', '/crm/employees', $query);
    }

    public function get(int $id): array
    {
        return $this->client->call('GET', "/crm/employees/{$id}");
    }

    /**
     * The same email in the same company returns the existing employee ("existing" => true).
     *
     * @param array $data name, email, phone, job_title, status, external_id
     */
    public function create(array $data): array
    {
        return $this->client->call('POST', '/crm/employees', [], $data);
    }

    public function update(int $id, array $data): array
    {
        return $this->client->call('PUT', "/crm/employees/{$id}", [], $data);
    }

    /** Marks the employee inactive; the record is kept. */
    public function deactivate(int $id): array
    {
        return $this->client->call('POST', "/crm/employees/{$id}/deactivate");
    }
}
