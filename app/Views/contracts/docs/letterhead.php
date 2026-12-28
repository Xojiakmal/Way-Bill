<?php /** Blanka boshi. $l — til matni, $v — shu tildagi qiymatlar */ ?>
<header class="letterhead">
    <div><?= $e($l['country']) ?><br><?= $fill('{company_address}') ?><br><b>«<?= $fill('{company_name}') ?>»</b></div>
    <div><?= $e($l['inn']) ?>: <?= $fill('{company_inn}') ?><br><?= $e($l['account']) ?>: <?= $fill('{bank_account}') ?><br><?= $e($l['mfo']) ?>: <?= $fill('{mfo}') ?>, <?= $fill('{bank_name}') ?></div>
</header>
