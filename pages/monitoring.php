<?php
$monitorSections = [
    ['code' => 'IT 204', 'section' => 'BSIT 2A', 'name' => 'Information Assurance', 'exam' => 'Midterm Examination - Data Structures', 'time' => '119:58', 'active' => 3],
    ['code' => 'CS 210', 'section' => 'BSCS 2A', 'name' => 'Web Systems and Technologies', 'exam' => 'Web Systems Midterm', 'time' => '74:31', 'active' => 3],
];
$monitorAttempts = [
    [
        'name' => 'Juan Reyes',
        'initials' => 'JD',
        'remaining' => '119:58',
        'connection' => 'Connected',
        'flags' => 0,
        'events' => [
            ['event_type' => 'attempt_started', 'occurred_at' => '10:00 AM', 'details' => 'Exam attempt started.'],
            ['event_type' => 'heartbeat', 'occurred_at' => '10:15 AM', 'details' => 'Student remained connected to the exam.'],
        ],
    ],
    [
        'name' => 'Miguel Santos',
        'initials' => 'MS',
        'remaining' => '119:58',
        'connection' => 'Connected',
        'flags' => 1,
        'events' => [
            ['event_type' => 'focus_changed', 'occurred_at' => '10:41 AM', 'details' => 'Browser focus left the exam.'],
            ['event_type' => 'focus_changed', 'occurred_at' => '10:42 AM', 'details' => 'Browser focus returned to the exam.'],
        ],
    ],
    [
        'name' => 'Ethan Cruz',
        'initials' => 'EC',
        'remaining' => '119:58',
        'connection' => 'Reconnecting',
        'flags' => 1,
        'events' => [
            ['event_type' => 'connection_interrupted', 'occurred_at' => '10:30 AM', 'details' => 'Exam connection was interrupted.'],
            ['event_type' => 'connection_restored', 'occurred_at' => '10:31 AM', 'details' => 'Connection restored after 24 seconds.'],
        ],
    ],
];
?>
<section class="page-heading">
    <div><p class="eyebrow">LIVE EXAM SESSION</p><h1>Live monitor</h1><p class="heading-subtitle">Select a class section, then choose the examination to monitor.</p></div>
