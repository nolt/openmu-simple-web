<?php
/**
 * Polish texts of the site.
 *
 * Keys are used by the pages (t('key')) and by their scripts (window.t().key, e.g. the answers of the
 * forms by their code). Values are HTML: a text with "<" has to write it as &lt;.
 * Another language: copy en.php to <code>.php, translate the values and add the code to "languages"
 * in config/site.local.php; a key missing in it falls back to English.
 */

return [
    'title' => 'Rejestracja OpenMU',
    'titleChange' => 'Zmiana Hasła',
    'rankingTitle' => 'Ranking Top 10',

    'login' => 'Login',
    'email' => 'Email',
    'pass' => 'Hasło',
    'confirmPass' => 'Potwierdź Hasło',
    'oldPass' => 'Obecne Hasło',
    'newPass' => 'Nowe Hasło',

    'btnReg' => 'Stwórz Konto',
    'btnChange' => 'Zaktualizuj Hasło',

    'placeholderLogin' => 'Nazwa konta',
    'placeholderEmail' => 'twoj@email.pl',
    'placeholderPass' => '********',
    'placeholderConfirmPass' => 'Powtórz hasło',

    'connError' => 'Błąd połączenia.',
    'processing' => 'Przetwarzanie...',
    'srvStatus' => 'Status Serwera',
    'playersOnline' => 'Graczy Online',
    'dlDownload' => 'Pobierz',
    'dlRecommended' => 'zalecane',
    'dlSoon' => 'wkrótce',
    'online' => 'Dostępny',
    'offline' => 'Niedostępny',

    'charName' => 'Postać',
    'charClass' => 'Klasa',
    'charLvl' => 'Poziom',
    'charMl' => 'Master Level',

    'navStats' => 'Statystyki Serwera',
    'navEvents' => 'Wydarzenia',
    'navHome' => 'Strona Główna',
    'navChangePass' => 'Zmień Hasło',
    'navRegister' => 'Zarejestruj Konto',
    'navArmory' => 'Zbrojownia',
    'navCommands' => 'Komendy',

    'commandsTitle' => 'Komendy Czatu',
    'commandsIntro' => 'Lista komend dostępnych dla graczy. Wpisz je na czacie w grze.',
    'cmdSecStats' => 'Statystyki',
    'cmdSecReset' => 'Resety',
    'cmdSecChar' => 'Postać i interfejs',
    'cmdSecSocial' => 'Społeczność',
    'cmdSecHelp' => 'Pomoc',
    'cmdHint' => 'Wskazówka: w grze wpisz /list, aby zobaczyć dostępne komendy, lub /help &lt;komenda&gt;, aby poznać składnię.',

    'cmdAddDesc' => 'Dodaje punkty wybranej statystyki. Stat: <b>str</b> (siła), <b>agi</b> (zręczność), <b>vit</b> (witalność), <b>ene</b> (energia), <b>cmd</b> (dowodzenie). Np. <code>/add str 100</code>.',
    'cmdResetDesc' => 'Wykonuje reset postaci (jeśli dostępny).',
    'cmdResetInfoDesc' => 'Pokazuje koszt i nagrody za następny reset.',
    'cmdResetStatsDesc' => 'Resetuje statystyki do bazowych i zwraca punkty.',
    'cmdMoveDesc' => 'Teleportuje do punktu warp (np. /move Lorencia).',
    'cmdClearInvDesc' => 'Czyści ekwipunek.',
    'cmdNpcDesc' => 'Otwiera okno sklepu NPC (handlarza).',
    'cmdOpenWareDesc' => 'Otwiera magazyn (vault).',
    'cmdOffLevelDesc' => 'Włącza levelowanie offline (MU Helper).',
    'cmdPkClearDesc' => 'Zdejmuje status PK z Twojej postaci za opłatą w zen za każde zabójstwo.',
    'cmdLanguageDesc' => 'Zmienia język klienta.',
    'cmdPostDesc' => 'Wysyła niebieski komunikat widoczny dla wszystkich graczy.',
    'cmdWarDesc' => 'Wysyła żądanie wojny gildii z inną gildią.',
    'cmdBattleSoccerDesc' => 'Żądanie eventu Battle Soccer (piłka gildii).',
    'cmdListDesc' => 'Wypisuje wszystkie komendy dostępne dla Ciebie.',
    'cmdHelpDesc' => 'Pokazuje składnię i argumenty wybranej komendy.',

    'armoryTitle' => 'Zbrojownia',
    'armorySearch' => 'Nazwa postaci...',
    'armoryBtn' => 'Szukaj',
    'armoryResets' => 'Resety',
    'armoryHint' => 'Wyszukaj postać, aby zobaczyć jej ekwipunek.',
    'armoryNoItems' => 'Ta postać nie ma założonego ekwipunku.',
    'ARMORY_NOT_FOUND' => 'Nie znaleziono postaci.',
    'RATE_LIMIT_ARMORY' => 'Zbyt wiele zapytań. Spróbuj ponownie później.',

    'eventsTitle' => 'Nadchodzące Wydarzenia',
    'eventsRemaining' => 'pozostało',
    'eventsDuration' => 'Czas trwania',
    'eventsMin' => 'min',
    'eventsDays' => ['Nd', 'Pn', 'Wt', 'Śr', 'Cz', 'Pt', 'So'],
    'eventsXpMult' => 'Doświadczenie',
    'eventsShow' => 'Harmonogram',
    'eventsHide' => 'Ukryj',
    'eventsNone' => 'Brak skonfigurowanych wydarzeń.',

    'INVALID_REQUEST' => 'Nieprawidłowe żądanie.',
    'RATE_LIMIT_IP' => 'Limit 1 konta na 24h dla tego IP.',
    'INVALID_USERNAME' => 'Zły format loginu (3-10 znaków, tylko litery i cyfry).',
    'INVALID_PASSWORD_LENGTH' => 'Hasło musi mieć 8-16 znaków.',
    'INVALID_PASSWORD_CHARS' => 'Hasło może zawierać tylko litery łacińskie, cyfry, spacje i typowe symbole.',
    'INVALID_EMAIL' => 'Nieprawidłowy format email.',
    'USERNAME_TAKEN' => 'Login jest już zajęty.',
    'PASSWORDS_DO_NOT_MATCH' => 'Hasła nie są zgodne.',
    'REGISTRATION_SUCCESS' => 'Konto utworzone pomyślnie!',
    'RATE_LIMIT_PASSWORD' => 'Zbyt wiele prób. Spróbuj ponownie za 15 minut.',
    'INVALID_OLD_PASSWORD' => 'Nieprawidłowy login lub obecne hasło.',
    'ACCOUNT_ONLINE' => 'Najpierw wyloguj się z gry.',
    'OFFLINE_LEVELING' => 'Najpierw wyłącz levelowanie offline.',
    'PASSWORD_CHANGE_SUCCESS' => 'Hasło zostało zmienione!',
    'RATE_LIMIT_RANKING' => 'Zbyt wiele zapytań. Spróbuj ponownie później.',
    'RATE_LIMIT' => 'Zbyt wiele prób. Spróbuj ponownie później.',
    'DATABASE_ERROR' => 'Błąd bazy danych. Spróbuj ponownie później.',
    'SERVER_ERROR' => 'Wystąpił nieoczekiwany błąd serwera.',
    'rankingNone' => 'Brak bohaterów.',
    'rankingError' => 'Błąd połączenia.',
];
