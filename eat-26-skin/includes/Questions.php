<?php

declare(strict_types=1);

namespace Eat26Skin;

final class Questions
{
    public const LIKERT = ['always', 'usually', 'often', 'sometimes', 'rarely', 'never'];

    public static function length(string $testType): int
    {
        return $testType === 'eat40' ? 40 : 26;
    }

    public static function testName(string $testType): string
    {
        return $testType === 'eat40' ? 'EAT-40' : 'EAT-26';
    }

    public static function citation(string $testType): string
    {
        return $testType === 'eat40'
            ? 'Garner & Garfinkel, 1979, Psychological Medicine, 9, 273-279'
            : 'Garner et al. 1982, Psychological Medicine, 12, 871-878';
    }

    public static function permissionCitation(string $testType): string
    {
        return $testType === 'eat40'
            ? 'Garner, D. M. and Garfinkel, P. E. (1979). The Eating Attitudes Test: An index of the symptoms of anorexia nervosa. Psychological Medicine, 9(2), 273‑279.'
            : 'Garner et al. (1982). The Eating Attitudes Test: Psychometric features and clinical correlates. Psychological Medicine, 12, 871-878.';
    }

    public static function menstrualIndex(): int
    {
        return 22;
    }

    public static function partB(string $testType): array
    {
        return $testType === 'eat40' ? self::eat40() : self::eat26();
    }

    public static function partC(): array
    {
        return [
            'a' => 'Gone on eating binges where you feel that you may not be able to stop?*',
            'b' => 'Ever made yourself sick (vomited) to control your weight or shape?',
            'c' => 'Ever used laxatives, diet pills or diuretics (water pills) to control your weight or shape?',
            'd' => 'Exercised more than 60 minutes a day to lose or to control your weight?',
            'e' => 'Lost 20 pounds or more in the past 6 months',
            'f' => 'Have you ever been treated for an eating disorder?',
        ];
    }

    public static function storageCode(string $label): ?int
    {
        $map = ['always' => 1, 'usually' => 2, 'often' => 3, 'sometimes' => 4, 'rarely' => 5, 'never' => 6];
        $key = strtolower($label);
        if (isset($map[$key])) {
            return $map[$key];
        }
        if (is_numeric($label)) {
            $code = (int) $label;
            if ($code >= 1 && $code <= 6) {
                return $code;
            }
        }

        return null;
    }

    public static function labelFromCode(int $code): ?string
    {
        return self::LIKERT[$code - 1] ?? null;
    }

    public static function weight(string $testType, int $index, string $label): ?int
    {
        $items = self::partB($testType);
        if (!isset($items[$index])) {
            return null;
        }
        $key = strtolower($label);
        if (!isset($items[$index][$key])) {
            $fromCode = self::labelFromCode((int) $label);
            if ($fromCode === null) {
                return null;
            }
            $key = $fromCode;
        }

        return $items[$index][$key];
    }

    private static function eat26(): array
    {
        $standard = ['always' => 3, 'usually' => 2, 'often' => 1, 'sometimes' => 0, 'rarely' => 0, 'never' => 0];
        $reverse = ['always' => 0, 'usually' => 0, 'often' => 0, 'sometimes' => 1, 'rarely' => 2, 'never' => 3];
        $prompts = [
            'I Am terrified about being overweight.',
            'I Avoid eating when I am hungry.',
            'I Find myself preoccupied with food.',
            'I Have gone on eating binges where I feel that I may not be able to stop.',
            'I Cut my food into small pieces.',
            'I Aware of the calorie content of foods that I eat.',
            'I Particularly avoid food with a high carbohydrate content (i.e. bread, rice, potatoes, etc.)',
            'I Feel that others would prefer if I ate more.',
            'I Vomit after I have eaten.',
            'I Feel extremely guilty after eating.',
            'I am preoccupied with a desire to be thinner.',
            'I Think about burning up calories when I exercise.',
            'I Other people think that I am too thin.',
            'I Am preoccupied with the thought of having fat on my body.',
            'I Take longer than others to eat my meals.',
            'I Avoid foods with sugar in them.',
            'I Eat diet foods.',
            'I Feel that food controls my life.',
            'I Display self-control around food.',
            'I Feel that others pressure me to eat.',
            'I Give too much time and thought to food.',
            'I Feel uncomfortable after eating sweets.',
            'I Engage in dieting behavior.',
            'I Like my stomach to be empty.',
            'I Have the impulse to vomit after meals.',
            'I Enjoy trying new rich foods.',
        ];
        $items = [];
        foreach ($prompts as $i => $prompt) {
            $row = $i === 25 ? $reverse : $standard;
            $row['question'] = $prompt;
            $items[] = $row;
        }

        return $items;
    }

    private static function eat40(): array
    {
        $standard = ['always' => 3, 'usually' => 2, 'often' => 1, 'sometimes' => 0, 'rarely' => 0, 'never' => 0];
        $reverse = ['always' => 0, 'usually' => 0, 'often' => 0, 'sometimes' => 1, 'rarely' => 2, 'never' => 3];
        $prompts = [
            ['Like eating with other people', true],
            ['Prepare foods for others but do not eat what I cook.', false],
            ['Become anxious prior to eating.', false],
            ['Am terrified about being overweight.', false],
            ['Avoid eating when I am hungry.', false],
            ['Find myself preoccupied with food.', false],
            ['Have gone on eating binges where I feel that I may not be able to stop.', false],
            ['Cut my food into small pieces.', false],
            ['Aware of the calorie content of foods that I eat.', false],
            ['Particularly avoid food with a high carbohydrate content (i.e. bread, rice, potatoes, etc.)', false],
            ['Feel boated after meals.', false],
            ['Feel that others would prefer if I ate more.', false],
            ['Vomit after I have eaten.', false],
            ['Feel extremely guilty after eating.', false],
            ['Am preoccupied with a desire to be thinner.', false],
            ['Exercise strenuously to burn off calories.', false],
            ['Weigh myself several times a day.', false],
            ['Like my clothes to fit tightly.', true],
            ['Enjoy eating meat.', true],
            ['Wake up early in the morning.', false],
            ['Eat the same foods day after day.', false],
            ['Think about burning up calories when I exercise.', false],
            ['Have regular menstrual periods.', true],
            ['Other people think that I am too thin.', false],
            ['Am preoccupied with the thought of having fat on my body.', false],
            ['Take longer than others to eat my meals.', false],
            ['Enjoy eating at restaurants.', true],
            ['Take laxatives.', false],
            ['Avoid foods with sugar in them.', false],
            ['Eat diet foods.', false],
            ['Feel that food controls my life.', false],
            ['Display self-control around food.', false],
            ['Feel that others pressure me to eat.', false],
            ['Give too much time and thought to food.', false],
            ['Suffer from constipation.', false],
            ['Feel uncomfortable after eating sweets.', false],
            ['Engage in dieting behavior.', false],
            ['Like my stomach to be empty.', false],
            ['Enjoy trying new rich foods.', true],
            ['Have the impulse to vomit after meals.', false],
        ];
        $items = [];
        foreach ($prompts as $row) {
            $weights = $row[1] ? $reverse : $standard;
            $weights['question'] = $row[0];
            $items[] = $weights;
        }

        return $items;
    }
}
