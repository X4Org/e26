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

final class AdminConsoleTest extends TestCase
{
    private MemoryStore $store;
    private SubmitHandler $handler;
    private AdminQuery $admin;

    protected function setUp(): void
    {
        $this->store = new MemoryStore();
        Schema::ensure($this->store);
        $this->handler = new SubmitHandler(
            $this->store,
            new ScratchState(),
            new Clock(new \DateTimeImmutable('2026-09-13T12:00:00-00:00')),
        );
        $this->admin = new AdminQuery($this->store);
    }

    public function test_listing_sees_summary_and_item_answers_from_submit(): void
    {
        $this->handler->handle(Fixtures::completeEat26(), '203.0.113.10');

        $page = $this->admin->listings('eat26', ['order_by' => 'id', 'page' => 0]);
        $this->assertCount(1, $page['rows']);
        $row = $page['rows'][0];
        $this->assertSame('TEST01', $row['sample_code']);
        $this->assertSame(78, $row['Score']);
        $this->assertSame(1, $row['q1']);
        $this->assertSame(6, $row['q26']);
        $this->assertSame(1, $row['qe']);
        $this->assertFalse($page['has_next']);
        $this->assertFalse($page['has_prev']);
    }

    public function test_listing_pages_twenty_and_sorts_whitelisted_columns(): void
    {
        for ($i = 0; $i < 21; $i++) {
            $payload = Fixtures::passingEat26();
            $payload['part_a']['sample_code'] = sprintf('S%02d', $i);
            $payload['part_a']['current_weight'] = 100 + $i;
            $this->handler->handle($payload, '203.0.113.10');
        }

        $first = $this->admin->listings('eat26', ['order_by' => 'id', 'page' => 0]);
        $this->assertCount(20, $first['rows']);
        $this->assertTrue($first['has_next']);
        $this->assertFalse($first['has_prev']);

        $second = $this->admin->listings('eat26', ['order_by' => 'id', 'page' => 1]);
        $this->assertCount(1, $second['rows']);
        $this->assertTrue($second['has_prev']);
        $this->assertFalse($second['has_next']);

        $byScore = $this->admin->listings('eat26', ['order_by' => 'Score; DROP TABLE eat_test_results', 'page' => 0]);
        $this->assertCount(20, $byScore['rows']);
        $this->assertSame([], $this->store->droppedTables());
    }

    public function test_year_filtered_csv_contains_listing_fields(): void
    {
        $this->handler->handle(Fixtures::completeEat26(), '203.0.113.10');

        $csv = $this->admin->csv('eat26', 2026);
        $this->assertStringContainsString('sample_code', $csv);
        $this->assertStringContainsString('TEST01', $csv);
        $this->assertStringContainsString('Score', $csv);
        $this->assertStringContainsString('78', $csv);
        $this->assertStringContainsString('q26', $csv);

        $empty = $this->admin->csv('eat26', 2011);
        $this->assertStringNotContainsString('TEST01', $empty);
    }

    public function test_delete_removes_summary_and_item_answers_from_listing(): void
    {
        $this->handler->handle(Fixtures::completeEat26(), '203.0.113.10');
        $keep = Fixtures::passingEat26();
        $keep['part_a']['sample_code'] = 'KEEP01';
        $this->handler->handle($keep, '203.0.113.11');

        $before = $this->admin->listings('eat26', ['order_by' => 'id', 'page' => 0]);
        $this->assertCount(2, $before['rows']);
        $removeId = $before['rows'][1]['id'];

        $this->assertTrue($this->admin->delete('eat26', $removeId));

        $after = $this->admin->listings('eat26', ['order_by' => 'id', 'page' => 0]);
        $this->assertCount(1, $after['rows']);
        $this->assertSame('KEEP01', $after['rows'][0]['sample_code']);
        $this->assertCount(1, $this->store->summaries());
        $this->assertCount(1, $this->store->itemAnswers('eat26'));
        $this->assertFalse($this->admin->delete('eat40', $after['rows'][0]['id']));
        $this->assertCount(1, $this->admin->listings('eat26', ['order_by' => 'id', 'page' => 0])['rows']);
    }
}
