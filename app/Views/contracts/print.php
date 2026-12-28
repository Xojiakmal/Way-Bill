<?php
use App\Models\ContractDocument;

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
// Til bo'yicha: [matnlar, qiymatlar, matnga qiymat qo'yuvchi funksiya]
$forLang = function (string $lang) use ($contract) {
    $values = ContractDocument::values($contract, $lang);
    return [ContractDocument::text($lang), $values, fn(string $text) => ContractDocument::fill($text, $values)];
};
$include = function (string $template, array $data) use ($contract, $attestation, $e, $forLang) {
    extract($data);
    echo '<article>';
    require __DIR__ . "/docs/{$template}.php";
    echo '</article>';
};
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Shartnoma <?= $e(str_replace('/', '-', $contract['full_number'])) ?></title>
    <style>
        @page { size: A4; margin: 14mm 15mm 14mm 20mm; }
        * { box-sizing: border-box; }
        body { font: 11pt/1.35 "Times New Roman", "Liberation Serif", serif; color: #000; background: #fff; max-width: 175mm; margin: 0 auto; }
        article + article { break-before: page; }
        h1 { font-size: 13pt; text-align: center; margin: 0 0 3mm; }
        h2 { font-size: 11pt; text-align: center; margin: 3.5mm 0 1.5mm; break-after: avoid; }
        h2.left { text-align: left; }
        p { margin: 0 0 1.5mm; text-align: justify; }
        ul { margin: 0 0 1.5mm; padding-left: 7mm; list-style: "–  "; }
        li { text-align: justify; margin-bottom: .6mm; }
        .indent { text-indent: 10mm; }
        .center { text-align: center; margin: 0; }
        .letterhead, .place, .columns { display: flex; justify-content: space-between; gap: 10mm; }
        .letterhead { border-bottom: 3px double #000; padding-bottom: 3mm; margin-bottom: 5mm; }
        .letterhead > div, .columns > div { flex: 1; }
        .letterhead > div:last-child { text-align: right; }
        .number { font-weight: bold; }
        .place { margin-bottom: 3mm; }
        .attorney { margin-bottom: 11mm; }
        .attorney p { margin-bottom: 3mm; }
        .sign { display: flex; align-items: flex-end; gap: 5mm; margin: 7mm 0 4mm; break-inside: avoid; }
        .sign span { width: 62mm; }
        .sign i, .line i { flex: 1; border-bottom: 1px solid #000; }
        .sign > b { width: 48mm; }
        .line { display: flex; align-items: flex-end; gap: 2mm; margin: 11mm 0 0; text-align: left; }
        .parties { break-inside: avoid; }
        .blank { display: inline-block; min-width: 32mm; border-bottom: 1px solid #000; }
        .attestation { font-size: 10pt; line-height: 1.25; }
        .attestation h1 { font-size: 12pt; margin: 0 0 1mm; }
        .attestation h2 { font-size: 10.5pt; margin: 2.5mm 0 1mm; }
        .attestation p { margin-bottom: 1mm; }
        .attestation .center { text-align: center; }
        .attestation .gap { margin-top: 3mm; }
        .attestation .sign { margin: 6mm 0 3mm; }
        .option { display: flex; gap: 2mm; text-align: left; }
        .box { flex: none; width: 4.2mm; height: 4.2mm; border: 1px solid #000; text-align: center; line-height: 3.9mm; font: bold 9pt/3.9mm Arial, "DejaVu Sans", sans-serif; }
        .bar { font: 10.5pt/1.4 Arial, sans-serif; padding: 4mm; margin: 4mm 0; border: 1px solid #ccc; }
        .bar button { font: inherit; padding: 2mm 5mm; cursor: pointer; }
        .bar ul { margin-top: 3mm; }
        .bar strong { display: block; margin-top: 3mm; color: #b45309; }
        .void { border: 2px solid #000; padding: 1mm 3mm; font-weight: bold; text-align: center; }
        @media print { .bar { display: none; } }
    </style>
</head>
<body>
    <div class="bar">
        <button type="button" onclick="window.print()">Chop etish</button>
        <?php foreach ($problems as $type => $list): ?>
            <?php if ($list): ?>
                <strong><?= $e(ContractDocument::TYPES[$type]) ?>: chop etishdan oldin tekshiring</strong>
                <ul><?php foreach ($list as $problem): ?><li><?= $e($problem) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php if ($contract['status'] === 'cancelled'): ?><p class="void">BEKOR QILINGAN / АННУЛИРОВАНО / CANCELLED</p><?php endif; ?>
    <?php
    foreach ($docs as $type => $mode) {
        $langs = $mode === 'both' ? ['ru', 'en'] : [$mode];
        if ($type === 'attorney' || $type === 'attestation') {
            $include($type, ['langs' => $langs]);
        } else {
            foreach ($langs as $lang) {
                $include('agreement', ['type' => $type, 'lang' => $lang]);
            }
        }
    }
    ?>
</body>
</html>
