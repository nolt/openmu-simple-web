<?php
/**
 * Shared layout of every page: head, the language switch, the page body, the footer navigation and
 * the page's own scripts.
 *
 * Expects from the front controller:
 *   $page   page settings set by the page view (title, bodyClass, containerClass, active, styles,
 *           scripts, bodyEnd, footerNav)
 *   $body   the rendered page body
 *   $route  the path of the page, e.g. "/stats"
 *
 * The texts of the current language are also put into the page as JSON (#site-texts) for the
 * scripts (window.t() in /js/site.js), e.g. the answers of the forms.
 */

declare(strict_types=1);

use SimpleWeb\Config;
use SimpleWeb\Lang;

$site = Config::site();
$language = Lang::current();
$languages = Lang::available();

// Tab title: the one set for this page in the config, else "<siteName> - <page title>".
$siteName = (string)($site['siteName'] ?? 'OpenMU');
$customTitle = $site['pageTitles'][$route] ?? '';
$title = is_string($customTitle) && $customTitle !== ''
    ? $customTitle
    : (($page['title'] ?? '') === '' ? $siteName : $siteName . ' - ' . $page['title']);

// Footer navigation shared by every page (from the config); the current page is left out.
$nav = array_values(array_filter((array)($site['nav'] ?? []), static fn ($link): bool => is_array($link) && count($link) === 3));
$active = $page['active'] ?? null;
if (isset($page['footerNav'])) {
    // The account pages bring their own links.
    $nav = $page['footerNav'];
} elseif ($active === '/') {
    // The home page doubles as the account hub: account links first, then the game pages.
    array_unshift($nav, ['/register', 'navRegister', 'Register Account'], ['/changepass', 'navChangePass', 'Change Password']);
}

// Link of the switch: the same page (with its other query values, e.g. the armory's name) in another language.
// Anything named like a password is left out, so it can't end up in a link (and in logs or the Referer).
$query = array_filter($_GET, static fn ($value, $name): bool => is_string($value) && stripos((string)$name, 'pass') === false,
    ARRAY_FILTER_USE_BOTH);
$switchLink = static fn (string $code): string => '?' . http_build_query(['lang' => $code] + $query);

// JSON_HEX_* keep a "</script>" or a quote in a text from ending the block early.
$textsJson = json_encode(Lang::all(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_HEX_TAG
    | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
?>
<!DOCTYPE html>
<html lang="<?= e($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= e(asset('/style.css')) ?>">
<?php foreach ($page['styles'] ?? [] as $style): ?>
    <link rel="stylesheet" href="<?= e(asset($style)) ?>">
<?php endforeach; ?>
</head>

<body class="<?= e($page['bodyClass'] ?? '') ?>">
    <div class="container <?= e($page['containerClass'] ?? '') ?>">
<?php if (count($languages) > 1): // A single language needs no switch. ?>
        <div class="lang-switch" id="lang-switch">
<?php foreach ($languages as $i => $code): ?>
            <?= $i > 0 ? '| ' : '' ?><a href="<?= e($switchLink($code)) ?>" hreflang="<?= e($code) ?>"><span<?= $code === $language ? ' class="active"' : '' ?>><?= e(strtoupper($code)) ?></span></a>
<?php endforeach; ?>
        </div>
<?php endif; ?>

<?= $body ?>

        <div class="footer-nav">
<?php foreach ($nav as [$href, $key, $label]): ?>
<?php if ($href !== $active): ?>
            <a href="<?= e($href) ?>" class="nav-link"><span><?= Lang::text((string)$key) === (string)$key ? e($label) : t((string)$key) ?></span></a>
<?php endif; ?>
<?php endforeach; ?>
        </div>
    </div>
    <div class="credits">
        <a href="https://github.com/nolt" target="_blank">
            <span>&lt;/&gt; with ❤️ by</span> Nolt
        </a>
    </div>

<?php // Outside .container on purpose: its backdrop-filter would make it the containing block of
      // position:fixed overlays like the armory item tooltip, which must follow the viewport. ?>
<?= $page['bodyEnd'] ?? '' ?>

    <script type="application/json" id="site-texts"><?= $textsJson ?></script>
    <script src="<?= e(asset('/js/site.js')) ?>"></script>
<?php foreach ($page['scripts'] ?? [] as $script): ?>
    <script src="<?= e(asset($script)) ?>"></script>
<?php endforeach; ?>
</body>

</html>
