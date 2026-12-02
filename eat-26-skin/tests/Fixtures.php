<?php

declare(strict_types=1);

namespace Eat26Skin\Tests;

final class Fixtures
{
    /**
     * Complete EAT-26 payload with independently calculated expected values.
     *
     * Part B: items 1–25 Always (3 points each), item 26 Never (reverse, 3 points) → Score 78.
     * Height 5′0″ → 60 inches. Weight 120 lb → BMI round(703 * 120 / 3600, 2) = 23.43.
     * Birth 1990-01-01 on 2026-09-13 → age 36 (old Plugin age() rules).
     * Part C E yes (1) → stored Result fail. D = 6 is not fail under the stored > 6 rule.
     */
    public static function completeEat26(): array
    {
        $partB = array_fill(0, 25, 'always');
        $partB[] = 'never';

        return [
            'test_type' => 'eat26',
            'part_a' => [
                'birth_year' => 1990,
                'birth_month' => 1,
                'birth_day' => 1,
                'sex' => 'female',
                'feet' => 5,
                'inches' => 0,
                'current_weight' => 120,
                'highest_weight' => 130,
                'lowest_adult_weight' => 110,
                'ideal_weight' => 115,
                'sample_code' => 'TEST01',
            ],
            'part_b' => $partB,
            'part_c' => [
                'a' => 1,
                'b' => 1,
                'c' => 1,
                'd' => 6,
                'e' => 1,
                'f' => 2,
            ],
        ];
    }

    public static function passingEat26(): array
    {
        $payload = self::completeEat26();
        $payload['part_b'] = array_merge(array_fill(0, 25, 'never'), ['always']);
        $payload['part_c'] = [
            'a' => 1,
            'b' => 1,
            'c' => 1,
            'd' => 1,
            'e' => 2,
            'f' => 2,
        ];

        return $payload;
    }

    public static function completeEat40Male(): array
    {
        $partB = array_fill(0, 40, 'always');

        return [
            'test_type' => 'eat40',
            'part_a' => [
                'birth_year' => 1990,
                'birth_month' => 1,
                'birth_day' => 1,
                'sex' => 'male',
                'feet' => 5,
                'inches' => 10,
                'current_weight' => 160,
                'highest_weight' => 170,
                'lowest_adult_weight' => 150,
                'ideal_weight' => 155,
                'sample_code' => 'EAT40A',
            ],
            'part_b' => $partB,
            'part_c' => [
                'a' => 1,
                'b' => 1,
                'c' => 1,
                'd' => 1,
                'e' => 2,
                'f' => 2,
            ],
        ];
    }
}
