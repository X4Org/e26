<?php

declare(strict_types=1);

namespace Eat26Skin;

final class SubmitHandler
{
    /** @var Store */
    private $store;

    /** @var ScratchState */
    private $scratch;

    /** @var Clock */
    private $clock;

    public function __construct(Store $store, ScratchState $scratch, Clock $clock)
    {
        $this->store = $store;
        $this->scratch = $scratch;
        $this->clock = $clock;
    }

    public function handle(array $payload, string $ipAddress): array
    {
        $normalized = $this->normalize($payload);
        $missing = $this->missing($normalized);
        if ($missing !== []) {
            return [
                'ok' => false,
                'missing' => $missing,
                'errors' => ['Please review highlighted fields and complete every required question.'],
            ];
        }

        $testType = $normalized['test_type'];
        $partA = $normalized['part_a'];
        $partB = $normalized['part_b'];
        $partC = $normalized['part_c'];

        $itemRow = [];
        foreach ($partB as $index => $label) {
            $itemRow['q' . ($index + 1)] = Questions::storageCode((string) $label);
        }
        $itemRow['qa'] = (int) $partC['a'];
        $itemRow['qb'] = (int) $partC['b'];
        $itemRow['qc'] = (int) $partC['c'];
        $itemRow['qd'] = (int) $partC['d'];
        $itemRow['qe'] = (int) $partC['e'];
        $itemRow['qf'] = (int) $partC['f'];

        $height = Scoring::heightInches((int) $partA['feet'], (int) $partA['inches']);
        $bmi = Scoring::bmi((int) $partA['current_weight'], $height);
        $birthdate = sprintf('%04d-%02d-%02d', (int) $partA['birth_year'], (int) $partA['birth_month'], (int) $partA['birth_day']);
        $age = Scoring::age($birthdate, $this->clock->now());
        $score = Scoring::score($testType, $partB);
        $result = Scoring::result($partC);
        $now = $this->clock->now()->format('Y-m-d H:i:s');

        $itemId = $this->store->insertItemAnswers($testType, $itemRow);
        $this->store->insertSummary([
            'ip_address' => substr($ipAddress, 0, 16),
            'sample_code' => substr((string) $partA['sample_code'], 0, 7),
            'test_date' => $now,
            'birthdate' => $birthdate,
            'age' => $age,
            'sex' => $partA['sex'],
            'height_inches' => $height,
            'low_weight' => (int) $partA['lowest_adult_weight'],
            'ideal_weight' => (int) $partA['ideal_weight'],
            'current_weight' => (int) $partA['current_weight'],
            'high_weight' => (int) $partA['highest_weight'],
            'BMI' => $bmi,
            'Score' => $score,
            'Result' => $result,
            'test_type' => $testType,
            'results_id' => $itemId,
        ]);

        $this->scratch->destroy();

        return [
            'ok' => true,
            'interpretation' => Interpretation::build($testType, $score, $bmi, $age, $partA['sex'], $partC),
        ];
    }

    private function normalize(array $payload): array
    {
        $testType = $payload['test_type'] ?? 'eat26';
        if ($testType !== 'eat40') {
            $testType = 'eat26';
        }
        $partA = $payload['part_a'] ?? [];
        $partB = is_array($payload['part_b'] ?? null) ? $payload['part_b'] : [];
        $partC = $payload['part_c'] ?? [];
        if (isset($partC[0], $partC[1], $partC[2], $partC[3], $partC[4], $partC[5])) {
            $partC = [
                'a' => $partC[0],
                'b' => $partC[1],
                'c' => $partC[2],
                'd' => $partC[3],
                'e' => $partC[4],
                'f' => $partC[5],
            ];
        }

        if (($partA['sex'] ?? '') === 'male' && $testType === 'eat40') {
            $partB[Questions::menstrualIndex()] = 'always';
        }
        ksort($partB);
        $partB = array_values($partB);

        if (!isset($partA['sample_code'])) {
            $partA['sample_code'] = '';
        }

        return [
            'test_type' => $testType,
            'part_a' => $partA,
            'part_b' => $partB,
            'part_c' => $partC,
        ];
    }

    private function missing(array $payload): array
    {
        $missing = [];
        $partA = $payload['part_a'];
        foreach (['birth_year', 'birth_month', 'birth_day', 'sex', 'feet', 'current_weight', 'highest_weight', 'lowest_adult_weight', 'ideal_weight'] as $field) {
            if (!$this->present($partA[$field] ?? null)) {
                $missing[] = $field;
            }
        }
        if (!array_key_exists('inches', $partA) || $partA['inches'] === '' || $partA['inches'] === null || $partA['inches'] === 'null') {
            $missing[] = 'inches';
        } elseif (!is_numeric($partA['inches']) || (int) $partA['inches'] < 0 || (int) $partA['inches'] > 11) {
            $missing[] = 'inches';
        }

        if (isset($partA['sex']) && !in_array($partA['sex'], ['male', 'female'], true)) {
            $missing[] = 'sex';
        }

        foreach (['current_weight', 'highest_weight', 'lowest_adult_weight', 'ideal_weight'] as $weight) {
            if (isset($partA[$weight]) && $this->present($partA[$weight]) && !is_numeric($partA[$weight])) {
                $missing[] = $weight;
            }
        }

        $birthOk = isset($partA['birth_year'], $partA['birth_month'], $partA['birth_day'])
            && checkdate((int) $partA['birth_month'], (int) $partA['birth_day'], (int) $partA['birth_year']);
        if (!$birthOk && !in_array('birth_year', $missing, true)) {
            $missing[] = 'birth_date';
        }

        $length = Questions::length($payload['test_type']);
        $partB = $payload['part_b'];
        if (count($partB) < $length) {
            $missing[] = 'part_b';
        }
        for ($i = 0; $i < $length; $i++) {
            if (!isset($partB[$i]) || Questions::storageCode((string) $partB[$i]) === null) {
                $missing[] = 'part_b_' . ($i + 1);
            }
        }

        foreach (['a', 'b', 'c', 'd', 'e', 'f'] as $key) {
            if (!isset($payload['part_c'][$key]) || $payload['part_c'][$key] === '' || $payload['part_c'][$key] === null) {
                $missing[] = 'part_c_' . $key;
                continue;
            }
            $value = (int) $payload['part_c'][$key];
            $max = in_array($key, ['e', 'f'], true) ? 2 : 6;
            if ($value < 1 || $value > $max) {
                $missing[] = 'part_c_' . $key;
            }
        }

        return array_values(array_unique($missing));
    }

    /**
     * @param mixed $value
     */
    private function present($value): bool
    {
        return $value !== null && $value !== '' && $value !== 'null';
    }
}
