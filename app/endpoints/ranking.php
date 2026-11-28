<?php
/**
 * GET /api/public/ranking -> top 10 characters [{name, className, level, resets, masterLevel, guildName}]
 *
 * See GameData::ranking(). Limit per IP: 30 requests a minute.
 */

declare(strict_types=1);

use SimpleWeb\ClientIp;
use SimpleWeb\GameData;
use SimpleWeb\Http;
use SimpleWeb\RateLimiter;

return static function (): never {
    if (!RateLimiter::hit('ranking', ClientIp::get(), 30, 60)) {
        Http::error(429, 'RATE_LIMIT_RANKING', 'Too many requests. Try again later.');
    }

    $ranking = GameData::ranking();
    if ($ranking === null) {
        Http::error(500, 'DATABASE_ERROR', 'The ranking is not available.');
    }

    Http::json(200, $ranking);
};
