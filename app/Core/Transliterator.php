<?php

namespace App\Core;

/**
 * Hujjatlar uchun ruscha va inglizcha qiymat taklif qiladi: manzil atamalari tarjima qilinadi, qolgani harfma-harf
 * o'giriladi. Natija taklif xolos, foydalanuvchi uni shartnoma formasida tuzatadi.
 */
class Transliterator
{
    /** Viloyatlar: o'zak (apostrofsiz lotincha yoki kirillcha) => [ruscha, inglizcha] */
    private const REGIONS = [
        'andijon|андижон' => ['Андижанская область', 'Andijan region'],
        'buxoro|бухоро' => ['Бухарская область', 'Bukhara region'],
        'fargona|фарғона|фаргона' => ['Ферганская область', 'Fergana region'],
        'jizzax|жиззах' => ['Джизакская область', 'Jizzakh region'],
        'xorazm|хоразм' => ['Хорезмская область', 'Khorezm region'],
        'namangan|наманган' => ['Наманганская область', 'Namangan region'],
        'navoiy|навоий' => ['Навоийская область', 'Navoi region'],
        'qashqadaryo|қашқадарё|кашкадарё' => ['Кашкадарьинская область', 'Kashkadarya region'],
        'samarqand|самарқанд|самарканд' => ['Самаркандская область', 'Samarkand region'],
        'sirdaryo|сирдарё' => ['Сырдарьинская область', 'Syrdarya region'],
        'surxondaryo|сурхондарё' => ['Сурхандарьинская область', 'Surkhandarya region'],
        'toshkent|тошкент' => ['Ташкентская область', 'Tashkent region'],
    ];

    /** Atama (oldidagi nom bilan) => [ruscha, inglizcha], $1 — nom */
    private const TERMS = [
        'qo\'qon|қўқон' => ['Коканд', 'Kokand'],
        '(?:toshkent|тошкент|ташкент) (?:shahri|shahar|шаҳри|шахри|шаҳар|шахар)' => ['г. Ташкент', 'Tashkent city'],
        '([^\s,]+(?: yo\'l| йўл| йул)?) (?:tumani|тумани)' => ['$1 район', '$1 district'],
        '([^\s,]+(?: yo\'l| йўл| йул)?) (?:shahri|shahar|sh\.|шаҳри|шахри|шаҳар|шахар)' => ['г. $1', '$1 city'],
        // O'zbekcha tartibda yozilgan "Gayrat село" (ruscha "район село ..." bunga kirmaydi)
        '(?!(?:район|область|district|region) )([^\s,]+) село' => ['село $1', '$1 village'],
        '([^\s,]+) (?:shaharchasi|шаҳарчаси|шахарчаси)' => ['посёлок $1', '$1 settlement'],
        '([^\s,]+) (?:qishlog\'i|қишлоғи|кишлоги|кишлгоги)' => ['село $1', '$1 village'],
        '([^\s,]+) (?:mahallasi|mfy|маҳалласи|махалласи|мфй)' => ['махалля $1', '$1 mahalla'],
        '([^\s,]+) (?:ko\'chasi|кўчаси|кучаси)' => ['ул. $1', '$1 street'],
        '(\d[^\s,]*?)[- ]?(?:uy|уй)' => ['дом $1', 'house $1'],
        '([^\s,]+) (?:filiali|филиали)' => ['филиал $1', '$1 branch'],
        'atb|атб' => ['АКБ', 'JSCB'],
        'qoraqalpog\'iston respublikasi' => ['Республика Каракалпакстан', 'Republic of Karakalpakstan'],
    ];

    /** Rus tilida yozilgan manzilni inglizchaga o'girish uchun */
    private const RUSSIAN_TERMS = [
        '([^\s,]+) район' => '$1 district',
        '([^\s,]+) область' => '$1 region',
        'г\. ?([^\s,]+)' => '$1 city',
        'село ([^\s,]+)' => '$1 village',
        'пос[её]лок ([^\s,]+)' => '$1 settlement',
        'махалля ([^\s,]+)' => '$1 mahalla',
        'ул\. ?([^\s,]+)' => '$1 street',
        'дом (\d[^\s,]*)' => 'house $1',
        'филиал ([^\s,]+)' => '$1 branch',
        '([^\s,]+) филиал' => '$1 branch',
        'акб' => 'JSCB',
        'банк' => 'bank',
    ];

