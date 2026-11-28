<?php
/**
 * GET /api/public/armory/{name} -> {name, className, level, resets, masterLevel, guildName, items: [...]}
 *
 * See GameData::character(). Limit per IP: 30 requests a minute, shared with the armory page
 * (a made-up name isn't cached, so every one of them is a call of the API).
 */

declare(strict_types=1);

use SimpleWeb\ClientIp;
use SimpleWeb\GameData;
use SimpleWeb\Http;
use SimpleWeb\RateLimiter;

return static function (string $characterName): never {
    if (!RateLimiter::hit('armory', ClientIp::get(), 30, 60)) {
        Http::error(429, 'RATE_LIMIT_ARMORY', 'Too many requests. Try again later.');
    }

    $character = GameData::character($characterName);
    if ($character === false) {
        Http::error(404, 'ARMORY_NOT_FOUND', 'Character not found.');
    }

    if ($character === null) {
        Http::error(500, 'DATABASE_ERROR', 'The armory is not available.');
    }

    Http::json(200, $character);
};
