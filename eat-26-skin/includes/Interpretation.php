<?php

declare(strict_types=1);

namespace Eat26Skin;

final class Interpretation
{
    private const BMI = [
        'female' => [
            'underWeight' => [14.0, 14.5, 14.5, 15.0, 15.5, 16.0, 16.5, 17.0, 17.5, 18.0, 18.0, 18.5, 19.0],
            'veryUnderWeight' => [13.5, 14.0, 14.0, 14.5, 15.0, 15.5, 16.0, 16.5, 17.0, 17.5, 17.5, 17.5, 18.5],
        ],
        'male' => [
            'underWeight' => [14.0, 14.5, 15.0, 15.0, 16.0, 16.5, 17.0, 17.5, 18.0, 18.5, 19.0, 19.5, 20.0],
            'veryUnderWeight' => [13.5, 14.0, 14.5, 14.5, 15.0, 16.0, 16.5, 17.0, 17.5, 18.0, 18.5, 19.0, 19.5],
        ],
    ];

    public static function build(string $testType, int $score, float $bmi, int $age, string $sex, array $partC): array
    {
        $low = $testType === 'eat40' ? 30 : 20;
        $high = $testType === 'eat40' ? 50 : 45;
        $name = Questions::testName($testType);
        $ageIndex = self::ageIndex($age);
        $very = self::BMI[$sex]['veryUnderWeight'][$ageIndex];
        $under = self::BMI[$sex]['underWeight'][$ageIndex];
        $bmiBand = self::bmiBand($bmi, $very, $under);
        $scoreBand = self::scoreBand($score, $low, $high);
        $flags = Scoring::partCFlags($partC);

        return [
            'test_name' => $name,
            'score' => $score,
            'score_band' => $scoreBand,
            'score_low_cutoff' => $low,
            'score_high_cutoff' => $high,
            'score_prose' => self::scoreProse($scoreBand),
            'bmi' => $bmi,
            'bmi_band' => $bmiBand,
            'bmi_very_underweight_cutoff' => $very,
            'bmi_underweight_cutoff' => $under,
            'bmi_prose' => self::bmiProse($bmiBand),
            'part_c' => $partC,
            'part_c_flags' => $flags,
            'part_c_prose' => self::partCProse($flags),
            'disclaimer' => 'This is a screening measure to help you determine whether you might have an eating disorder that needs professional attention. It is not a diagnosis and is not designed to take the place of a professional consultation.',
            'citation' => Questions::citation($testType),
            'criteria_intro' => 'The version of the Eating Attitudes Test (' . $name . ') you have just completed has three criteria for determining if you should seek further evaluation of your risk of having an eating disorder. These are: (1) your score on the actual ' . $name . ' test items; (2) a low body weight compared to age-matched norms; and (3) behavioral questions indicating possible eating disorder symptoms or recent significant weight loss. If you meet one or more of these criteria, you should seek an evaluation by a professional who specializes in the treatment of eating disorders.',
            'score_notes' => 'A score at or above ' . $low . ' on the ' . $name . ' indicates a high level of concern about dieting, body weight or problematic eating behaviors. If your score is above ' . $low . ', you should seek an evaluation by a qualified health professional to determine if your score reflects a problem that warrants clinical attention. However, please keep in mind that high scores do not always reflect over-concern about body weight, body shape, and eating. Screening studies have shown that some people with high scores do not have eating disorders. Regardless of your score, if you are suffering from feelings which are causing you concern or interfering with your daily functioning, you should seek an evaluation from a trained mental health professional.',
            'bmi_notes' => 'BMI is a formula for estimating body mass that takes both height and weight into account. We recommend that you seek a professional evaluation for a possible eating disorder if your body weight is extremely underweight according to age-matched population norms. Although BMI is a convenient and useful weight classification tool, it does have limitations. For example, BMI can overestimate fatness for people who are athletic. Also, some races, ethnic groups, and nationalities have different body fat distributions and body compositions; therefore, the norms used are not appropriate for all groups.',
            'part_c_notes' => 'If you answered affirmatively to any of the behavioral questions, you should seek an evaluation from a trained mental health professional specializing in the treatment of eating disorders. It is important to consider the frequency and the context of the behaviors to determine the degree of medical risk they represent. For example, both vomiting and using laxatives for weight control confer serious medical dangers in direct relationship to their frequency. However, less frequent use of these behaviors is still a serious reason for concern since these behaviors tend to escalate over time.',
        ];
    }

    public static function ageIndex(int $age): int
    {
        if ($age > 21) {
            $age = 21;
        } elseif ($age < 9) {
            $age = 9;
        }

        return $age - 9;
    }

    private static function scoreBand(int $score, int $low, int $high): string
    {
        if ($score > $high) {
            return 'very_high';
        }
        if ($score >= $low) {
            return 'high';
        }

        return 'not_elevated';
    }

    private static function bmiBand(float $bmi, float $very, float $under): string
    {
        if ($bmi < $very) {
            return 'very_underweight';
        }
        if ($bmi <= $under) {
            return 'underweight';
        }

        return 'normal';
    }

    private static function scoreProse(string $band): string
    {
        if ($band === 'very_high') {
            return 'Your score indicates a very high level of eating and weight related concerns. You should seek an evaluation by a professional who specializing in the treatment of eating disorders.';
        }
        if ($band === 'high') {
            return 'Your score indicates a high level of eating and weight-related concerns. You should seek an evaluation by a professional who specializing in the treatment of eating disorders.';
        }

        return 'Your score does not indicate elevated eating and weight-related concerns.';
    }

    private static function bmiProse(string $band): string
    {
        if ($band === 'very_underweight') {
            return 'Your BMI indicates that you are very underweight compared to population norms. You should seek an evaluation by a professional who specializing in the treatment of eating disorders.';
        }
        if ($band === 'underweight') {
            return 'Your BMI indicates that you are underweight compared to population norms. You should seek an evaluation by a professional who specializing in the treatment of eating disorders.';
        }

        return 'Your BMI indicates that you are not underweight or very underweight compared to population norms.';
    }

    private static function partCProse(array $flags): string
    {
        $any = $flags['a'] || $flags['b'] || $flags['c'] || $flags['d'] || $flags['e'];
        if ($any) {
            return 'If you scored in one or more of the highlighted behavioral areas, you should seek an evaluation from a trained mental health professional.';
        }

        return 'More on the interpretation of behavioral symptoms is included below.';
    }
}
