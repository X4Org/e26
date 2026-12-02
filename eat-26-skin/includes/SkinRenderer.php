<?php

declare(strict_types=1);

namespace Eat26Skin;

final class SkinRenderer
{
    public static function screening(string $testType): string
    {
        $type = $testType === 'eat40' ? 'eat40' : 'eat26';

        return '<div class="eat26-skin-root" data-test-type="' . htmlspecialchars($type, ENT_QUOTES) . '"></div>';
    }

    public static function permission(string $testType, string $formType, array $posted = [], string $message = ''): string
    {
        $testType = $testType === 'eat40' ? 'eat40' : 'eat26';
        $formType = $formType === 'link' ? 'link' : 'reproduce';
        $name = htmlspecialchars((string) ($posted['your-name'] ?? ''), ENT_QUOTES);
        $email = htmlspecialchars((string) ($posted['your-email'] ?? ''), ENT_QUOTES);
        $org = htmlspecialchars((string) ($posted['organization'] ?? ''), ENT_QUOTES);
        $address = htmlspecialchars((string) ($posted['address'] ?? ''), ENT_QUOTES);
        $city = htmlspecialchars((string) ($posted['city'] ?? ''), ENT_QUOTES);
        $zip = htmlspecialchars((string) ($posted['zip'] ?? ''), ENT_QUOTES);
        $state = (string) ($posted['state'] ?? '');
        $notice = $message !== '' ? '<div class="eat26-skin-notice">' . htmlspecialchars($message, ENT_QUOTES) . '</div>' : '';
        $states = ['AK','AL','AZ','AR','CA','CO','CT','DE','FL','GA','HI','ID','IL','IN','IA','KS','KY','LA','ME','MD','MA','MI','MN','MS','MO','MT','NE','NV','NH','NJ','NM','NY','NC','ND','OH','OK','OR','PA','RI','SC','SD','TN','TX','UT','VT','VA','WA','WV','WI','WY'];
        $options = '';
        foreach ($states as $code) {
            $selected = $state === $code ? ' selected' : '';
            $options .= '<option value="' . $code . '"' . $selected . '>' . $code . '</option>';
        }

        $title = $formType === 'link'
            ? 'Request permission to link to ' . Questions::testName($testType)
            : 'Request permission to reproduce ' . Questions::testName($testType);

        return <<<HTML
<div class="eat26-widget-container eat26-skin-permission">
  <div class="eat26-widget-header">
    <h1 class="eat26-widget-title">{$title}</h1>
    <p class="eat26-widget-subtitle">Copyright permission for the Eating Attitudes Test.</p>
  </div>
  {$notice}
  <form method="post" class="eat26-skin-permission-form">
    <label class="eat26-skin-label">Your Name *
      <input name="your-name" value="{$name}" required>
    </label>
    <label class="eat26-skin-label">Your Email *
      <input name="your-email" type="email" value="{$email}" required>
    </label>
    <label class="eat26-skin-label">Organization Name
      <input name="organization" value="{$org}">
    </label>
    <label class="eat26-skin-label">Address *
      <input name="address" value="{$address}" required>
    </label>
    <label class="eat26-skin-label">City *
      <input name="city" value="{$city}" required>
    </label>
    <label class="eat26-skin-label">State *
      <select name="state">{$options}</select>
    </label>
    <label class="eat26-skin-label">Zip Code *
      <input name="zip" value="{$zip}" required>
    </label>
    <button type="submit" name="submit" value="1" class="eat26-widget-submit">Send</button>
  </form>
</div>
HTML;
    }
}
