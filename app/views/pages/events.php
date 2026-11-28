<?php
/**
 * Events page: next start, countdown and timetable of each event (GameData::events()).
 * /js/events.js counts the countdowns down and reloads the list from this page every minute.
 */
$page = ['title' => 'Events', 'bodyClass' => 'stats-body', 'active' => '/events',
    'styles' => ['/css/events.css'], 'scripts' => ['/js/events.js']];

// Look of the known events: [CSS class, icon]; others get a calendar.
$styles = [
    'Red Dragon Invasion' => ['event-red-dragon', '🐉'],
    'Golden Invasion' => ['event-golden', '👑'],
    'Blood Castle' => ['event-blood-castle', '🏰'],
    'Chaos Castle' => ['event-chaos-castle', '⚡'],
    'Devil Square' => ['event-devil-square', '👹'],
    'Illusion Temple' => ['event-illusion-temple', '🔮'],
    'Happy Hour' => ['event-happy-hour', '🎉'],
    'White Wizard Invasion' => ['event-white-wizard', '🧙'],
    'Kanturu Refinery Tower' => ['event-kanturu', '🗼'],
    'Crywolf' => ['event-crywolf', '🐺'],
    'Castle Siege' => ['event-castle-siege', '⚔️'],
];

/** Countdown as "[Nd ]HH:MM:SS", like /js/events.js writes it. */
$countdown = static fn (int $seconds): string => ($seconds >= 86400 ? intdiv($seconds, 86400) . 'd ' : '')
    . sprintf('%02d:%02d:%02d', intdiv($seconds % 86400, 3600), intdiv($seconds % 3600, 60), $seconds % 60);

$events = \SimpleWeb\GameData::events();
$dayNames = \SimpleWeb\Lang::all()['eventsDays'] ?? [];
?>
<h2><?= t('eventsTitle') ?></h2>

<?php require dirname(__DIR__) . '/partials/server-status.php'; ?>

<div id="eventsContainer">
<?php if ($events === null): ?>
    <div style="text-align:center;padding:2rem;color:#e74c3c;"><?= t('connError') ?></div>
<?php elseif ($events === []): ?>
    <div style="text-align:center;padding:2rem;color:#888;"><?= t('eventsNone') ?></div>
<?php endif; ?>
<?php foreach ($events ?? [] as $event): ?>
<?php
    [$css, $icon] = $styles[$event['name']] ?? ['', '📅'];
    // Weekly events come with the day of the week (0 = Sunday): Castle Siege only for its single
    // start (dayOfWeek), Crywolf for each timetable entry (timetableDays).
    $dayOf = static fn (int $i): ?int => isset($event['timetableDays']) ? $event['timetableDays'][$i] : ($event['dayOfWeek'] ?? null);
?>
    <div class="event-card <?= $css ?>" data-event="<?= e($event['name']) ?>">
        <div class="event-header">
            <div class="event-name">
                <span class="event-icon"><?= $icon ?></span>
                <?= e($event['name']) ?>

            </div>
<?php if ($event['durationMinutes'] !== null): ?>
            <div class="event-duration"><?= t('eventsDuration') ?>: <?= $event['durationMinutes'] ?> <?= t('eventsMin') ?></div>
<?php endif; ?>
        </div>
<?php if ($event['experienceMultiplier']): ?>
        <div class="event-description"><?= t('eventsXpMult') ?> x<?= number_format($event['experienceMultiplier'], 1, '.', '') ?></div>
<?php endif; ?>
        <div class="event-body">
            <div class="event-left">
                <div class="event-countdown">
                    <div class="countdown-number" data-seconds="<?= $event['countdownSeconds'] ?>"><?= $countdown($event['countdownSeconds']) ?></div>
                    <div class="countdown-label"><?= t('eventsRemaining') ?></div>
                </div>
            </div>
            <div class="event-right">
                <div class="event-timetable">
<?php foreach ($event['timetable'] as $i => $time): ?>
<?php $day = $dayOf($i); $isNext = $time === $event['nextRunLocal'] && $day === ($event['dayOfWeek'] ?? null); ?>
                    <span class="event-time-badge<?= $isNext ? ' next' : '' ?>"><?= $day !== null && isset($dayNames[$day]) ? e($dayNames[$day]) . ' ' : '' ?><?= e($time) ?></span>
<?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
