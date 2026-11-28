<?php
/** Ranking page: top 10 characters (GameData::ranking()). */
$page = ['title' => 'Server Statistics', 'bodyClass' => 'stats-body', 'active' => '/stats'];

$ranking = \SimpleWeb\GameData::ranking();
// Characters at the reset cap of the server get a glowing badge; 0 disables it.
$maxResets = (int)(\SimpleWeb\Config::site()['maxResets'] ?? 0);
?>
<h2><?= t('rankingTitle') ?></h2>

<?php require dirname(__DIR__) . '/partials/server-status.php'; ?>

<table>
    <thead>
        <tr>
            <th style="width: 50px;">#</th>
            <th><?= t('charName') ?></th>
            <th><?= t('charClass') ?></th>
            <th><?= t('charLvl') ?></th>
            <th class="master-level"><?= t('charMl') ?></th>
        </tr>
    </thead>
    <tbody id="rankingBody">
<?php if ($ranking === null): ?>
        <tr><td colspan="5" style="text-align:center; color: #e74c3c;"><?= t('rankingError') ?></td></tr>
<?php elseif ($ranking === []): ?>
        <tr><td colspan="5" style="text-align:center"><?= t('rankingNone') ?></td></tr>
<?php endif; ?>
<?php foreach ($ranking ?? [] as $index => $character): ?>
        <tr>
            <td class="rank-number"><?= $index + 1 ?></td>
            <td class="char-name"><?= e($character['name']) ?></td>
            <td style="color: #aaa; font-size: 0.85rem; font-style: italic;"><?= e($character['className']) ?></td>
            <td style="white-space: nowrap;">
                <span style="color: #fff; font-weight: bold; display: inline-block; width: 32px; text-align: right;"><?= $character['level'] ?></span>
                <span class="reset-badge<?= $maxResets > 0 && $character['resets'] === $maxResets ? ' max-reset' : '' ?>"><?= $character['resets'] ?> RR</span>
            </td>
            <td class="master-level"><?= $character['masterLevel'] ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
