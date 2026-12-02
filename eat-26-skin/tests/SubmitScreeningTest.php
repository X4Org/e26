<?php

declare(strict_types=1);

namespace Eat26Skin\Tests;

use Eat26Skin\Clock;
use Eat26Skin\MemoryStore;
use Eat26Skin\Schema;
use Eat26Skin\ScratchState;
use Eat26Skin\SubmitHandler;
use PHPUnit\Framework\TestCase;

final class SubmitScreeningTest extends TestCase
{
    private MemoryStore $store;
    private ScratchState $scratch;
    private SubmitHandler $handler;

    protected function setUp(): void
    {
        $this->store = new MemoryStore();
        Schema::ensure($this->store);
        $this->scratch = new ScratchState();
        $this->scratch->set('leftover', 'session-answers');
        $this->handler = new SubmitHandler(
            $this->store,
            $this->scratch,
            new Clock(new \DateTimeImmutable('2026-09-13T12:00:00-00:00')),
        );
    }

    public function test_activation_creates_existing_tables_and_never_drops_them(): void
    {
        $this->assertTrue($this->store->tableExists('eat_eat26_result'));
        $this->assertTrue($this->store->tableExists('eat_eat40_result'));
        $this->assertTrue($this->store->tableExists('eat_test_results'));
        $this->assertTrue($this->store->tableExists('eat_permission'));
        $this->assertFalse($this->store->tableExists('eat_eat40_results'));
        $this->assertSame([], $this->store->droppedTables());

        Schema::ensure($this->store);
        $this->assertSame([], $this->store->droppedTables());
        $this->assertSame(['eat_eat26_result', 'eat_eat40_result', 'eat_permission', 'eat_test_results'], $this->store->createdTables());
    }

    public function test_complete_eat26_submit_writes_item_answers_and_linked_summary(): void
    {
        $result = $this->handler->handle(Fixtures::completeEat26(), '203.0.113.10');

        $this->assertTrue($result['ok']);
        $this->assertCount(1, $this->store->itemAnswers('eat26'));
        $this->assertCount(1, $this->store->summaries());

        $items = $this->store->itemAnswers('eat26')[0];
        for ($i = 1; $i <= 25; $i++) {
            $this->assertSame(1, $items['q' . $i], 'Always stores as 1');
        }
        $this->assertSame(6, $items['q26'], 'Never stores as 6');
        $this->assertSame(1, $items['qa']);
        $this->assertSame(1, $items['qb']);
        $this->assertSame(1, $items['qc']);
        $this->assertSame(6, $items['qd']);
        $this->assertSame(1, $items['qe']);
        $this->assertSame(2, $items['qf']);

        $summary = $this->store->summaries()[0];
        $this->assertSame($items['id'], $summary['results_id']);
        $this->assertSame('eat26', $summary['test_type']);
        $this->assertSame('203.0.113.10', $summary['ip_address']);
        $this->assertSame('TEST01', $summary['sample_code']);
        $this->assertSame('1990-01-01', $summary['birthdate']);
        $this->assertSame(36, $summary['age']);
        $this->assertSame('female', $summary['sex']);
        $this->assertSame(60, $summary['height_inches']);
        $this->assertSame(110, $summary['low_weight']);
        $this->assertSame(115, $summary['ideal_weight']);
        $this->assertSame(120, $summary['current_weight']);
        $this->assertSame(130, $summary['high_weight']);
        $this->assertSame(23.43, $summary['BMI']);
        $this->assertSame(78, $summary['Score']);
        $this->assertSame('fail', $summary['Result']);
    }

    public function test_php_score_sums_all_26_weighted_items_with_item_26_reversed(): void
    {
        $result = $this->handler->handle(Fixtures::passingEat26(), '198.51.100.9');

        $this->assertTrue($result['ok']);
        $summary = $this->store->summaries()[0];
        $this->assertSame(0, $summary['Score']);
        $this->assertSame('pass', $summary['Result']);
    }

    public function test_part_c_e_yes_sets_result_fail_and_d_six_does_not(): void
    {
        $payload = Fixtures::passingEat26();
        $payload['part_c']['d'] = 6;
        $payload['part_c']['e'] = 1;

        $result = $this->handler->handle($payload, '192.0.2.4');

        $this->assertTrue($result['ok']);
        $this->assertSame('fail', $this->store->summaries()[0]['Result']);
        $this->assertSame(6, $this->store->itemAnswers('eat26')[0]['qd']);
        $this->assertSame(1, $this->store->itemAnswers('eat26')[0]['qe']);
    }

    public function test_success_response_is_official_interpretation_without_hosted_app_fields(): void
    {
        $result = $this->handler->handle(Fixtures::completeEat26(), '203.0.113.10');

        $this->assertTrue($result['ok']);
        $interpretation = $result['interpretation'];
        $this->assertSame('EAT-26', $interpretation['test_name']);
        $this->assertSame(78, $interpretation['score']);
        $this->assertSame('very_high', $interpretation['score_band']);
        $this->assertSame(20, $interpretation['score_low_cutoff']);
        $this->assertSame(45, $interpretation['score_high_cutoff']);
        $this->assertSame(23.43, $interpretation['bmi']);
        $this->assertSame('normal', $interpretation['bmi_band']);
        $this->assertSame(18.5, $interpretation['bmi_very_underweight_cutoff']);
        $this->assertSame(19.0, $interpretation['bmi_underweight_cutoff']);
        $this->assertStringContainsString('three criteria', strtolower($interpretation['criteria_intro']));
        $this->assertTrue($interpretation['part_c_flags']['e']);
        $this->assertTrue($interpretation['part_c_flags']['d'], 'On-screen Part C D paints once-a-day as a concern');
        $this->assertFalse($interpretation['part_c_flags']['a']);
        $this->assertFalse($interpretation['part_c_flags']['f']);
        $this->assertStringContainsString('not a diagnosis', strtolower($interpretation['disclaimer']));
        $this->assertStringContainsString('seek an evaluation', strtolower($interpretation['score_prose']));

        $encoded = json_encode($result, JSON_THROW_ON_ERROR);
        foreach (['riskLevel', 'referralInfo', 'referralTriggered', 'customerId', 'userId', 'subscales', 'recoveredspace', 'Recovered Space'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $encoded);
        }
    }

    public function test_incomplete_submit_is_rejected_and_five_foot_zero_is_allowed(): void
    {
        $missing = Fixtures::completeEat26();
        unset($missing['part_a']['current_weight']);
        $rejected = $this->handler->handle($missing, '203.0.113.10');

        $this->assertFalse($rejected['ok']);
        $this->assertContains('current_weight', $rejected['missing']);
        $this->assertSame([], $this->store->summaries());

        $zeroInches = Fixtures::passingEat26();
        $zeroInches['part_a']['inches'] = 0;
        $accepted = $this->handler->handle($zeroInches, '203.0.113.10');

        $this->assertTrue($accepted['ok']);
        $this->assertSame(60, $this->store->summaries()[0]['height_inches']);
    }

    public function test_refresh_does_not_replay_from_leftover_scratch(): void
    {
        $first = $this->handler->handle(Fixtures::completeEat26(), '203.0.113.10');
        $this->assertTrue($first['ok']);
        $this->assertTrue($this->scratch->isDestroyed());

        $replay = $this->handler->handle([], '203.0.113.10');
        $this->assertFalse($replay['ok']);
        $this->assertCount(1, $this->store->summaries());
    }
}
