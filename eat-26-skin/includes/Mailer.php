<?php

declare(strict_types=1);

namespace Eat26Skin;

interface Mailer
{
    public function send(string $to, string $subject, string $body, string $headers): bool;
}
