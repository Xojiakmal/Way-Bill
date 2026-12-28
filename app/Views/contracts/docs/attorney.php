<?php
/** Ishonchnoma. Ikki tilda bo'lsa, ikkalasi bitta varaqda turadi: blanka boshi bir marta chiqadi. */
foreach ($langs as $i => $lang):
    [$l, $v, $fill] = $forLang($lang);
    $t = $l['attorney'];
    if ($i === 0): ?>
        <?php require __DIR__ . '/letterhead.php'; ?>
        <p class="number"><?= $fill('{contract_date}') ?><br>№ <?= $e($contract['full_number']) ?></p>
    <?php endif; ?>
    <section lang="<?= $lang ?>" class="attorney">
        <h1><?= $e($t['title']) ?></h1>
        <?php foreach ($t['text'] as $paragraph): ?><p class="indent"><?= $fill($paragraph) ?></p><?php endforeach; ?>
        <div class="sign"><span><?= $e($t['driver_sign']) ?></span><i></i><b><?= $fill('{driver_short_name}') ?></b></div>
        <div class="sign"><span><?= $fill($t['head_sign']) ?></span><i></i><b><?= $fill('{director}') ?></b></div>
        <p><b><?= $fill($t['valid']) ?></b></p>
    </section>
<?php endforeach; ?>