</section>
<section class="panel monitor-selection-panel">
    <div class="monitor-selection-heading"><div><p class="section-kicker">MONITOR SESSION</p><h2>Select a section</h2></div></div>
    <div class="monitor-selection-grid">
        <label>
            <span class="field-label">Class section</span>
            <select class="form-control" id="monitor-section" name="section">
                <option value="">Choose a section</option>
                <?php foreach ($monitorSections as $section): ?>
                    <option value="<?= e($section['code']) ?>"><?= e($section['section']) ?> · <?= e($section['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span class="field-label">Examination</span>
            <select class="form-control" id="monitor-exam" name="exam" disabled>
                <option value="">Choose an examination</option>
            </select>
        </label>
        <button class="button button-primary" type="button" id="monitor-start" disabled>Open live monitor <?= icon('arrow', 'tiny-icon') ?></button>
    </div>
</section>
<div id="monitor-live-content" hidden>
    <section class="panel monitor-exam-summary">
        <div><span>Exam</span><strong id="monitor-exam-name">Midterm Examination - Data Structures</strong></div>
        <div><span>Time remaining</span><strong id="monitor-time">119:58</strong></div>
        <div><span>Active students</span><strong id="monitor-active-count">3</strong></div>
    </section>
    <section class="panel monitor-seat-panel">
        <div class="monitor-seat-heading">
            <div><strong><?= icon('grid') ?> Seat plan</strong></div>
            <div class="seat-legend"><span><i class="legend-square legend-active"></i> Active</span><span><i class="legend-square legend-focus"></i> Focus flag</span><span><i class="legend-square legend-connection"></i> Connection flag</span><span><i class="legend-square legend-empty"></i> Empty</span></div>
        </div>
        <div class="seat-plan" id="monitor-seat-plan">
            <?php for ($row = 0; $row < 5; $row++): ?>
                <div class="seat-row">
                    <?php for ($bank = 0; $bank < 2; $bank++): ?>
                        <div class="seat-bank">
                            <?php for ($column = 0; $column < 4; $column++): ?>
                                <?php $seat = ($row * 8) + ($bank * 4) + $column + 1; $isActiveSeat = $seat === 1; ?>
                                <?php
                                $flag = $seat === 2
                                    ? ['type' => 'focus', 'initials' => 'MS', 'name' => 'Miguel', 'student' => 'Miguel Santos', 'title' => 'Tab / focus changed', 'detail' => 'Repeated browser focus changes', 'time' => '10:42 AM']
                                    : ($seat === 3
                                        ? ['type' => 'connection', 'initials' => 'EC', 'name' => 'Ethan', 'student' => 'Ethan Cruz', 'title' => 'Connection interrupted', 'detail' => 'Reconnected after 24 seconds', 'time' => '10:31 AM']
                                        : null);
                                $seatLabel = $isActiveSeat ? 'Juan' : ($flag['name'] ?? 'Empty');
                                $seatInitials = $isActiveSeat ? 'JD' : ($flag['initials'] ?? sprintf('%02d', $seat));
                                ?>
                                <?php if ($flag): ?>
                                    <div class="seat-position seat-position-near-left">
                                        <button class="seat-card is-flagged is-<?= e($flag['type']) ?>-flag" type="button" data-seat-event aria-haspopup="dialog" aria-expanded="false" aria-controls="seat-event-<?= $seat ?>" aria-label="<?= e($seatLabel . ': ' . $flag['title']) ?>">
                                            <strong><?= e($seatInitials) ?></strong><span><?= e($seatLabel) ?></span><b><?= $flag['type'] === 'focus' ? 'Focus' : 'Connection' ?></b>
                                        </button>
                                        <div class="seat-event-popover" id="seat-event-<?= $seat ?>" role="dialog" aria-labelledby="seat-event-title-<?= $seat ?>" hidden>
                                            <strong id="seat-event-title-<?= $seat ?>"><?= e($flag['student'] . ' · ' . $flag['title']) ?></strong>
                                            <span><?= e($flag['detail']) ?></span>
                                            <small><?= e($flag['time']) ?></small>
                                            <p>Signal for staff review, not proof of misconduct.</p>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="seat-position">
                                        <button class="seat-card <?= $isActiveSeat ? 'is-active' : 'is-empty' ?>" type="button" <?= $isActiveSeat ? 'aria-label="Juan, active"' : 'disabled aria-label="Empty seat ' . $seat . '"' ?>>
                                            <strong><?= e($seatInitials) ?></strong><span><?= e($seatLabel) ?></span>
                                            <?php if ($isActiveSeat): ?><b>3</b><?php endif; ?>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            <?php endfor; ?>
        </div>
    </section>
    <section class="panel list-panel monitor-attempts-panel">
        <div class="list-toolbar">
            <div><p class="section-kicker">CURRENT SESSION</p><h2 class="toolbar-title">In-progress attempts</h2></div>
            <span class="demo-session-label"><?= icon('info', 'tiny-icon') ?> Demo session data</span>
        </div>
        <div class="table-wrap">
            <table class="data-table full-table" id="monitor-attempts-table">
                <thead><tr><th>Student</th><th>Time remaining</th><th>Connection</th><th>Open flags</th></tr></thead>
                <tbody>
                    <?php foreach ($monitorAttempts as $attempt): ?>
                        <?php $attemptEventsJson = json_encode($attempt['events'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
                        <tr class="monitor-attempt-row" data-attempt-row tabindex="0" role="button" aria-label="View recent activity for <?= e($attempt['name']) ?>" data-student="<?= e($attempt['name']) ?>" data-time="<?= e($attempt['remaining']) ?>" data-connection="<?= e($attempt['connection']) ?>" data-flags="<?= e((string)$attempt['flags']) ?>" data-events="<?= e($attemptEventsJson === false ? '[]' : $attemptEventsJson) ?>">
                            <td><div class="person-cell"><span class="avatar avatar-soft"><?= e($attempt['initials']) ?></span><span><strong><?= e($attempt['name']) ?></strong></span></div></td>
                            <td><?= e($attempt['remaining']) ?></td>
                            <td><span class="connection-state <?= $attempt['connection'] === 'Connected' ? 'is-connected' : 'is-reconnecting' ?>"><?= e($attempt['connection']) ?></span></td>
                            <td><span class="flag-count <?= $attempt['flags'] > 0 ? 'has-flags' : '' ?>"><?= e((string)$attempt['flags']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<div class="monitor-drawer-backdrop" id="attempt-drawer" role="dialog" aria-modal="true" aria-labelledby="attempt-drawer-title" hidden>
    <aside class="monitor-drawer">
        <header class="monitor-drawer-header">
            <div><p class="section-kicker">ATTEMPT ACTIVITY</p><h2 id="attempt-drawer-title">Student activity</h2></div>
            <button class="icon-button" type="button" data-attempt-drawer-close aria-label="Close activity details"><?= icon('close') ?></button>
        </header>
        <div class="attempt-drawer-summary">
            <strong id="attempt-drawer-student"></strong>
            <span><span id="attempt-drawer-time"></span> remaining</span>
            <span id="attempt-drawer-connection"></span>
            <span><span id="attempt-drawer-flags"></span> open flags</span>
        </div>
        <section class="attempt-timeline-section">
            <h3>Recent event timeline</h3>
            <ol class="event-timeline" id="attempt-event-timeline"></ol>
        </section>
        <p class="drawer-disclaimer">Activity signals provide context for staff review and are not proof of misconduct.</p>
    </aside>
</div>
<section class="monitor-footnote"><?= icon('info') ?><p>Only browser events permitted by the exam’s monitoring notice are represented. This prototype does not observe or record device activity.</p></section>
