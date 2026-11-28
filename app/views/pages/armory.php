<?php
/**
 * Armory page: class picture and equipped items of a character (searched with ?name=), with in-game
 * item tooltips. The page is rendered here; /js/armory.js only shows the tooltips, built by
 * /js/item-tooltip.js from the character data in #armoryData (Polish texts in item-texts.pl.js).
 * Searches count against the armory limit per IP: 30 a minute, shared with /api/public/armory.
 */
use SimpleWeb\ClientIp;
use SimpleWeb\GameData;
use SimpleWeb\RateLimiter;

$page = ['title' => 'Armory', 'bodyClass' => 'armory-body', 'active' => '/armory',
    'scripts' => ['/js/item-texts.pl.js', '/js/item-tooltip.js', '/js/armory.js'],
    'bodyEnd' => '    <div id="itemTooltip" class="item-tooltip" role="tooltip"></div>' . "\n"];

// Equipment slot layout (paper doll): [slot, column, row, label], 3 columns x 4 rows.
$slots = [
    [8, 1, 1, 'Pet'], [2, 2, 1, 'Helm'], [7, 3, 1, 'Wings'],
    [0, 1, 2, 'Weapon'], [3, 2, 2, 'Armor'], [1, 3, 2, 'Shield'],
    [5, 1, 3, 'Gloves'], [4, 2, 3, 'Pants'], [6, 3, 3, 'Boots'],
    [9, 1, 4, 'Pendant'], [10, 2, 4, 'Ring'], [11, 3, 4, 'Ring'],
];

// Class lines: a later evolution without its own render shows the base class of its line.
$classLines = [
    'dark-wizard' => ['Dark Wizard', 'Soul Master', 'Grand Master'],
    'dark-knight' => ['Dark Knight', 'Blade Knight', 'Blade Master'],
    'fairy-elf' => ['Fairy Elf', 'Muse Elf', 'High Elf'],
    'magic-gladiator' => ['Magic Gladiator', 'Duel Master'],
    'dark-lord' => ['Dark Lord', 'Lord Emperor'],
    'summoner' => ['Summoner', 'Bloody Summoner', 'Dimension Master'],
    'rage-fighter' => ['Rage Fighter', 'Fist Master'],
];

$name = is_string($_GET['name'] ?? null) ? trim($_GET['name']) : '';
$character = null;
$message = 'armoryHint';
$isError = false;
if ($name !== '') {
    $isError = true;
    if (!RateLimiter::hit('armory', ClientIp::get(), 30, 60)) {
        $message = 'RATE_LIMIT_ARMORY';
    } else {
        $found = GameData::character($name);
        $message = $found === false ? 'ARMORY_NOT_FOUND' : ($found === null ? 'rankingError' : '');
        $character = is_array($found) ? $found : null;
        $isError = $character === null;
    }
}

// Class picture: /img/classes/<class-slug>.webp, else the one of the class line, else the placeholder.
$picture = '/img/char-placeholder.svg';
if ($character !== null) {
    $slug = trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($character['className']))), '-');
    foreach (array_merge([$slug], array_keys(array_filter($classLines, static fn (array $line): bool => in_array($character['className'], $line, true)))) as $candidate) {
        if ($candidate !== '' && is_file(dirname(__DIR__, 3) . '/wwwroot/img/classes/' . $candidate . '.webp')) {
            $picture = '/img/classes/' . $candidate . '.webp';
            break;
        }
    }
}

// Items by slot, with their position in the list: the tooltip script finds an item's data by it.
$bySlot = [];
foreach ($character['items'] ?? [] as $index => $item) {
    $bySlot[(int)($item['slot'] ?? -1)] = [$index, $item];
}
?>
<h2><?= t('armoryTitle') ?></h2>

<?php require dirname(__DIR__) . '/partials/server-status.php'; ?>

<form class="armory-search" id="armorySearch" method="get" action="/armory">
    <input type="text" id="charInput" name="name" maxlength="10" autocomplete="off" value="<?= e($name) ?>"
           placeholder="<?= e(strip_tags(t('armorySearch'))) ?>">
    <button type="submit"><?= t('armoryBtn') ?></button>
</form>

<div class="armory-content">
    <!-- Left: character panel (class picture, or the placeholder, + basic info) -->
    <div class="armory-char">
        <img id="charImage" class="armory-char-image<?= $picture !== '/img/char-placeholder.svg' ? ' has-class' : '' ?>"
             src="<?= e(asset($picture)) ?>" alt="<?= e($character['className'] ?? 'Character') ?>">
        <div class="armory-char-info" id="charInfo">
<?php if ($character !== null): ?>
            <div class="armory-char-name"><?= e($character['name']) ?></div>
            <div class="armory-char-class"><?= e($character['className']) ?></div>
            <div class="armory-char-stats">
                <span><?= t('charLvl') ?>: <b><?= $character['level'] ?></b></span>
                <span><?= t('armoryResets') ?>: <b><?= $character['resets'] ?></b></span>
                <span>ML: <b><?= $character['masterLevel'] ?></b></span>
            </div>
<?php endif; ?>
        </div>
    </div>

    <!-- Right: equipped items (paper doll) -->
    <div class="armory-equip" id="armoryEquip">
<?php if ($character === null): ?>
        <p class="armory-message<?= $isError ? ' error' : '' ?>" id="armoryMessage"><?= t($message) ?></p>
<?php else: ?>
<?php if ($character['items'] === []): ?>
        <p class="armory-message"><?= t('armoryNoItems') ?></p>
<?php endif; ?>
        <div class="armory-doll">
<?php foreach ($slots as [$slot, $column, $row, $label]): ?>
<?php $style = "grid-column:$column;grid-row:$row;"; [$index, $item] = $bySlot[$slot] ?? [null, null]; ?>
<?php if ($item === null): ?>
            <div class="armory-slot empty" style="<?= $style ?>"><span class="slot-label"><?= $label ?></span></div>
<?php else: ?>
            <div class="armory-slot filled" style="<?= $style ?>" data-index="<?= (int)$index ?>">
                <img src="<?= e(asset('/img/items/' . basename((string)($item['image'] ?? '')))) ?>" alt="<?= e($item['name'] ?? '') ?>">
                <?= !empty($item['isExcellent']) ? '<span class="badge exc">EXC</span>' : '' ?><?= !empty($item['isAncient']) ? '<span class="badge anc">ANC</span>' : '' ?><?= (int)($item['sockets'] ?? 0) > 0 ? '<span class="badge sock">' . (int)$item['sockets'] . 'S</span>' : '' ?>

            </div>
<?php endif; ?>
<?php endforeach; ?>
        </div>
        <script type="application/json" id="armoryData"><?= json_encode($character, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
            | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
<?php endif; ?>
    </div>
</div>
