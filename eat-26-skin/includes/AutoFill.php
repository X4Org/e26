<?php

declare(strict_types=1);

namespace Eat26Skin;

final class AutoFill
{
    public static function payload(string $testType, int $seed): array
    {
        mt_srand($seed);
        $testType = $testType === 'eat40' ? 'eat40' : 'eat26';
        $length = Questions::length($testType);
        $partB = [];
        for ($i = 0; $i < $length; $i++) {
            $partB[] = Questions::LIKERT[mt_rand(0, 5)];
        }

        $current = 120 + mt_rand(0, 80);

        return [
            'test_type' => $testType,
            'part_a' => [
                'birth_year' => 1970 + mt_rand(0, 30),
                'birth_month' => mt_rand(1, 12),
                'birth_day' => mt_rand(1, 28),
                'sex' => mt_rand(0, 1) === 1 ? 'female' : 'male',
                'feet' => mt_rand(4, 6),
                'inches' => mt_rand(0, 11),
                'current_weight' => $current,
                'highest_weight' => $current + mt_rand(0, 20),
                'lowest_adult_weight' => max(90, $current - mt_rand(0, 20)),
                'ideal_weight' => max(90, $current - mt_rand(0, 10)),
                'sample_code' => 'FILL' . $seed,
            ],
            'part_b' => $partB,
            'part_c' => [
                'a' => mt_rand(1, 6),
                'b' => mt_rand(1, 6),
                'c' => mt_rand(1, 6),
                'd' => mt_rand(1, 6),
                'e' => mt_rand(1, 2),
                'f' => mt_rand(1, 2),
            ],
        ];
    }
}
