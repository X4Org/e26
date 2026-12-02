<?php

declare(strict_types=1);

namespace Eat26Skin;

final class WpMailer implements Mailer
{
    public function send(string $to, string $subject, string $body, string $headers): bool
    {
        if (!function_exists('wp_mail')) {
            return false;
        }

        return (bool) wp_mail($to, $subject, $body, $headers);
    }
}
