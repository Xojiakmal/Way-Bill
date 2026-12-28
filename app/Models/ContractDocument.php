<?php

namespace App\Models;

use App\Core\DateHelper;
use App\Core\NumberWords;
use App\Core\Transliterator;

/** Shartnomadan chiqadigan to'rtta hujjat: tili, qiymatlari va chop etishdan oldingi tekshiruv. */
class ContractDocument
{
    public const TYPES = [
        'attorney' => 'Ishonchnoma',
        'labor' => 'Mehnat shartnomasi',
        'lease' => 'Ijara shartnomasi',
        'attestation' => 'ECTP faoliyat blanki',
    ];

    public const LANGS = ['ru' => 'RU', 'en' => 'EN', 'both' => 'RU + EN'];

    private const DEFAULT_LANGS = ['attorney' => 'both', 'labor' => 'ru', 'lease' => 'ru', 'attestation' => 'both'];

    /** Blankdagi 14–19 bandlar, faqat bittasi belgilanadi */
    public const ACTIVITIES = [
        14 => 'Kasallik ta\'tilida bo\'lgan',
        15 => 'Yillik ta\'tilda bo\'lgan',
        16 => 'Ta\'tilda yoki dam olishda bo\'lgan',
        17 => 'ECTP doirasiga kirmaydigan mashina haydagan',
        18 => 'Haydashdan boshqa ish bajargan',
        19 => 'Kutishda (ishga tayyor) bo\'lgan',
    ];

    private const LABELS = [
        'company_name' => 'kompaniya nomi', 'company_address' => 'kompaniya manzili', 'company_inn' => 'STIR',
        'bank_account' => 'hisobraqam', 'bank_name' => 'bank', 'mfo' => 'MFO', 'company_phone' => 'kompaniya telefoni',
        'director' => 'direktor', 'driver_name' => 'haydovchi ismi', 'driver_short_name' => 'haydovchining qisqa ismi',
        'passport_number' => 'pasport', 'passport_date' => 'pasport sanasi', 'passport_issuer' => 'pasport bergan organ',
        'driver_address' => 'haydovchi manzili', 'birth_date' => 'tug\'ilgan sana', 'place' => 'tuzilgan joy',
        'tractor_model' => 'tortuvchi rusumi', 'tractor_plate' => 'tortuvchi raqami',
    ];

    private const REQUIRED = [
        'attorney' => ['company_name', 'company_address', 'company_inn', 'bank_account', 'bank_name', 'mfo', 'director', 'driver_name', 'driver_short_name', 'passport_number', 'passport_date', 'passport_issuer', 'driver_address'],
        'labor' => ['company_name', 'company_address', 'company_inn', 'bank_account', 'bank_name', 'mfo', 'director', 'place', 'driver_name', 'driver_short_name', 'passport_number', 'passport_date', 'passport_issuer', 'driver_address'],
        'lease' => ['company_name', 'company_address', 'company_inn', 'bank_account', 'bank_name', 'mfo', 'director', 'place', 'driver_name', 'driver_short_name', 'passport_number', 'passport_date', 'passport_issuer', 'driver_address', 'tractor_model', 'tractor_plate'],
        'attestation' => ['company_name', 'company_address', 'company_phone', 'director', 'driver_name', 'birth_date', 'passport_number'],
    ];

    private const BILINGUAL = ['company_name', 'company_address', 'bank_name', 'director', 'passport_issuer', 'driver_address', 'place'];

    /** @return array<string, string> Har hujjatning tili: oxirgi tanlov yoki standart */
    public static function langs(array $contract): array
    {
        $saved = json_decode((string)$contract['doc_langs'], true);
        return array_intersect_key((is_array($saved) ? $saved : []) + self::DEFAULT_LANGS, self::TYPES);
    }

    public static function text(string $lang): array
    {
        static $texts = [];
        return $texts[$lang] ??= require dirname(__DIR__) . "/Lang/documents/{$lang}.php";
    }

    /** Hujjatga qo'yiladigan qiymatlar. Pasportdagi ism ikkala tilda ham o'zgarmaydi. */
    public static function values(array $contract, string $lang): array
    {
        $values = [];
        foreach (array_keys(self::LABELS) + [100 => 'company_email', 101 => 'license_number', 102 => 'trailer_model', 103 => 'trailer_plate'] as $field) {
            $values[$field] = trim((string)$contract[in_array($field, self::BILINGUAL, true) ? "{$field}_{$lang}" : $field]);
        }
        foreach (['contract_date', 'valid_until', 'passport_date', 'birth_date'] as $field) {
            $values[$field] = self::date($contract[$field]);
        }
        $values['rent_amount'] = number_format((int)$contract['rent_amount'], 0, '', ' ');
        $values['rent_words'] = NumberWords::format((int)$contract['rent_amount'], $lang);
        return $values;
    }

