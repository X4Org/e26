<?php

declare(strict_types=1);

namespace Eat26Skin;

final class RecordingMailer implements Mailer
{
    /** @var list<array{to: string, subject: string, body: string, headers: string}> */
    public $sent = [];

    public function send(string $to, string $subject, string $body, string $headers): bool
    {
        $this->sent[] = compact('to', 'subject', 'body', 'headers');

        return true;
    }
}
