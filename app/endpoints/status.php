<?php
/**
 * GET /api/public/server-status and GET /api/public/online-players -> {"online": bool, "playerCount": int|null}
 *
 * Both paths give the same answer from one cached call of the API's /status (permission "Server
 * status"), so the pages refresh the status and the player count with a single request.
 * The two paths stay for scripts that already use them ("online" was the only field of the first,
 * "playerCount" of the second).
 */

declare(strict_types=1);

use SimpleWeb\GameData;
use SimpleWeb\Http;

return static function (): never {
    Http::json(200, GameData::status());
};
