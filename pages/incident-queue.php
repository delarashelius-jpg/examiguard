<?php
$queueClasses = $requiredRole === 'professor'
    ? array_values(array_filter($demoClasses, static fn(array $class): bool => $class['professor'] === 'Prof. Andrea Mendoza'))
    : $demoClasses;

$incidentTimelineByStudent = [
    'Miguel Santos' => [
        ['event_type' => 'focus_changed', 'occurred_at' => '10:41 AM', 'details' => 'Browser focus left the exam page.'],
        ['event_type' => 'focus_returned', 'occurred_at' => '10:42 AM', 'details' => 'Browser focus returned to the exam page.'],
    ],
    'Alyssa Reyes' => [
        ['event_type' => 'visibility_changed', 'occurred_at' => '10:38 AM', 'details' => 'Exam tab became hidden.'],
        ['event_type' => 'visibility_restored', 'occurred_at' => '10:38 AM', 'details' => 'Student returned to the exam.'],
    ],
    'Ethan Cruz' => [
        ['event_type' => 'connection_interrupted', 'occurred_at' => '10:30 AM', 'details' => 'Exam connection was interrupted.'],
        ['event_type' => 'connection_restored', 'occurred_at' => '10:31 AM', 'details' => 'Connection restored after 24 seconds.'],
    ],
];

$queueIncidents = [];
foreach ($demoIncidents as $index => $incident) {
    $time = '';
    if (preg_match('/·\s*(.+)$/', $incident['detail'], $matches) === 1) {
        $time = $matches[1];
    }
    $queueIncidents[] = [
        'id' => 'incident-' . ($index + 1),
        'section' => 'IT 204',
        'sectionName' => 'BSIT 2A',
        'student' => $incident['student'],
        'initials' => $incident['initials'],
        'rule' => $incident['event'],
        'severity' => $incident['severity'],
        'status' => $incident['status'],
        'exam' => $incident['exam'],
        'metadata' => $incident['detail'],
        'createdAt' => $time,
        'events' => $incidentTimelineByStudent[$incident['student']] ?? [],
    ];
}
?>
<section class="page-heading">
    <div><p class="eyebrow">INCIDENT REVIEW</p><h1><?= $requiredRole === 'admin' ? 'Incident oversight' : 'Incident queue' ?></h1><p class="heading-subtitle">Choose a class section to review its reported activity signals.</p></div>
</section>
<section class="panel incident-section-picker">
    <label for="incident-section-select"><span class="section-kicker">CLASS SECTION</span><strong>Select a section</strong></label>
    <select class="form-control" id="incident-section-select" aria-label="Choose a class section">
        <option value="">Choose a section</option>
        <?php foreach ($queueClasses as $class): ?>
            <option value="<?= e($class['code']) ?>"><?= e($class['section']) ?> · <?= e($class['code']) ?> · <?= e($class['name']) ?></option>
        <?php endforeach; ?>
    </select>
