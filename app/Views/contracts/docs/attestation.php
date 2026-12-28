<?php
/**
 * ECTP faoliyat blanki. Ikki tilda bo'lsa yozuvlar yonma-yon turadi, chunki bu bitta blank.
 * Qiymatlar blank talabiga ko'ra har doim lotin harfida.
 */
use App\Models\ContractDocument;

[, $v] = $forLang('en');
$texts = array_map(fn($lang) => $forLang($lang)[0]['attestation'], $langs);
$label = fn(string $key) => $e(implode(' / ', array_unique(array_column($texts, $key))));
$name = fn(int $n) => $e(implode(' / ', array_map(fn($t) => $t['fields'][$n], $texts)));
$time = fn(string $value) => substr($value, 11) . ' ' . ContractDocument::date($value);
$row = fn(int $n, string $value) => '<p>' . $n . '. ' . $name($n) . ': <b>' . $e($value) . '</b></p>';
?>
<section class="attestation">
    <?php foreach ($texts as $t): ?><h1><?= $e($t['title']) ?></h1><?php endforeach; ?>
    <p class="center"><?= $label('regulation') ?></p>
    <?php foreach (array_keys($texts[0]['notes']) as $i): ?><p class="center"><?= $e(implode(' / ', array_map(fn($t) => $t['notes'][$i], $texts))) ?></p><?php endforeach; ?>
    <h2><?= $label('part') ?></h2>
    <?= $row(1, $v['company_name']) . $row(2, trim($v['company_address'] . ', Uzbekistan', ', ')) . $row(3, $v['company_phone']) . $row(4, '') . $row(5, $v['company_email']) ?>
    <h2 class="left"><?= $label('undersigned') ?>:</h2>
    <?= $row(6, $v['director']) . $row(7, $texts[0]['position']) ?>
    <h2 class="left"><?= $label('declare') ?>:</h2>
    <?= $row(8, $v['driver_name']) . $row(9, $v['birth_date']) . $row(10, $v['license_number'] ?: $v['passport_number']) ?>
    <?= $row(11, ContractDocument::date($attestation['started'])) . $row(12, $time($attestation['from'])) . $row(13, $time($attestation['to'])) ?>
    <?php foreach (array_keys(ContractDocument::ACTIVITIES) as $n): ?>
        <p class="option"><span class="box"><?= $attestation['activity'] === $n ? '✕' : '' ?></span><span><?= $n ?>. <?= $name($n) ?></span></p>
    <?php endforeach; ?>
    <p class="gap">20. <?= $name(20) ?>: <b><?= $e($attestation['place']) ?></b> &nbsp; <?= $label('date') ?>: <b><?= date('d.m.Y') ?></b></p>
    <div class="sign"><span><?= $label('signature') ?></span><i></i><b><?= $e($v['director']) ?></b></div>
    <p>21. <?= $name(21) ?>.</p>
    <p class="gap">22. <?= $name(22) ?>: <span class="blank"></span> &nbsp; <?= $label('date') ?>: <span class="blank"></span></p>
    <div class="sign"><span><?= $label('driver_signature') ?></span><i></i><b><?= $e($v['driver_short_name']) ?></b></div>
</section>
