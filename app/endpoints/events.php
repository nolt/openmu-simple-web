<?php
/**
 * GET /api/public/events -> the events of the events page, in display order
 *   [{name, nextRunUtc, countdownSeconds, nextRunLocal, timetable, durationMinutes, experienceMultiplier,
 *     [timetableDays, dayOfWeek]}]
 *
 * See GameData::events(). Limit per IP: 30 requests a minute.
 */

declare(strict_types=1);

use SimpleWeb\ClientIp;
use SimpleWeb\GameData;
use SimpleWeb\Http;
use SimpleWeb\RateLimiter;

return static function (): never {
    if (!RateLimiter::hit('events', ClientIp::get(), 30, 60)) {
        Http::error(429, 'RATE_LIMIT_RANKING', 'Too many requests. Try again later.');
    }

    $events = GameData::events();
    if ($events === null) {
        Http::error(500, 'DATABASE_ERROR', 'The events are not available.');
    }

    Http::json(200, $events);
};
