<?php
/**
 * Small server status line of the inner pages (ranking, armory, events): dot + Online/Offline.
 * Rendered with the current status; /js/site.js refreshes it while the page is open.
 */
$status = \SimpleWeb\GameData::status();
$state = $status['online'] ? 'online' : 'offline';
?>
<div class="server-status" id="serverStatus">
    <span class="status-dot <?= $state ?>" id="statusDot" data-status="dot"></span>
    <span id="statusText" data-status="text"><?= t($state) ?></span>
</div>