</section>
<div id="incident-queue-results" hidden>
    <aside class="incident-safety-banner" role="note">Automated flags support staff assessment and are not proof of misconduct.</aside>
    <section class="panel list-panel">
        <div class="list-toolbar">
            <div><p class="section-kicker" id="incident-section-label">SELECTED SECTION</p><h2 class="toolbar-title">Incident queue</h2></div>
            <div class="toolbar-actions">
                <select class="select-control" id="incident-severity-filter" aria-label="Filter by severity">
                    <option value="">All severities</option>
                    <option value="review">Review</option>
                    <option value="low">Low</option>
                    <option value="info">Info</option>
                </select>
                <select class="select-control" id="incident-status-filter" aria-label="Filter by incident status">
                    <option value="">All statuses</option>
                    <option value="needs-review">Needs review</option>
                    <option value="reviewed">Reviewed</option>
                    <option value="dismissed">Dismissed</option>
                </select>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table full-table incident-table" id="incident-queue-table">
                <thead><tr><th>Student</th><th>Rule</th><th>Severity</th><th>Status</th><th>Exam</th><th>Created</th><th>Reviewed by</th></tr></thead>
                <tbody>
                    <?php foreach ($queueIncidents as $incident): ?>
                        <?php $timelineJson = json_encode($incident['events'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
                        <tr class="incident-queue-row" data-incident-row tabindex="0" role="button" aria-label="Open incident details for <?= e($incident['student']) ?>: <?= e($incident['rule']) ?>"
                            data-incident-id="<?= e($incident['id']) ?>"
                            data-section-code="<?= e($incident['section']) ?>"
                            data-student="<?= e($incident['student']) ?>"
                            data-rule="<?= e($incident['rule']) ?>"
                            data-severity="<?= e(strtolower($incident['severity'])) ?>"
                            data-status="<?= e(str_replace(' ', '-', strtolower($incident['status']))) ?>"
                            data-exam="<?= e($incident['exam']) ?>"
                            data-created-at="<?= e($incident['createdAt']) ?>"
                            data-metadata="<?= e($incident['metadata']) ?>"
                            data-events="<?= e($timelineJson === false ? '[]' : $timelineJson) ?>"
                            data-review-note=""
                            data-reviewed-by=""
                            data-reviewed-at="">
                            <td><div class="person-cell"><span class="avatar avatar-soft"><?= e($incident['initials']) ?></span><span><strong><?= e($incident['student']) ?></strong><small><?= e($incident['sectionName']) ?></small></span></div></td>
                            <td><strong class="signal-title"><?= e($incident['rule']) ?></strong><small class="signal-detail"><?= e($incident['metadata']) ?></small></td>
                            <td><span class="severity-pill severity-<?= e(strtolower($incident['severity'])) ?>"><?= e($incident['severity']) ?></span></td>
                            <td><span class="status-badge status-<?= e(str_replace(' ', '-', strtolower($incident['status']))) ?>" data-incident-status><span class="status-dot"></span><?= e($incident['status']) ?></span></td>
                            <td><?= e($incident['exam']) ?></td>
                            <td><?= e($incident['createdAt']) ?></td>
                            <td data-incident-reviewer>—</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="empty-state" id="incident-queue-empty" hidden>No incidents match this section and filter.</p>
        </div>
    </section>
</div>
<div class="incident-drawer-backdrop" id="incident-drawer" role="dialog" aria-modal="true" aria-labelledby="incident-drawer-title" hidden>
    <aside class="incident-drawer">
        <header class="incident-drawer-header">
            <div><p class="section-kicker">INCIDENT DETAIL</p><h2 id="incident-drawer-title">Review incident</h2></div>
            <button class="icon-button" type="button" data-incident-drawer-close aria-label="Close incident details"><?= icon('close') ?></button>
        </header>
        <div class="incident-detail-grid">
            <div><span>Rule</span><strong id="incident-detail-rule"></strong></div>
            <div><span>Severity</span><strong id="incident-detail-severity"></strong></div>
            <div><span>Status</span><strong id="incident-detail-status"></strong></div>
            <div><span>Student</span><strong id="incident-detail-student"></strong></div>
            <div><span>Exam</span><strong id="incident-detail-exam"></strong></div>
            <div><span>Created</span><strong id="incident-detail-created"></strong></div>
            <div><span>Metadata</span><strong id="incident-detail-metadata"></strong></div>
        </div>
        <section class="incident-timeline-section">
            <h3>Surrounding activity</h3>
            <ol class="event-timeline" id="incident-event-timeline"></ol>
        </section>
        <form class="incident-review-form" id="incident-review-form">
            <p class="section-kicker">REVIEW</p>
            <label class="field-label" for="incident-review-status">Status</label>
            <select class="form-control" id="incident-review-status" required>
                <option value="needs-review">Needs review</option>
                <option value="reviewed">Reviewed</option>
                <option value="dismissed">Dismissed</option>
            </select>
            <label class="field-label" for="incident-review-note">Review note</label>
            <textarea class="form-control" id="incident-review-note" rows="3" placeholder="Add context for this review" required></textarea>
            <p class="form-message" id="incident-review-message" role="alert" hidden></p>
            <button class="button button-primary button-wide" type="submit">Save review <?= icon('check', 'tiny-icon') ?></button>
        </form>
        <dl class="incident-review-record" id="incident-review-record">
            <div><dt>Reviewer</dt><dd id="incident-reviewed-by">Not reviewed</dd></div>
            <div><dt>Reviewed at</dt><dd id="incident-reviewed-at">—</dd></div>
            <div><dt>Note</dt><dd id="incident-recorded-note">—</dd></div>
        </dl>
    </aside>
</div>
