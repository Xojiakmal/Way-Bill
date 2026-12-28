<?php

namespace App\Core;

/** Summani so'z bilan yozadi (konteynerda PHP intl yo'q). 999 999 999 999 gacha. */
class NumberWords
{
    private const RU_ONES = ['', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять', 'десять', 'одиннадцать', 'двенадцать', 'тринадцать', 'четырнадцать', 'пятнадцать', 'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать'];
    private const RU_TENS = ['', '', 'двадцать', 'тридцать', 'сорок', 'пятьдесят', 'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто'];
    private const RU_HUNDREDS = ['', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот', 'шестьсот', 'семьсот', 'восемьсот', 'девятьсот'];
    private const RU_GROUPS = [['', '', ''], ['тысяча', 'тысячи', 'тысяч'], ['миллион', 'миллиона', 'миллионов'], ['миллиард', 'миллиарда', 'миллиардов']];
    private const EN_ONES = ['', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];
    private const EN_TENS = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];
    private const EN_GROUPS = ['', 'thousand', 'million', 'billion'];

    public static function format(int $number, string $lang): string
    {
        $words = [];
        for ($group = 3; $group >= 0; $group--) {
            $part = intdiv($number, 1000 ** $group) % 1000;
            if ($part === 0) {
                continue;
            }
            [$hundreds, $rest] = [intdiv($part, 100), $part % 100];
            [$tens, $ones] = $rest < 20 ? [0, $rest] : [intdiv($rest, 10), $rest % 10];
            if ($lang === 'en') {
                $words[] = $hundreds ? self::EN_ONES[$hundreds] . ' hundred' : '';
                $words[] = $tens ? self::EN_TENS[$tens] . ($ones ? '-' . self::EN_ONES[$ones] : '') : self::EN_ONES[$ones];
                $words[] = self::EN_GROUPS[$group];
                continue;
            }
            $words[] = self::RU_HUNDREDS[$hundreds];
            $words[] = self::RU_TENS[$tens];
            // "Тысяча" ayol jinsida: одна тысяча, две тысячи
            $words[] = $group === 1 && $ones === 1 ? 'одна' : ($group === 1 && $ones === 2 ? 'две' : self::RU_ONES[$ones]);
            $words[] = self::RU_GROUPS[$group][$ones === 1 ? 0 : ($ones >= 2 && $ones <= 4 ? 1 : 2)];
        }
        return implode(' ', array_filter($words)) ?: ($lang === 'en' ? 'zero' : 'ноль');
    }
}