    /** Inglizcha yozilgan manzilni ruschaga o'girish uchun */
    private const ENGLISH_TERMS = [
        '([^\s,]+) district' => '$1 район',
        '([^\s,]+) region' => '$1 область',
        '([^\s,]+) city' => 'г. $1',
        '([^\s,]+) village' => 'село $1',
        '([^\s,]+) mahalla' => 'махалля $1',
        '([^\s,]+) street' => 'ул. $1',
        'house (\d[^\s,]*)' => 'дом $1',
        '([^\s,]+) branch' => 'филиал $1',
        'jscb' => 'АКБ',
        'bank' => 'банк',
    ];

    private const TO_LATIN = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'j', 'з' => 'z',
        'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r',
        'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch',
        'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya', 'ў' => 'u', 'қ' => 'k', 'ғ' => 'g', 'ҳ' => 'h',
        '№' => 'No.',
    ];

    /** Uzunroq birikmalar oldin turadi */
    private const TO_CYRILLIC = [
        'shch' => 'щ', 'iya' => 'ия', 'iy' => 'ий', 'sh' => 'ш', 'ch' => 'ч', 'kh' => 'х', 'zh' => 'ж', 'ts' => 'ц', 'yo\'' => 'йу',
        'yo' => 'ё', 'yu' => 'ю', 'ya' => 'я', 'ye' => 'е', 'o\'' => 'у', 'g\'' => 'г',
        'a' => 'а', 'b' => 'б', 'c' => 'к', 'd' => 'д', 'e' => 'е', 'f' => 'ф', 'g' => 'г', 'h' => 'х', 'i' => 'и', 'j' => 'ж',
        'k' => 'к', 'l' => 'л', 'm' => 'м', 'n' => 'н', 'o' => 'о', 'p' => 'п', 'q' => 'к', 'r' => 'р', 's' => 'с', 't' => 'т',
        'u' => 'у', 'v' => 'в', 'w' => 'в', 'x' => 'х', 'y' => 'й', 'z' => 'з', '\'' => '',
    ];

    public static function hasCyrillic(?string $text): bool
    {
        return (bool)preg_match('/\p{Cyrillic}/u', (string)$text);
    }

    public static function toLatin(string $text): string
    {
        // So'z boshidagi va unlidan keyingi "е" pasportdagidek "ye" bo'ladi
        $text = preg_replace(['/(?<!\p{L})Е(?=\p{Lu})/u', '/(?<!\p{L})Е/u', '/(?<!\p{L})е|(?<=[аеёиоуэюяўАЕЁИОУЭЮЯЎ])е/u', '/(?<=[АЕЁИОУЭЮЯЎ])Е/u'], ['YE', 'Ye', 'ye', 'YE'], $text);
        return self::map($text, self::TO_LATIN);
    }

    public static function toCyrillic(string $text): string
    {
        $text = preg_replace(['/(?<!\p{L})E/u', '/(?<!\p{L})e/u'], ['Э', 'э'], self::normalizeQuotes($text));
        return self::map($text, self::TO_CYRILLIC);
    }

    /** Manzil, bank nomi yoki ism: ruscha hujjat uchun */
    public static function ru(?string $text): string
    {
        $text = self::translate(self::normalizeQuotes(trim((string)$text)), 0);
        foreach (self::ENGLISH_TERMS as $pattern => $replacement) {
            $text = self::replaceTerm($pattern, $replacement, $text);
        }
        return preg_match('/[A-Za-z]/', $text) ? self::toCyrillic($text) : $text;
    }

    /** Manzil, bank nomi yoki ism: inglizcha hujjat uchun */
    public static function en(?string $text): string
    {
        $text = self::translate(self::normalizeQuotes(trim((string)$text)), 1);
        foreach (self::RUSSIAN_TERMS as $pattern => $replacement) {
            $text = self::replaceTerm($pattern, $replacement, $text);
        }
        return self::toLatin($text);
    }

    /** Pasport bergan organ: "Urgut tumani IIB" => "ОВД Ургут район" / "Department of Internal Affairs of Urgut district" */
    public static function issuer(?string $text, string $lang): string
    {
        $text = trim((string)$text);
        if ($text === '') {
            return '';
        }
        $place = trim(preg_replace('/(?<!\p{L})(Department of Internal Affairs of|IIBB|IIB|IIV|ИИББ|ИИБ|ИИВ|РОВД|ГОВД|ОВД|УВД)(?!\p{L})/ui', '', $text));
        if ($place === '' || preg_match('/\d|MIA|МВД/ui', $place)) {
            return $lang === 'ru' ? $text : self::toLatin($text);
        }
        return $lang === 'ru' ? 'ОВД ' . self::ru($place) : 'Department of Internal Affairs of ' . self::en($place);
    }

    /** Kompaniya nomi brend, u o'girilmaydi: faqat huquqiy shakli almashadi (inglizchada kirill harflari ham) */
    public static function company(?string $name, string $lang): string
    {
        $name = trim((string)$name);
        $forms = [
            '/(?<!\p{L})(?:MCHJ|МЧЖ|OOO|ООО|LLC)(?!\p{L})/ui' => ['ООО', 'LLC'],
            '/(?<!\p{L})(?:XK|ХК|ЧП)(?!\p{L})/ui' => ['ЧП', 'PE'],
            '/(?<!\p{L})(?:QK|ҚК|СП)(?!\p{L})/ui' => ['СП', 'JV'],
            '/(?<!\p{L})(?:AJ|АЖ|АО)(?!\p{L})/ui' => ['АО', 'JSC'],
        ];
        foreach ($forms as $pattern => $replacement) {
            $name = preg_replace($pattern, $replacement[$lang === 'ru' ? 0 : 1], $name);
        }
        return $lang === 'ru' ? $name : self::toLatin($name);
    }

    private static function translate(string $text, int $column): string
    {
        foreach (self::REGIONS as $names => $replacement) {
            $names = str_replace('fargona', 'farg\'?ona', $names);
            $text = self::replaceTerm("(?:{$names}) (?:viloyati|вилояти)", $replacement[$column], $text);
        }
        foreach (self::TERMS as $pattern => $replacement) {
            $text = self::replaceTerm($pattern, $replacement[$column], $text);
        }
        return $text;
    }

    private static function replaceTerm(string $pattern, string $replacement, string $text): string
    {
        // Manzil bo'laklari orasida vergul bo'lmasa qo'yiladi: "Quva tumani Navoiy ko'chasi"
        if (str_contains($replacement, '$1') && !preg_match('/филиал|branch/u', $replacement) || preg_match('/область|region|city/u', $replacement)) {
            $text = preg_replace("/(?<![\p{L}\d'])({$pattern}) (?=[\p{L}\d])/ui", '$1, ', $text) ?? $text;
        }
        return preg_replace("/(?<![\p{L}\d'])(?:{$pattern})(?![\p{L}\d'])/ui", $replacement, $text) ?? $text;
    }

    private static function normalizeQuotes(string $text): string
    {
        return str_replace(['‘', '’', 'ʻ', 'ʼ', '`', '´'], '\'', $text);
    }

    /** Harflarni jadval bo'yicha almashtiradi, bosh harfni saqlaydi ("Шодиев" => "Shodiev", "ШОДИЕВ" => "SHODIEV") */
    private static function map(string $text, array $table): string
    {
        $keys = array_map(fn($key) => preg_quote($key, '/'), array_keys($table));
        return preg_replace_callback('/' . implode('|', $keys) . '/ui', function (array $m) use ($table, $text): string {
            [$source, $offset] = $m[0];
            $result = $table[mb_strtolower($source)];
            if ($result === '' || !preg_match('/^\p{Lu}/u', $source)) {
                return $result;
            }
            $after = substr($text, $offset + strlen($source));
            $before = substr($text, 0, $offset);
            $upper = preg_match('/^\p{Lu}/u', $after) || (preg_match('/\p{Lu}$/u', $before) && !preg_match('/^\p{Ll}/u', $after));
            return $upper ? mb_strtoupper($result) : mb_strtoupper(mb_substr($result, 0, 1)) . mb_substr($result, 1);
        }, $text, -1, $count, PREG_OFFSET_CAPTURE);
    }
}
