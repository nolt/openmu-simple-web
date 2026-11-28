<?php
/**
 * Data of the game server for the pages and the JSON endpoints, read from the OpenMU website API.
 */

declare(strict_types=1);

namespace SimpleWeb;

/**
 * Server status, ranking, character profiles and events, shaped for the site.
 *
 * <remarks>
 * The pages (rendered on the server) and the JSON endpoints under /api/public/ both read the data
 * from here, so both show the same and the API's answers are cached once for both (OpenMuApi).
 * Each function returns null when the API couldn't give the data; the caller decides what to show.
 * </remarks>
 */
final class GameData
{
    /**
     * Names of the known event plugins by their id. The events page picks the icon, colour and order
     * by these names, and the API's name of a plugin may change between OpenMU versions; the id doesn't.
     */
    private const EVENT_NAMES = [
        '548a76cc-242c-441c-bc9d-6c22745a2d72' => 'Red Dragon Invasion',
        '06d18a9e-2919-4c17-9dbc-6e4f7756495c' => 'Golden Invasion',
        '95e68c14-ad87-4b3c-af46-45b8f1c3bc2a' => 'Blood Castle',
        '3ad96a70-ed24-4979-80b8-169e461e548f' => 'Chaos Castle',
        '61c61a58-211e-4d6a-9ea1-d25e0c4a47c5' => 'Devil Square',
        '3ad96a70-ed24-4979-80b8-169e464e545f' => 'Illusion Temple',
        '6542e452-9780-45b8-85ae-4036422e9a6e' => 'Happy Hour',
        '4b5d0f55-5b26-4447-b9c0-c272e5d0a141' => 'White Wizard Invasion',
        'a8f3c2d1-9e74-4ecb-8963-08a3697278c4' => 'Kanturu Refinery Tower',
        '3e8b5c27-9d41-4a6f-b2c8-7f1d6e0a9b34' => 'Crywolf',
        'b7f62fa9-59e6-49e9-b499-0358a14957cf' => 'Castle Siege',
    ];

    /** Display order of the known events; others follow in the order the API gives them. */
    private const EVENT_ORDER = ['Happy Hour', 'Chaos Castle', 'Blood Castle', 'Devil Square', 'Illusion Temple',
        'Red Dragon Invasion', 'Golden Invasion', 'White Wizard Invasion', 'Kanturu Refinery Tower', 'Crywolf', 'Castle Siege'];

    /**
     * Whether the server is online (at least one of its game servers is) and how many players are in
     * the game (null when unknown). From the API's /status (permission "Server status").
     *
     * @return array{online: bool, playerCount: ?int}
     */
    public static function status(): array
    {
        $status = OpenMuApi::cachedGet('/status', 15);
        $online = false;
        foreach (is_array($status) && is_array($status['servers'] ?? null) ? $status['servers'] : [] as $server) {
            $online = $online || (is_array($server) && ($server['isOnline'] ?? false) === true);
        }

        return [
            'online' => $online,
            'playerCount' => is_array($status) && is_int($status['players'] ?? null) ? $status['players'] : null,
        ];
    }

    /**
     * Top 10 characters, from the API's /ranking (permission "Ranking"). The order is the server's:
     * resets, master level, level. Bots and game masters are left out by the server.
     *
     * @return ?list<array{name: string, className: string, level: int, resets: int, masterLevel: int, guildName: ?string}>
     */
    public static function ranking(): ?array
    {
        $ranking = OpenMuApi::cachedGet('/ranking?count=10', 60);
        if (!is_array($ranking)) {
            return null;
        }

        return array_map(static fn (array $entry): array => [
            'name' => (string)($entry['name'] ?? ''),
            'className' => (string)($entry['className'] ?? ''),
            'level' => (int)($entry['level'] ?? 1),
            'resets' => (int)($entry['resets'] ?? 0),
            'masterLevel' => (int)($entry['masterLevel'] ?? 0),
            'guildName' => is_string($entry['guildName'] ?? null) ? $entry['guildName'] : null,
        ], array_values(array_filter($ranking, 'is_array')));
    }

    /**
     * A character with the equipped items, from the API's /characters/{name} (permission
     * "Character"); false when there is no such character, null when the API failed.
     *
     * The items keep the API's shape, which the item tooltip (wwwroot/js/item-tooltip.js) reads as it
     * is. The server shows the saved state, and hides bots and game masters (as not found).
     *
     * @return array{name: string, className: string, level: int, resets: int, masterLevel: int, guildName: ?string, items: list<array>}|false|null
     */
    public static function character(string $name): array|false|null
    {
        // Character names are at most 10 printable ASCII characters; anything else can't exist.
        // A name of dots only ("." or "..") would change the path of the API call.
        $name = trim($name);
        if (!preg_match('/^[\x21-\x7E]{1,10}$/D', $name) || trim($name, '.') === '') {
            return false;
        }

        $character = OpenMuApi::cachedGet('/characters/' . rawurlencode($name), 30);
        if ($character === false || !is_array($character)) {
            return $character === false ? false : null;
        }

        return [
            'name' => (string)($character['name'] ?? $name),
            'className' => (string)($character['className'] ?? ''),
            'level' => (int)($character['level'] ?? 1),
            'resets' => (int)($character['resets'] ?? 0),
            'masterLevel' => (int)($character['masterLevel'] ?? 0),
            'guildName' => is_string($character['guildName'] ?? null) ? $character['guildName'] : null,
            'items' => array_values(array_filter((array)($character['equippedItems'] ?? []), 'is_array')),
        ];
    }

