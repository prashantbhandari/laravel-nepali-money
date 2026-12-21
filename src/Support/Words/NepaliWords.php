<?php

namespace PrashantBhandari\NepaliMoney\Support\Words;

/**
 * Writes integer paisa as a Nepali amount in words.
 */
final class NepaliWords
{
    /**
     * Nepali has a distinct word for every number from 1 to 99.
     *
     * @var array<int, string>
     */
    private const array NUMBERS = [
        1 => 'एक', 2 => 'दुई', 3 => 'तीन', 4 => 'चार', 5 => 'पाँच',
        6 => 'छ', 7 => 'सात', 8 => 'आठ', 9 => 'नौ', 10 => 'दश',
        11 => 'एघार', 12 => 'बाह्र', 13 => 'तेह्र', 14 => 'चौध', 15 => 'पन्ध्र',
        16 => 'सोह्र', 17 => 'सत्र', 18 => 'अठार', 19 => 'उन्नाइस', 20 => 'बीस',
        21 => 'एक्काइस', 22 => 'बाइस', 23 => 'तेइस', 24 => 'चौबीस', 25 => 'पच्चीस',
        26 => 'छब्बीस', 27 => 'सत्ताइस', 28 => 'अट्ठाइस', 29 => 'उनन्तीस', 30 => 'तीस',
        31 => 'एकतीस', 32 => 'बत्तीस', 33 => 'तेत्तीस', 34 => 'चौंतीस', 35 => 'पैंतीस',
        36 => 'छत्तीस', 37 => 'सैंतीस', 38 => 'अठतीस', 39 => 'उनन्चालीस', 40 => 'चालीस',
        41 => 'एकचालीस', 42 => 'बयालीस', 43 => 'त्रिचालीस', 44 => 'चवालीस', 45 => 'पैंतालीस',
        46 => 'छयालीस', 47 => 'सतचालीस', 48 => 'अठचालीस', 49 => 'उनन्चास', 50 => 'पचास',
        51 => 'एकाउन्न', 52 => 'बाउन्न', 53 => 'त्रिपन्न', 54 => 'चउन्न', 55 => 'पचपन्न',
        56 => 'छपन्न', 57 => 'सन्ताउन्न', 58 => 'अन्ठाउन्न', 59 => 'उनन्साठी', 60 => 'साठी',
        61 => 'एकसट्ठी', 62 => 'बयसट्ठी', 63 => 'त्रिसट्ठी', 64 => 'चौंसट्ठी', 65 => 'पैंसट्ठी',
        66 => 'छयसट्ठी', 67 => 'सतसट्ठी', 68 => 'अठसट्ठी', 69 => 'उनन्सत्तरी', 70 => 'सत्तरी',
        71 => 'एकहत्तर', 72 => 'बहत्तर', 73 => 'त्रिहत्तर', 74 => 'चौहत्तर', 75 => 'पचहत्तर',
        76 => 'छयहत्तर', 77 => 'सतहत्तर', 78 => 'अठहत्तर', 79 => 'उनासी', 80 => 'असी',
        81 => 'एकासी', 82 => 'बयासी', 83 => 'त्रियासी', 84 => 'चौरासी', 85 => 'पचासी',
        86 => 'छयासी', 87 => 'सतासी', 88 => 'अठासी', 89 => 'उनान्नब्बे', 90 => 'नब्बे',
        91 => 'एकान्नब्बे', 92 => 'बयानब्बे', 93 => 'त्रियानब्बे', 94 => 'चौरानब्बे', 95 => 'पन्चानब्बे',
        96 => 'छयानब्बे', 97 => 'सन्तानब्बे', 98 => 'अन्ठानब्बे', 99 => 'उनान्सय',
    ];

    /**
     * Scale words, largest first. पद्म is enough: PHP_INT_MAX paisa is
     * about 92 पद्म rupees, so every group count stays below 100.
     *
     * @var array<int, string>
     */
    private const array SCALES = [
        1_00_00_00_00_00_00_000 => 'पद्म',
        1_00_00_00_00_00_000 => 'नील',
        1_00_00_00_00_000 => 'खर्ब',
        1_00_00_00_000 => 'अर्ब',
        1_00_00_000 => 'करोड',
        1_00_000 => 'लाख',
        1_000 => 'हजार',
        100 => 'सय',
    ];

    /**
     * Write integer paisa as rupees and paisa in Nepali words.
     *
     * Zero groups are skipped, a zero paisa part is left out, and a zero
     * rupee part is left out when there is paisa. A negative amount is
     * prefixed with "ऋण".
     *
     * @param  int  $paisa  Amount in paisa; may be negative.
     * @param  bool  $matra  End with "मात्र" ("only"), as written on cheques and receipts.
     * @return string e.g. 12345650 => "एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा मात्र".
     */
    public static function fromPaisa(int $paisa, bool $matra = true): string
    {
        // intdiv and % keep the sign, and abs() of each part cannot overflow
        // (abs(PHP_INT_MIN) would).
        $rupees = abs(intdiv($paisa, 100));
        $cents = abs($paisa % 100);

        $parts = [];

        if ($paisa < 0) {
            $parts[] = 'ऋण';
        }

        if ($rupees > 0) {
            $parts[] = self::number($rupees).' रुपैयाँ';
        }

        if ($cents > 0) {
            $parts[] = self::NUMBERS[$cents].' पैसा';
        }

        if ($paisa === 0) {
            $parts[] = 'शून्य रुपैयाँ';
        }

        if ($matra) {
            $parts[] = 'मात्र';
        }

        return implode(' ', $parts);
    }

    /**
     * Write a positive integer in Nepali words using the scale words.
     */
    private static function number(int $n): string
    {
        $words = [];

        foreach (self::SCALES as $scale => $name) {
            $count = intdiv($n, $scale);

            if ($count > 0) {
                $words[] = self::NUMBERS[$count].' '.$name;
                $n %= $scale;
            }
        }

        if ($n > 0) {
            $words[] = self::NUMBERS[$n];
        }

        return implode(' ', $words);
    }
}
