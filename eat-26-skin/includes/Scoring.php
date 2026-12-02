<?php

declare(strict_types=1);

namespace Eat26Skin;

final class Scoring
{
    public static function age(string $birthdate, \DateTimeImmutable $now): int
    {
        [$year, $month, $day] = explode('-', $birthdate);
        $yearDiff = (int) $now->format('Y') - (int) $year;
        $monthDiff = (int) $now->format('m') - (int) $month;
        $dayDiff = (int) $now->format('d') - (int) $day;
        if ($dayDiff < 0 || $monthDiff < 0) {
            $yearDiff--;
        }

        return $yearDiff;
    }

    public static function heightInches(int $feet, int $inches): int
    {
        return $feet * 12 + $inches;
    }

    public static function bmi(int $pounds, int $heightInches): float
    {
        $bmi = $pounds / ($heightInches * $heightInches);
        $bmi *= 703;

        return round($bmi, 2);
    }

    public static function score(string $testType, array $partBLabels): int
    {
        $total = 0;
        $length = Questions::length($testType);
        for ($i = 0; $i < $length; $i++) {
            $weight = Questions::weight($testType, $i, (string) $partBLabels[$i]);
            $total += (int) $weight;
        }

        return $total;
    }

    public static function result(array $partC): string
    {
        $a = (int) $partC['a'];
        $b = (int) $partC['b'];
        $c = (int) $partC['c'];
        $d = (int) $partC['d'];
        $e = $partC['e'];

        if ($a > 2 || $b > 1 || $c > 1 || $d > 6) {
            return 'fail';
        }
        if ((int) $e === 1 || $e === '1' || $e === 'yes') {
            return 'fail';
        }

        return 'pass';
    }

    public static function partCFlags(array $partC): array
    {
        return [
            'a' => (int) $partC['a'] >= 3,
            'b' => (int) $partC['b'] >= 2,
            'c' => (int) $partC['c'] >= 2,
            'd' => (int) $partC['d'] === 6,
            'e' => (int) $partC['e'] === 1,
            'f' => false,
        ];
    }
}
