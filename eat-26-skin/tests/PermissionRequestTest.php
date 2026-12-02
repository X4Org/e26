<?php

declare(strict_types=1);

namespace Eat26Skin\Tests;

use Eat26Skin\AdminQuery;
use Eat26Skin\MemoryStore;
use Eat26Skin\PermissionHandler;
use Eat26Skin\RecordingMailer;
use Eat26Skin\Schema;
use PHPUnit\Framework\TestCase;

final class PermissionRequestTest extends TestCase
{
    private MemoryStore $store;
    private RecordingMailer $mailer;
    private PermissionHandler $handler;

    protected function setUp(): void
    {
        $this->store = new MemoryStore();
        Schema::ensure($this->store);
        $this->mailer = new RecordingMailer();
        $this->handler = new PermissionHandler($this->store, $this->mailer);
    }

    public function test_reproduce_request_stores_row_and_mails_both_parties(): void
    {
        $result = $this->handler->handle('eat26', 'reproduce', [
            'your-name' => 'Ada Lovelace',
            'your-email' => 'ada@example.com',
            'organization' => 'Analytical Engines',
            'address' => '12 Computation Way',
            'city' => 'London',
            'state' => 'OH',
            'zip' => '43560',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertCount(1, $this->store->permissions('id', 'DESC', 0, 20));
        $row = $this->store->permissions('id', 'DESC', 0, 20)[0];
        $this->assertSame('eat26_reproduce', $row['type']);
        $this->assertSame('Ada Lovelace', $row['name']);
        $this->assertSame('ada@example.com', $row['email']);

        $this->assertCount(2, $this->mailer->sent);
        $to = array_column($this->mailer->sent, 'to');
        $this->assertContains('dmgarner@gmail.com', $to);
        $this->assertContains('ada@example.com', $to);
        $this->assertStringContainsString('Garner et al. (1982)', $this->mailer->sent[1]['body']);
        $this->assertStringContainsString('River Centre Clinic', $this->mailer->sent[1]['body']);
        $this->assertStringContainsString('reproduce', $this->mailer->sent[0]['subject']);

        $listed = (new AdminQuery($this->store))->listings('perm', ['order_by' => 'id']);
        $this->assertSame('eat26_reproduce', $listed['rows'][0]['type']);

        $this->assertTrue((new AdminQuery($this->store))->delete('perm', (int) $listed['rows'][0]['id']));
        $this->assertSame([], (new AdminQuery($this->store))->listings('perm', ['order_by' => 'id'])['rows']);
    }

    public function test_link_request_uses_eat40_citation(): void
    {
        $result = $this->handler->handle('eat40', 'link', [
            'your-name' => 'Grace Hopper',
            'your-email' => 'grace@example.com',
            'organization' => 'Navy',
            'address' => '1 Compiler Rd',
            'city' => 'Sylvania',
            'state' => 'OH',
            'zip' => '43560',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertSame('eat40_link', $this->store->permissions('id', 'DESC', 0, 20)[0]['type']);
        $this->assertStringContainsString('Garner, D. M. and Garfinkel', $this->mailer->sent[1]['body']);
        $this->assertStringContainsString('EAT-40', $this->mailer->sent[1]['body']);
    }

    public function test_header_injection_content_is_rejected(): void
    {
        $result = $this->handler->handle('eat26', 'reproduce', [
            'your-name' => "Evil\nContent-Type: text/html",
            'your-email' => 'evil@example.com',
            'organization' => 'X',
            'address' => '1 X St',
            'city' => 'X',
            'state' => 'OH',
            'zip' => '11111',
        ]);

        $this->assertFalse($result['ok']);
        $this->assertSame('header_injection', $result['error']);
        $this->assertSame([], $this->store->permissions('id', 'DESC', 0, 20));
        $this->assertSame([], $this->mailer->sent);
    }
}
