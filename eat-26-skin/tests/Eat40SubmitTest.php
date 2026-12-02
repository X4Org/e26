<?php

declare(strict_types=1);

namespace Eat26Skin\Tests;

use Eat26Skin\AdminQuery;
use Eat26Skin\Clock;
use Eat26Skin\MemoryStore;
use Eat26Skin\Schema;
use Eat26Skin\ScratchState;
use Eat26Skin\SubmitHandler;
use PHPUnit\Framework\TestCase;

final class Eat40SubmitTest extends TestCase
{
    private MemoryStore $store;
    private SubmitHandler $handler;

    protected function setUp(): void
    {
        $this->store = new MemoryStore();
        Schema::ensure($this->store);
        $this->handler = new SubmitHandler(
            $this->store,
            new ScratchState(),
            new Clock(new \DateTimeImmutable('2026-09-13T12:00:00-00:00')),
        );
    }

    public function test_eat40_submit_stores_forty_item_score_and_eat40_summary(): void
    {
        $payload = Fixtures::completeEat40Male();
        $result = $this->handler->handle($payload, '203.0.113.40');

        $this->assertTrue($result['ok']);
        $items = $this->store->itemAnswers('eat40')[0];
        $this->assertSame(1, $items['q1']);
        $this->assertSame(1, $items['q40']);
        $this->assertSame(1, $items['q23']);
        $this->assertArrayNotHasKey('q1', $this->store->itemAnswers('eat26')[0] ?? []);

        $summary = $this->store->summaries()[0];
        $this->assertSame('eat40', $summary['test_type']);
        $this->assertSame(70, $summary['height_inches']);
        $this->assertSame(22.96, $summary['BMI']);
        $this->assertSame(102, $summary['Score']);
        $this->assertSame('pass', $summary['Result']);

        $this->assertSame('EAT-40', $result['interpretation']['test_name']);
        $this->assertSame(30, $result['interpretation']['score_low_cutoff']);
        $this->assertSame(50, $result['interpretation']['score_high_cutoff']);
        $this->assertSame('very_high', $result['interpretation']['score_band']);

        $listed = (new AdminQuery($this->store))->listings('eat40', ['order_by' => 'id']);
        $this->assertSame('eat40', $listed['rows'][0]['test_type']);
        $this->assertSame(102, $listed['rows'][0]['Score']);
        $this->assertSame(1, $listed['rows'][0]['q40']);
        $this->assertStringContainsString('EAT40A', (new AdminQuery($this->store))->csv('eat40', 2026));
    }

    public function test_male_missing_menstrual_item_is_auto_filled_always(): void
    {
        $payload = Fixtures::completeEat40Male();
        $payload['part_b'][22] = null;
        unset($payload['part_b'][22]);

        $result = $this->handler->handle($payload, '203.0.113.40');

        $this->assertTrue($result['ok']);
        $this->assertSame(1, $this->store->itemAnswers('eat40')[0]['q23']);
        $this->assertCount(1, $this->store->summaries());
    }
}
