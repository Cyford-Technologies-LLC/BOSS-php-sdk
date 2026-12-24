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
 */
final class Communications extends AbstractResource
{
    public function sendEmail(array $data): array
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
