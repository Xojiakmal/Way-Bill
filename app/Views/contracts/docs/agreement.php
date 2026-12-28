<?php
/** Mehnat va ijara shartnomasi bir xil tuzilgan: kirish qismi, bo'limlar, tomonlar imzosi. $type — labor yoki lease */
[$l, $v, $fill] = $forLang($lang);
$t = $l[$type];
$fill = fn(string $text) => \App\Models\ContractDocument::fill(str_replace('{trailer}', $v['trailer_plate'] || $v['trailer_model'] ? $l['trailer'] : $l['no_trailer'], $text), $v + [
    'number' => $type === 'labor' ? $contract['labor_full_number'] : $contract['full_number'],
    'company_role' => $t['company_role'],
    'driver_role' => $t['driver_role'],
]);
?>
<section lang="<?= $lang ?>" class="agreement">
    <h1><?= $fill($t['title']) ?></h1>
    <div class="place"><span><?= $fill('{place}') ?></span><span><?= $fill('{contract_date}') ?></span></div>
    <?php if ($t['preamble_title']): ?><h2><?= $e($t['preamble_title']) ?></h2><?php endif; ?>
    <p class="indent"><?= $fill($l['preamble']) ?></p>

    <?php foreach ($t['sections'] as $i => [$sectionTitle, $clauses]): ?>
        <?php // Imzolar alohida varaqda qolmasin: oxirgi bo'lim ular bilan birga ko'chadi
        if ($i === array_key_last($t['sections'])) echo '<div class="parties">'; ?>
        <h2><?= $e($sectionTitle) ?></h2>
        <?php foreach ($clauses as [$clause, $items]): ?>
            <p class="clause"><?= $fill($clause) ?></p>
            <?php if ($items): ?><ul><?php foreach ($items as $item): ?><li><?= $fill($item) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>

        <h2><?= $e($l['parties']) ?></h2>
        <div class="columns">
            <div>
                <b><?= $e($t['company_role']) ?></b><br>
                «<?= $fill('{company_name}') ?>»<br>
                <?= $e($l['address']) ?>: <?= $fill('{company_address}') ?><br>
                <?= $e($l['inn']) ?>: <?= $fill('{company_inn}') ?><br>
                <?= $e($l['account']) ?>: <?= $fill('{bank_account}') ?><br>
                <?= $e($l['mfo']) ?>: <?= $fill('{mfo}') ?>, <?= $fill('{bank_name}') ?>
                <p class="line"><?= $e($l['director']) ?> <i></i> <b><?= $fill('{director}') ?></b></p>
                <small><?= $e($l['stamp']) ?></small>
            </div>
            <div>
                <b><?= $e($t['driver_role']) ?></b><br>
                <?= $fill('{driver_name}') ?><br>
                <?= $e($l['address']) ?>: <?= $fill('{driver_address}') ?><br>
                <?= $e($l['passport']) ?>: <?= $fill('{passport_number}') ?>, <?= $e($l['issued']) ?> <?= $fill('{passport_issuer}') ?>, <?= $fill('{passport_date}') ?>
                <p class="line"><i></i> <b><?= $fill('{driver_short_name}') ?></b></p>
                <small><?= $e($l['signature']) ?></small>
            </div>
        </div>
    </div>
</section>
