<?php
/**
 * Chat commands page: the player commands, grouped; the descriptions are texts of the language files
 * (by "desc"), the list itself is here. Only commands which work by default belong here.
 */
$page = ['title' => 'Commands', 'bodyClass' => 'stats-body', 'active' => '/commands',
    'styles' => ['/css/commands.css']];

// [section title key, [[command, arguments, description key], ...]]
$sections = [
    ['cmdSecStats', [
        ['/add', '<stat> <amount>', 'cmdAddDesc'],
    ]],
    ['cmdSecReset', [
        ['/reset', '', 'cmdResetDesc'],
        ['/resetinfo', '', 'cmdResetInfoDesc'],
        ['/resetstats', '', 'cmdResetStatsDesc'],
    ]],
    ['cmdSecChar', [
        ['/move', '<place>', 'cmdMoveDesc'],
        ['/clearinv', '', 'cmdClearInvDesc'],
        ['/npc', '', 'cmdNpcDesc'],
        ['/openware', '', 'cmdOpenWareDesc'],
        ['/offlevel', '', 'cmdOffLevelDesc'],
        ['/pkclear', '', 'cmdPkClearDesc'],
        ['/language', '<code>', 'cmdLanguageDesc'],
    ]],
    ['cmdSecSocial', [
        ['/post', '<text>', 'cmdPostDesc'],
        ['/war', '<guild>', 'cmdWarDesc'],
        ['/battlesoccer', '<guild>', 'cmdBattleSoccerDesc'],
    ]],
    ['cmdSecHelp', [
        ['/list', '', 'cmdListDesc'],
        ['/help', '<command>', 'cmdHelpDesc'],
    ]],
];
?>
<h2><?= t('commandsTitle') ?></h2>
<p class="commands-intro"><?= t('commandsIntro') ?></p>

<div id="commandsContainer">
<?php foreach ($sections as [$titleKey, $commands]): ?>
    <div class="cmd-section">
        <div class="cmd-section-title"><?= t($titleKey) ?></div>
<?php foreach ($commands as [$command, $arguments, $descKey]): ?>
        <div class="cmd-card">
            <div class="cmd-signature">
                <span class="cmd-key"><?= e($command) ?></span><?php if ($arguments !== ''): ?><span class="cmd-args"><?= e($arguments) ?></span><?php endif; ?>

            </div>
            <div class="cmd-desc"><?= t($descKey) ?></div>
        </div>
<?php endforeach; ?>
    </div>
<?php endforeach; ?>
</div>

<div class="cmd-hint" id="cmdHint"><?= t('cmdHint') ?></div>
