<?php
/**
 * Language of the visitor and the texts of the site in it (app/lang/<code>.php).
 */

declare(strict_types=1);

namespace SimpleWeb;

/**
 * Picks the language of the request and gives its texts.
 *
 * <remarks>
 * The language is chosen with a link "?lang=<code>" (the switch of the layout), kept in the cookie
 * "lang" for the next pages; without either it is "defaultLanguage" of the site config. Only the
 * languages listed in "languages" which have a file in app/lang/ can be chosen. A key missing in a
 * language takes the English text, so a translation that lags behind an update still shows a text.
 * </remarks>
 */
final class Lang
{
    /** Cookie keeping the chosen language. */
    private const COOKIE = 'lang';

    private static ?string $current = null;

    /** @var array<string, mixed>|null texts of the current language with the English fallback */
    private static ?array $texts = null;

    /**
     * The languages of the site in the order of the switch: those of "languages" with a text file.
     *
     * @return list<string>
     */
    public static function available(): array
    {
        $site = Config::site();
        return array_values(array_filter((array)($site['languages'] ?? ['en']),
            static fn ($code): bool => is_string($code) && preg_match('/^[a-z]{2,3}(-[A-Za-z]{2,4})?$/D', $code) === 1
                && is_file(self::file($code))));
    }

    /**
     * Language of this request. A valid "?lang=" is stored in the cookie, so the following pages
     * keep it; must be called before any output (the layout calls it first).
     */
    public static function current(): string
    {
        if (self::$current !== null) {
            return self::$current;
        }

        $available = self::available();
        $asked = $_GET['lang'] ?? null;
        if (is_string($asked) && in_array($asked, $available, true)) {
            if (($_COOKIE[self::COOKIE] ?? null) !== $asked && !headers_sent()) {
                setcookie(self::COOKIE, $asked, ['expires' => time() + 365 * 86400, 'path' => '/',
                    'samesite' => 'Lax', 'httponly' => true]);
            }

            return self::$current = $asked;
        }

        $saved = $_COOKIE[self::COOKIE] ?? null;
        if (is_string($saved) && in_array($saved, $available, true)) {
            return self::$current = $saved;
        }

        $default = Config::site()['defaultLanguage'] ?? '';
        return self::$current = in_array($default, $available, true) ? $default : ($available[0] ?? 'en');
    }

    /** Text of a key in the current language (HTML, see app/lang/en.php); the key itself when unknown. */
    public static function text(string $key): string
    {
        $value = self::all()[$key] ?? $key;
        return is_string($value) ? $value : $key;
    }

    /**
     * All texts of the current language, with the English ones for missing keys.
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        if (self::$texts === null) {
            $english = self::load('en');
            $code = self::current();
            self::$texts = $code === 'en' ? $english : array_merge($english, self::load($code));
        }

        return self::$texts;
    }

    /** Reads a text file; an empty list when it is missing or broken. */
    private static function load(string $code): array
    {
        $file = self::file($code);
        $texts = is_file($file) ? require $file : [];
        return is_array($texts) ? $texts : [];
    }

    /** Path of the text file of a language. */
    private static function file(string $code): string
    {
        return dirname(__DIR__) . '/lang/' . $code . '.php';
    }
}