    /**
     * The events with their next start, in display order; null when the API failed.
     *
     * The next start of each event comes from the API's /events (permission "Events"); the timetable,
     * duration and experience multiplier come from the "events" section of the site config, when set.
     * An event running on several game servers is shown once, with its earliest start. Times are in
     * the server time zone (TZ of the container, set by TIMEZ in .env).
     *
     * @return ?list<array{name: string, nextRunUtc: string, countdownSeconds: int, nextRunLocal: string,
     *     timetable: list<string>, durationMinutes: ?int, experienceMultiplier: ?float,
     *     timetableDays?: list<int>, dayOfWeek?: int}>
     */
    public static function events(): ?array
    {
        $servers = OpenMuApi::cachedGet('/events', 30);
        if (!is_array($servers)) {
            return null;
        }

        // The earliest start of each event over all game servers.
        $next = [];
        foreach ($servers as $server) {
            foreach (is_array($server) ? (array)($server['events'] ?? []) : [] as $event) {
                if (!is_array($event) || !is_string($event['nextStartUtc'] ?? null)) {
                    continue;
                }

                try {
                    $start = new \DateTimeImmutable($event['nextStartUtc']);
                } catch (\Exception) {
                    continue;
                }

                $id = strtolower((string)($event['id'] ?? ''));
                $name = self::EVENT_NAMES[$id] ?? (string)($event['name'] ?? $id);
                if (!isset($next[$name]) || $start < $next[$name]) {
                    $next[$name] = $start;
                }
            }
        }

        $zone = new \DateTimeZone(date_default_timezone_get());
        $now = time();
        $details = (array)(Config::site()['events'] ?? []);

        // Crywolf and Castle Siege have their own schedules, which the API doesn't list. When the site
        // config has their weekly timetable (times + days), the next start is worked out from it here.
        foreach ($details as $name => $extra) {
            if (isset($next[$name]) || !is_array($extra)) {
                continue;
            }

            $start = self::nextWeeklyStart($extra, $zone, $now);
            if ($start !== null) {
                $next[$name] = $start;
            }
        }

        $result = [];
        foreach ($next as $name => $start) {
            $name = (string)$name;
            $local = $start->setTimezone($zone);
            $nextLocal = $local->format('H:i');
            $extra = is_array($details[$name] ?? null) ? $details[$name] : [];
            $timetable = array_values(array_filter((array)($extra['timetable'] ?? []), 'is_string'));
            $entry = [
                'name' => $name,
                'nextRunUtc' => $start->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z'),
                'countdownSeconds' => max(0, $start->getTimestamp() - $now),
                'nextRunLocal' => $nextLocal,
                'timetable' => $timetable === [] ? [$nextLocal] : $timetable,
                'durationMinutes' => is_numeric($extra['durationMinutes'] ?? null) ? (int)$extra['durationMinutes'] : null,
                'experienceMultiplier' => is_numeric($extra['experienceMultiplier'] ?? null) ? (float)$extra['experienceMultiplier'] : null,
            ];

            // Weekly events: the day of each timetable entry, and the day of the next start to highlight it.
            $days = array_values(array_filter((array)($extra['days'] ?? []), 'is_int'));
            if ($timetable !== [] && count($days) === count($timetable)) {
                $entry['timetableDays'] = $days;
                $entry['dayOfWeek'] = (int)$local->format('w');
            }

            $result[] = $entry;
        }

        // Events the site doesn't know yet (e.g. a new OpenMU plugin) go after the known ones;
        // usort is stable, so they keep the API's order among themselves.
        $rank = static fn (array $event): int => ($index = array_search($event['name'], self::EVENT_ORDER, true)) === false
            ? count(self::EVENT_ORDER) : $index;
        usort($result, static fn (array $a, array $b): int => $rank($a) <=> $rank($b));

        return $result;
    }

    /**
     * Next start of a weekly event from its configured 'timetable' (HH:MM) and 'days' (0 = Sunday),
     * in the server time zone; null when the entry has no valid weekly timetable.
     */
    private static function nextWeeklyStart(array $extra, \DateTimeZone $zone, int $now): ?\DateTimeImmutable
    {
        $times = (array)($extra['timetable'] ?? []);
        $days = (array)($extra['days'] ?? []);
        if ($times === [] || count($times) !== count($days)) {
            return null;
        }

        $today = (new \DateTimeImmutable('@' . $now))->setTimezone($zone)->setTime(0, 0);
        $best = null;
        foreach ($times as $i => $time) {
            $day = $days[$i] ?? null;
            if (!is_string($time) || !preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $time, $hm) || !is_int($day) || $day < 0 || $day > 6) {
                return null;
            }

            // Days ahead until that weekday; a start earlier today means next week.
            $ahead = ($day - (int)$today->format('w') + 7) % 7;
            $start = $today->modify("+$ahead days")->setTime((int)$hm[1], (int)$hm[2]);
            if ($start->getTimestamp() <= $now) {
                $start = $start->modify('+7 days');
            }

            $best = $best === null || $start < $best ? $start : $best;
        }

        return $best;
    }
}
