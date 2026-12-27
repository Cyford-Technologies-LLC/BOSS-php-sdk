<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * BOSS project 43 feature #120. Wraps core/communications - server-triggered
 * email/SMS/push.
 *
 * sendEmail() also accepts a signed-client credential (communications.email.send) locked to
 * a company; it sends only from that company's approved Mailgun sender. The other methods
 * need a bearer_token-configured Client.
 *
 * Template-based send:
 *   sendEmailTemplate(['to' => '...', 'template_id' => 7, 'variables' => ['first_name' => 'Alice']])
 * delegates to POST /communications/email with template_id + variables. The server resolves the
 * template, substitutes {{placeholders}}, and sends from the company's approved sender.
 */
final class Communications extends AbstractResource
{
    public function sendEmail(array $data): array
    {
        return $this->client->call('POST', '/communications/email', [], $data);
    }

    /**
     * Send one email to a single recipient using a saved message template.
     *
     * @param array $data Keys: to (required, email), template_id (required, int),
     *                    variables (key/value map for {{placeholder}} substitution),
     *                    subject (overrides template subject), from_name, lead_id, account_id.
     */
    public function sendEmailTemplate(array $data): array
    {
        return $this->client->call('POST', '/communications/email', [], $data);
    }

    public function sendSms(array $data): array
    {
        return $this->client->call('POST', '/communications/sms', [], $data);
    }

    public function sendPush(array $data): array
    {
        return $this->client->call('POST', '/communications/push', [], $data);
    }

    public function registerDevice(array $data): array
    {
        return $this->client->call('POST', '/communications/devices', [], $data);
    }
}
