<?php
use App\Core\DateHelper;
use App\Models\Waybill;

$w = $waybill;
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
$unit = fn($v, string $suffix) => $v === null || $v === '' ? '' : "{$v} {$suffix}";
$row = function (array $cells) use ($e) {
    echo '<tr>';
    foreach ($cells as $label => $value) {
        echo '<th>' . $e($label) . '</th><td' . (count($cells) === 1 ? ' colspan="3"' : '') . '>' . $e($value) . '</td>';
    }
    echo '</tr>';
};
$marks = ['draft' => 'QORALAMA', 'cancelled' => 'BEKOR QILINGAN'];
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Yo'l varaqasi <?= $e($w['number']) ?></title>
    <style>
        @page { size: A4; margin: 12mm; }
        * { box-sizing: border-box; }
        body { font: 10.5pt/1.35 Arial, "Liberation Sans", sans-serif; color: #000; background: #fff; max-width: 186mm; margin: 0 auto; }
        header { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #000; padding-bottom: 3mm; }
        h1 { font-size: 16pt; margin: 0; }
        h2 { font-size: 10.5pt; margin: 4mm 0 1.5mm; }
        p { margin: 0; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #000; padding: 1.3mm 2mm; text-align: left; vertical-align: top; height: 7mm; overflow-wrap: anywhere; }
        th { width: 21%; font-weight: normal; background: #f0f0f0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        td { font-weight: bold; }
        .sign th { width: auto; font-weight: bold; }
        .sign td { font-weight: normal; height: 10mm; }
        .mark { border: 2px solid #000; padding: 1mm 3mm; font-weight: bold; }
        .note { margin-top: 4mm; font-size: 8.5pt; }
        .bar { padding: 4mm 0; }
        .bar button { font: inherit; padding: 2mm 5mm; cursor: pointer; }
        tr, h2 { break-inside: avoid; break-after: auto; }
        @media print { .bar { display: none; } }
    </style>
</head>
<body>
    <div class="bar"><button type="button" onclick="window.print()">Chop etish</button></div>

    <header>
        <div>
            <h1>YO'L VARAQASI № <?= $e($w['number']) ?></h1>
            <p><?= DateHelper::display($w['issue_date']) ?>, <?= $e(mb_strtolower(Waybill::TRIP_TYPES[$w['trip_type']])) ?>. Amal qiladi: <?= DateHelper::display($w['valid_from']) ?> dan <?= DateHelper::display($w['valid_to']) ?> gacha</p>
        </div>
        <?php if (isset($marks[$w['status']])): ?><span class="mark"><?= $marks[$w['status']] ?></span><?php endif; ?>
    </header>

    <h2>1. Tashkilot, haydovchi va transport</h2>
    <table>
        <?php
        $row(['Tashkilot' => $w['company_name']]);
        $row(['STIR' => $w['company_inn'], 'Telefon' => $w['company_phone']]);
        $row(['Haydovchi' => $w['driver_name']]);
        $row(['Mashina' => trim("{$w['vehicle_plate']} {$w['vehicle_model']}"), 'Litsenziya' => $w['vehicle_license']]);
        $row(['Tirkama' => trim("{$w['trailer_plate']} {$w['trailer_model']}"), 'Litsenziya ' => $w['trailer_license']]);
        ?>
    </table>

    <h2>2. Topshiriq</h2>
    <table>
        <?php
        $row(['Yo\'nalish' => "{$w['route_from']} → {$w['route_to']}"]);
        $row(['Buyurtmachi' => $w['customer'], 'Masofa' => $unit($w['planned_distance'], 'km')]);
        $row(['Yuk' => $w['cargo_name'], 'Og\'irligi' => $unit($w['cargo_weight'], 't')]);
        $row(['CMR raqami' => $w['cmr_number'], 'ASMAP' => $w['asmap_number']]);
        ?>
    </table>

    <h2>3. Harakat, spidometr va yoqilg'i</h2>
    <table>
        <?php
        $row(['Chiqish (reja)' => DateHelper::displayDateTime($w['planned_departure']), 'Qaytish (reja)' => DateHelper::displayDateTime($w['planned_return'])]);
        $row(['Chiqish (haqiqiy)' => DateHelper::displayDateTime($w['actual_departure']), 'Qaytish (haqiqiy)' => DateHelper::displayDateTime($w['actual_return'])]);
        $row(['Spidometr, chiqishda' => $unit($w['odometer_start'], 'km'), 'Spidometr, qaytishda' => $unit($w['odometer_end'], 'km')]);
        $row(['Yoqilg\'i, chiqishda' => $unit($w['fuel_start'], 'l'), 'Yoqilg\'i, qaytishda' => $unit($w['fuel_end'], 'l')]);
        $row(['Berilgan yoqilg\'i' => $unit($w['fuel_issued'], 'l'), 'Bosib o\'tilgan yo\'l' => $unit($w['distance'], 'km')]);
        ?>
    </table>

    <h2>4. Tekshiruv va imzolar</h2>
    <table class="sign">
        <tr><th>Mas'ul</th><th>F.I.Sh.</th><th>Sana, vaqt</th><th>Imzo</th></tr>
        <tr><td>Shifokor: haydovchi reysga yaroqli</td><td></td><td></td><td></td></tr>
        <tr><td>Mexanik: transport soz</td><td></td><td></td><td></td></tr>
        <tr><td>Dispetcher: varaqani berdi</td><td></td><td></td><td></td></tr>
        <tr><td>Haydovchi: transportni qabul qildi</td><td><?= $e($w['driver_short_name']) ?></td><td></td><td></td></tr>
        <tr><td>Mexanik: transportni qaytarib oldi</td><td></td><td></td><td></td></tr>
    </table>

    <p class="note"><?php if ($w['notes']): ?>Izoh: <?= nl2br($e($w['notes'])) ?><br><?php endif; ?>Ichki hisob hujjati. Davlat elektron tizimidagi yo'l varaqasi o'rnini bosmaydi.</p>
</body>
</html>
