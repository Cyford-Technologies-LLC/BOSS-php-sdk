<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * A company's brand profile. Needs crm.company_branding.read / crm.company_branding.write.
 *
 * Fields: slug, brand_display_name, display_name, tagline, logo_url, website_url, contact_email, contact_phone,
 * meta_description, brand_colors, social_links, keywords, competitors, is_public, join_enabled,
 * mission_statement, vision_statement, about_text, services_text, value_proposition, core_values,
 * history_text, target_audience, service_area, team_text, culture_text, faq_text.
 */
final class Branding extends AbstractResource
{
    /** The client's own company (or the configured companyId). Pass company_id or slug to choose another. */
    public function get(array $query = []): array
    {
        return $this->client->call('GET', '/crm/company-branding', $query);
    }

    /** Creates or updates; only the fields you send are written. */
    public function save(array $data): array
    {
        return $this->client->call('PUT', '/crm/company-branding', [], $data);
    }
}
