<?php
/**
 * Home page: welcome text (its line breaks are kept by the CSS) and server details (from the site config, in the visitor's language),
 * status, players and the download menu (opened by /js/index.js).
 */
$page = ['title' => '', 'containerClass' => 'index-container', 'active' => '/',
    'styles' => ['/css/index.css'], 'scripts' => ['/js/index.js']];

// Home page text of the language; a language without one takes the default language's (or the first).
$site = \SimpleWeb\Config::site();
$content = (array)($site['content'] ?? []);
$text = $content[\SimpleWeb\Lang::current()] ?? $content[$site['defaultLanguage'] ?? ''] ?? (reset($content) ?: []);
$status = \SimpleWeb\GameData::status();
$state = $status['online'] ? 'online' : 'offline';
?>
<div class="index-grid">
    <div class="index-left">
        <div class="index-title" id="welcomeTitle"><?= e($text['welcomeTitle'] ?? '') ?></div>
        <div class="index-text" id="welcomeText"><?= e($text['welcomeText'] ?? '') ?></div>
        <div class="details-list" id="detailsList">
<?php foreach ((array)($text['rows'] ?? []) as $row): ?>
            <div class="details-row">
<?php foreach ((array)$row as $detail): ?>
<?php if (!empty($detail['url'])): ?>
                <li><span class="detail-label"><?= e($detail['label'] ?? '') ?>:</span> <a href="<?= e(safe_url($detail['url'])) ?>" target="_blank" rel="noopener"><?= e($detail['value'] ?? '') ?></a></li>
<?php else: ?>
                <li><span class="detail-label"><?= e($detail['label'] ?? '') ?>:</span> <?= e($detail['value'] ?? '') ?></li>
<?php endif; ?>
<?php endforeach; ?>
            </div>
<?php endforeach; ?>
        </div>
    </div>

    <div class="index-right">
        <div class="index-status-row">
            <div class="index-status">
                <div class="status-dot-box <?= $state ?>" id="indexStatusDot" data-status="dot"></div>
                <div class="status-value <?= $state ?>" id="indexStatusText" data-status="text"><?= t($state) ?></div>
                <div class="status-label"><?= t('srvStatus') ?></div>
            </div>
            <div class="index-status">
                <div class="players-value" id="indexPlayersText" data-players><?= e($status['playerCount'] ?? '---') ?></div>
                <div class="status-label"><?= t('playersOnline') ?></div>
            </div>
        </div>
        <div id="downloadArea" class="dl-area">
            <div class="dlC-wrap" id="dlCWrap">
                <div class="dlC-trigger dl-gold" id="dlCTrigger">
                    <span>⬇ <?= t('dlDownload') ?></span><span class="dlC-caret">▼</span>
                </div>
                <div class="dlC-menu">
<?php foreach ((array)($site['downloads'] ?? []) as $download): ?>
<?php $kind = !empty($download['recommended']) ? 'recommended' : (!empty($download['soon']) ? 'soon' : ''); ?>
                    <a class="dlC-item <?= $kind ?>" href="<?= e(!empty($download['soon']) ? '#' : safe_url($download['url'] ?? '#')) ?>"><span><?= e($download['icon'] ?? '') ?></span> <span><?= e($download['name'] ?? '') ?></span> <?= $kind === 'recommended' ? '<span class="dlC-tag">' . t('dlRecommended') . '</span>' : ($kind === 'soon' ? '<span class="dlC-tag">' . t('dlSoon') . '</span>' : '') ?></a>
<?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
