<?php

declare(strict_types=1);

namespace Eat26Skin\Tests;

use Eat26Skin\AutoFill;
use Eat26Skin\Clock;
use Eat26Skin\MemoryStore;
use Eat26Skin\Schema;
use Eat26Skin\ScratchState;
use Eat26Skin\SubmitHandler;
use PHPUnit\Framework\TestCase;

final class AutoFillTest extends TestCase
{
    public function test_autofill_payload_persists_like_any_other_screening(): void
    {
        $store = new MemoryStore();
        Schema::ensure($store);
        $handler = new SubmitHandler(
            $store,
            new ScratchState(),
            new Clock(new \DateTimeImmutable('2026-09-13T12:00:00-00:00')),
        );

        $payload = AutoFill::payload('eat26', 42);
        $this->assertSame('eat26', $payload['test_type']);
        $this->assertCount(26, $payload['part_b']);
        $this->assertGreaterThanOrEqual(0, $payload['part_a']['inches']);
        $this->assertLessThanOrEqual(11, $payload['part_a']['inches']);

        $result = $handler->handle($payload, '203.0.113.88');
        $this->assertTrue($result['ok']);
        $this->assertCount(1, $store->itemAnswers('eat26'));
        $this->assertCount(1, $store->summaries());
        $this->assertSame('eat26', $store->summaries()[0]['test_type']);
    }
}