    /** Hujjatlarda sana nuqta bilan yoziladi: 31.12.2026 */
    public static function date(?string $date): string
    {
        return str_replace('-', '.', DateHelper::display($date));
    }

    /** Matndagi {kalit} larni qo'yadi. Bo'sh qiymat o'rnida qo'lda yozish uchun chiziq qoladi. */
    public static function fill(string $text, array $values): string
    {
        return preg_replace_callback('/\{(\w+)\}/', function ($match) use ($values) {
            $value = (string)($values[$match[1]] ?? '');
            return $value === '' ? '<span class="blank"></span>' : htmlspecialchars($value, ENT_QUOTES);
        }, $text);
    }

    /** @return string[] Shu hujjat uchun yetishmaydigan yoki inglizchasida kirill qolgan maydonlar */
    public static function problems(array $contract, string $type, string $lang): array
    {
        $problems = [];
        $langs = $type === 'attestation' ? ['en'] : ($lang === 'both' ? ['ru', 'en'] : [$lang]);
        foreach ($langs as $current) {
            $values = self::values($contract, $current);
            $fields = self::REQUIRED[$type];
            foreach ($fields as $field) {
                $suffix = in_array($field, self::BILINGUAL, true) ? ' (' . strtoupper($current) . ')' : '';
                if ($values[$field] === '') {
                    $problems[] = self::LABELS[$field] . "{$suffix} kiritilmagan";
                } elseif ($current === 'en' && Transliterator::hasCyrillic($values[$field])) {
                    $problems[] = self::LABELS[$field] . "{$suffix} kirillcha yozilgan";
                }
            }
            if ($type === 'lease' && $current === 'en') {
                foreach (['trailer_model' => 'tirkama rusumi', 'trailer_plate' => 'tirkama raqami'] as $field => $label) {
                    if (Transliterator::hasCyrillic($values[$field])) {
                        $problems[] = "{$label} kirillcha yozilgan";
                    }
                }
            }
        }
        return array_values(array_unique($problems));
    }

    /**
     * ECTP blanki o'tgan davrni tasdiqlaydi, shuning uchun davr va faoliyat har safar so'raladi.
     * @return array{0: array, 1: string[]} [blank qiymatlari, xatolar]
     */
    public static function attestation(array $contract, array $input): array
    {
        $errors = [];
        $data = [
            'activity' => (int)($input['activity'] ?? 0),
            'from' => DateHelper::parseDateTime($input['period_from'] ?? null),
            'to' => DateHelper::parseDateTime($input['period_to'] ?? null),
            'started' => DateHelper::parse($input['work_started'] ?? null),
            'place' => Transliterator::en((string)($input['sign_place'] ?? '')),
        ];
        if (!$contract['birth_date']) {
            $errors[] = 'ECTP blanki uchun haydovchining tug\'ilgan sanasi kerak. Shartnomani tahrirlab, sanani kiriting.';
        }
        if (!isset(self::ACTIVITIES[$data['activity']])) {
            $errors[] = 'ECTP blanki uchun bitta faoliyat turini tanlang.';
        }
        if (!$data['from'] || !$data['to']) {
            $errors[] = 'ECTP blanki uchun davrning boshi va oxirini kiriting.';
        } elseif ($data['to'] <= $data['from']) {
            $errors[] = 'ECTP davrining oxiri boshidan keyin bo\'lishi kerak.';
        } elseif (strtotime($data['to']) > time()) {
            $errors[] = 'ECTP blanki faqat o\'tgan davrni tasdiqlaydi: davr oxiri hozirgi vaqtdan keyin bo\'lolmaydi.';
        }
        if (!$data['started'] || $data['started'] > date('Y-m-d')) {
            $errors[] = 'Haydovchi ish boshlagan sanani to\'g\'ri kiriting (dd-mm-yyyy).';
        } elseif ($data['from'] && $data['started'] > substr($data['from'], 0, 10)) {
            $errors[] = 'ECTP davri haydovchi ish boshlagan sanadan oldin boshlanmaydi.';
        }
        return [$data, $errors];
    }
}
