<?php
/**
 * POST /api/change-password (form: username, oldPassword, newPassword) -> {code, message}
 *
 * Changes the password through the API's PUT /accounts/{login}/password (permission
 * "Change password"). The game server checks the current password, locks the account for 15 minutes
 * after 5 wrong ones (the answer then tells the minutes left), and refuses while the account is in the
 * game or offline leveling, or while a game server can't be asked about it.
 * A wrong login and a wrong password give the same answer, so the form can't be used to find accounts.
 *
 * Limit per IP: 5 attempts per 15 minutes.
 */

declare(strict_types=1);

use SimpleWeb\ClientIp;
use SimpleWeb\Http;
use SimpleWeb\OpenMuApi;
use SimpleWeb\RateLimiter;

return static function (): never {
    Http::requireAjax();
    if (!RateLimiter::hit('password', ClientIp::get(), 5, 900)) {
        Http::error(429, 'RATE_LIMIT_PASSWORD', 'Too many attempts. Try again in 15 minutes.');
    }

    $username = trim(Http::post('username'));
    $oldPassword = Http::post('oldPassword');
    $newPassword = Http::post('newPassword');

    $length = strlen($newPassword);
    if ($length < 8 || $length > 16) {
        Http::error(400, 'INVALID_PASSWORD_LENGTH', 'Password must be 8-16 characters long.');
    }

    if (!preg_match('/^[\x20-\x7E]+$/D', $newPassword)) {
        Http::error(400, 'INVALID_PASSWORD_CHARS', 'The password contains characters the game does not accept.');
    }

    // Logins and passwords the game can't have are wrong anyway; no need to ask the server.
    // A name of dots only ("." or "..") would change the path of the API call.
    if (!preg_match('/^[\x21-\x7E]{1,10}$/D', $username) || trim($username, '.') === ''
        || !preg_match('/^[\x20-\x7E]{1,20}$/D', $oldPassword)) {
        Http::error(401, 'INVALID_OLD_PASSWORD', 'Incorrect login or current password.');
    }

    $result = OpenMuApi::request('PUT', '/accounts/' . rawurlencode($username) . '/password', [
        'currentPassword' => $oldPassword,
        'newPassword' => $newPassword,
    ]);
    $status = is_array($result['data']) ? (string)($result['data']['status'] ?? '') : '';
    switch ($result['status']) {
        case 200:
        case 204:
            Http::error(200, 'PASSWORD_CHANGE_SUCCESS', 'Password changed successfully!');
        case 401:
            // Only a refused password carries a status; a 401 without one means the site's key was refused.
            if ($status === 'Failed') {
                Http::error(401, 'INVALID_OLD_PASSWORD', 'Incorrect login or current password.');
            }

            OpenMuApi::log('password change failed: the API key was refused');
            Http::error(500, 'SERVER_ERROR', 'An unexpected server error occurred.');
        case 409:
            $status === 'OfflineLeveling'
                ? Http::error(409, 'OFFLINE_LEVELING', 'Stop the offline leveling first.')
                : Http::error(409, 'ACCOUNT_ONLINE', 'Log out of the game first.');
        case 429:
            // The lockout of the account; the API tells the seconds left, the page shows them as minutes.
            if ($result['retryAfter'] !== null) {
                Http::json(429, ['code' => 'ACCOUNT_LOCKED', 'message' => 'Too many wrong passwords for this account. Try again later.',
                    'retryMinutes' => max(1, (int)ceil($result['retryAfter'] / 60))]);
            }

            Http::error(429, 'RATE_LIMIT_PASSWORD', 'Too many attempts. Try again in 15 minutes.');
        case 503:
            Http::error(503, 'GAME_SERVER_UNAVAILABLE', 'The game server is not available. Try again later.');
        default:
            OpenMuApi::log('password change failed: HTTP ' . $result['status'] . ' ' . $status);
            Http::error(500, 'SERVER_ERROR', 'An unexpected server error occurred.');
    }
};
