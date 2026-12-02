<?php

declare(strict_types=1);

namespace Eat26Skin\Tests;

use Eat26Skin\SkinRenderer;
use PHPUnit\Framework\TestCase;

final class PluginIdentityTest extends TestCase
{
    public function test_plugin_header_is_named_eat_26_skin(): void
    {
        $root = dirname(__DIR__);
        $header = (string) file_get_contents($root . '/eat-26-skin.php');
        $this->assertStringContainsString('Plugin Name: eat-26-skin', $header);
        $this->assertStringContainsString('Requires PHP: 7.2', $header);
        $this->assertStringNotContainsString('Plugin Name: EAT 26 / EAT 40 Test Generator', $header);
        $this->assertStringNotContainsString('Requires PHP: 8.1', $header);

        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/includes'));
        $blob = $header;
        foreach ($iterator as $file) {
            if ($file->isFile() && substr($file->getFilename(), -4) === '.php') {
                $blob .= (string) file_get_contents($file->getPathname());
            }
        }
        $this->assertStringNotContainsString('mysql_connect', $blob);
        $this->assertStringNotContainsString('EAT_Test_Results', $blob);
        $this->assertStringNotContainsString('readonly', $blob);
        $this->assertStringNotContainsString('str_starts_with', $blob);
        $this->assertStringNotContainsString('array_is_list', $blob);
    }

    public function test_screening_markup_does_not_call_hosted_app(): void
    {
        $html = SkinRenderer::screening('eat26');
        $this->assertStringContainsString('data-test-type="eat26"', $html);
        $this->assertStringNotContainsString('recoveredspace', $html);
        $this->assertStringNotContainsString('submit-assessment', $html);
        $this->assertStringNotContainsString('testTakerRole', $html);
        $this->assertStringNotContainsString('type="email"', $html);
    }
}
