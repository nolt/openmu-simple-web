<?php
/**
 * English texts of the site (the default and the fallback of every other language).
 *
 * Keys are used by the pages (t('key')) and by their scripts (window.t().key, e.g. the answers of the
 * forms by their code). Values are HTML: a text with "<" has to write it as &lt;.
 * Another language: copy en.php to <code>.php, translate the values and add the code to "languages"
 * in config/site.local.php; a key missing in it falls back to English.
 */

return [
    'title' => 'OpenMU Registration',
    'titleChange' => 'Change Password',
    'rankingTitle' => 'Top 10 Heroes',

    'login' => 'Login',
    'email' => 'Email',
    'pass' => 'Password',
    'confirmPass' => 'Confirm Password',
    'oldPass' => 'Current Password',
    'newPass' => 'New Password',

    'btnReg' => 'Create Account',
    'btnChange' => 'Update Password',

    'placeholderLogin' => 'Account name',
    'placeholderEmail' => 'your@email.com',
    'placeholderPass' => '********',
    'placeholderConfirmPass' => 'Repeat password',

    'connError' => 'Connection error.',
    'processing' => 'Processing...',
    'srvStatus' => 'Server Status',
    'playersOnline' => 'Online Players',
    'dlDownload' => 'Download',
    'dlRecommended' => 'recommended',
    'dlSoon' => 'soon',
    'online' => 'Online',
    'offline' => 'Offline',

    'charName' => 'Character',
    'charClass' => 'Class',
    'charLvl' => 'Level',
    'charMl' => 'Master Level',

    'navStats' => 'Server Stats',
    'navEvents' => 'Events',
    'navHome' => 'Home',
    'navChangePass' => 'Change Password',
    'navRegister' => 'Register Account',
    'navArmory' => 'Armory',
    'navCommands' => 'Commands',

    'commandsTitle' => 'Chat Commands',
    'commandsIntro' => 'Commands available to players. Type them in the in-game chat.',
    'cmdSecStats' => 'Stats',
    'cmdSecReset' => 'Resets',
    'cmdSecChar' => 'Character & Interface',
    'cmdSecSocial' => 'Social',
    'cmdSecHelp' => 'Help',
    'cmdHint' => 'Tip: type /list in-game to see available commands, or /help &lt;command&gt; for syntax.',

    'cmdAddDesc' => 'Adds points to the chosen stat. Stat: <b>str</b> (strength), <b>agi</b> (agility), <b>vit</b> (vitality), <b>ene</b> (energy), <b>cmd</b> (command). E.g. <code>/add str 100</code>.',
    'cmdResetDesc' => 'Performs a character reset (if available).',
    'cmdResetInfoDesc' => 'Shows the cost and rewards for the next reset.',
    'cmdResetStatsDesc' => 'Resets stats to base values and refunds points.',
    'cmdMoveDesc' => 'Teleports to a warp point (e.g. /move Lorencia).',
    'cmdClearInvDesc' => 'Clears the inventory.',
    'cmdNpcDesc' => 'Opens the NPC merchant store.',
    'cmdOpenWareDesc' => 'Opens the warehouse (vault).',
    'cmdOffLevelDesc' => 'Enables offline leveling (MU Helper).',
    'cmdPkClearDesc' => 'Clears your own PK status for a zen fee per kill.',
    'cmdLanguageDesc' => 'Changes the client language.',
    'cmdPostDesc' => 'Sends a blue message visible to all players.',
    'cmdWarDesc' => 'Requests a guild war with another guild.',
    'cmdBattleSoccerDesc' => 'Requests a guild Battle Soccer event.',
    'cmdListDesc' => 'Lists all commands available to you.',
    'cmdHelpDesc' => 'Shows the syntax and arguments of a command.',

    'armoryTitle' => 'Armory',
    'armorySearch' => 'Character name...',
    'armoryBtn' => 'Search',
    'armoryResets' => 'Resets',
    'armoryHint' => 'Search for a character to view their equipment.',
    'armoryNoItems' => 'This character has no equipped items.',
    'ARMORY_NOT_FOUND' => 'Character not found.',
    'RATE_LIMIT_ARMORY' => 'Too many requests. Try again later.',

    'eventsTitle' => 'Upcoming Events',
    'eventsRemaining' => 'remaining',
    'eventsDuration' => 'Duration',
    'eventsMin' => 'min',
    'eventsDays' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
    'eventsXpMult' => 'Experience',
    'eventsShow' => 'Schedule',
    'eventsHide' => 'Hide',
    'eventsNone' => 'No events configured.',

    'INVALID_REQUEST' => 'Invalid request.',
    'RATE_LIMIT_IP' => 'Limit: 1 account per 24h per IP.',
    'INVALID_USERNAME' => 'Invalid username format (3-10 characters, letters and numbers only).',
    'INVALID_PASSWORD_LENGTH' => 'Password must be 8-16 characters long.',
    'INVALID_PASSWORD_CHARS' => 'Use only Latin letters, digits, spaces and common symbols in the password.',
    'INVALID_EMAIL' => 'Invalid email format.',
    'USERNAME_TAKEN' => 'Username is already taken.',
    'PASSWORDS_DO_NOT_MATCH' => 'Passwords do not match.',
    'REGISTRATION_SUCCESS' => 'Account created successfully!',
    'RATE_LIMIT_PASSWORD' => 'Too many attempts. Try again in 15 minutes.',
    'INVALID_OLD_PASSWORD' => 'Incorrect login or current password.',
    'ACCOUNT_ONLINE' => 'Log out of the game first.',
    'OFFLINE_LEVELING' => 'Stop the offline leveling first.',
    'PASSWORD_CHANGE_SUCCESS' => 'Password changed successfully!',
    'RATE_LIMIT_RANKING' => 'Too many requests. Try again later.',
    'RATE_LIMIT' => 'Too many attempts. Try again later.',
    'DATABASE_ERROR' => 'Database error. Please try again later.',
    'SERVER_ERROR' => 'An unexpected server error occurred.',
    'rankingNone' => 'No heroes found.',
    'rankingError' => 'Connection error.',
];
