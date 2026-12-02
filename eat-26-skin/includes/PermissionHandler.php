<?php

declare(strict_types=1);

namespace Eat26Skin;

final class PermissionHandler
{
    public const COPYRIGHT_EMAIL = 'dmgarner@gmail.com';

    /** @var Store */
    private $store;

    /** @var Mailer */
    private $mailer;

    public function __construct(Store $store, Mailer $mailer)
    {
        $this->store = $store;
        $this->mailer = $mailer;
    }

    public function handle(string $testType, string $formType, array $post): array
    {
        $testType = $testType === 'eat40' ? 'eat40' : 'eat26';
        $formType = $formType === 'link' ? 'link' : 'reproduce';

        foreach ($post as $value) {
            if (is_string($value) && stripos($value, 'Content-Type:') !== false) {
                return ['ok' => false, 'error' => 'header_injection'];
            }
        }

        foreach (['your-name', 'address', 'city', 'zip', 'state', 'your-email'] as $field) {
            if (!isset($post[$field]) || trim((string) $post[$field]) === '') {
                return ['ok' => false, 'error' => 'required', 'missing' => [$field]];
            }
        }

        $this->store->insertPermission([
            'type' => $testType . '_' . $formType,
            'salutation' => '',
            'name' => (string) $post['your-name'],
            'organization' => (string) ($post['organization'] ?? ''),
            'position' => '',
            'address' => (string) $post['address'],
            'city' => (string) $post['city'],
            'state' => (string) $post['state'],
            'zipcode' => (string) $post['zip'],
            'phone' => '',
            'email' => (string) $post['your-email'],
            'reference' => '',
            'comments' => '',
        ]);

        $number = $testType === 'eat40' ? '40' : '26';
        $citation = Questions::permissionCitation($testType);
        $headers = 'From: Eat-26 Auto Responder <donotreply@eat-26.com>';
        $name = (string) $post['your-name'];
        $email = (string) $post['your-email'];
        $org = (string) ($post['organization'] ?? '');

        $holderBody = $name . ' <' . $email . '> ' . $org . "\n"
            . $post['address'] . ' ' . $post['city'] . ', ' . $post['state'] . "\n"
            . $post['zip'] . "\n\n"
            . $name . ' has requested permission to ' . $formType . ' the ' . $testType
            . '.  An auto-response will be sent the shortly to the following email address: <' . $email . '>';

        $this->mailer->send(
            self::COPYRIGHT_EMAIL,
            'Permission to ' . $formType . ' ' . $testType,
            $holderBody,
            $headers
        );

        $requesterBody = "Hello,\n\n"
            . 'Thank you for your request for permission to reproduce and use the EAT-' . $number . '.  '
            . "The EAT-" . $number . " is protected under copyright; however, all fees and royalties have been waived because it has been our wish for others to have free access to the test.\n\n"
            . 'Please consider this e-mail as granting you permission to reproduce the test for the purpose suggested in your request if the EAT-' . $number . ' is cited properly.  The correct citation is: "The EAT-' . $number . ' has been reproduced with permission. ' . $citation . "\"\n\n"
            . "You can download a copy of the scoring instructions and the test on the homepage of the EAT-26 website. If you use the written version of the test, it is recommended that you provide respondents with the link to the EAT-26 website (www.eat-26.com) so that they can learn more about the test.\n\n"
            . "Again, thank you for requesting permission to reproduce and use the EAT-" . $number . ".  If you intend on publishing your work, please send me your results so that they can be included in a research database being developed on the EAT-26 website (www.eat-26.com).\n\n"
            . "Best wishes,\n\n"
            . "David M. Garner, Ph.D.\n"
            . "EAT Copyright Holder\n"
            . "President & CEO\n"
            . "River Centre Clinic\n"
            . "5465 Main Street\n"
            . "Sylvania, OH 43560\n"
            . "dmgarner@gmail.com\n";

        $this->mailer->send(
            $email,
            'Permission to ' . $formType . ' ' . $testType,
            $requesterBody,
            $headers
        );

        return ['ok' => true];
    }
}
