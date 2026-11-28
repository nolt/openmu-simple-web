<?php
/**
 * Short functions for the views (app/views/): escaping, texts and links of static files.
 *
 * Global on purpose, so a page view (also an own page of a site) can write <?= e($name) ?> and
 * <?= t('key') ?> without namespaces.
 */

declare(strict_types=1);

/** Text as HTML: "<", "&" and quotes stay text (for content and attribute values). */
function e(mixed $text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Text of a key in the visitor's language. It is HTML from app/lang/ (trusted, may hold <b> or
 * &lt;), so it is written as it is; in an attribute use e(strip_tags(t('key'))).
 */
function t(string $key): string
{
    return \SimpleWeb\Lang::text($key);
}

/**
 * Link of a file in wwwroot/ with its file time ("?v=..."), so browsers load a changed file after an
 * update instead of an old copy from their cache (nginx lets them keep versioned links for good).
 */
function asset(string $path): string
{
    $time = @filemtime(dirname(__DIR__, 2) . '/wwwroot' . $path);
    return $time === false ? $path : $path . '?v=' . $time;
}

/** Web address or site path for a link; anything else (e.g. "javascript:") becomes "#". */
function safe_url(mixed $url): string
{
    $url = (string)$url;
    return preg_match('#^(https?://|/|\#)#i', $url) === 1 ? $url : '#';
}
