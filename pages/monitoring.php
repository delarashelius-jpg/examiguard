<section class="page-heading heading-with-action">
    <div><p class="eyebrow"><span class="live-indicator"></span> LIVE EXAM SESSION</p><h1>Activity review</h1><p class="heading-subtitle">Observe session signals and make decisions with context.</p></div>
</section>
<section class="monitoring-banner">
    <span class="banner-icon"><?= icon('shield') ?></span>
    <div><strong>Flags are prompts for human review, not proof of misconduct.</strong><p>Browser focus and connection signals can have many causes. Review the timeline before taking any action.</p></div>
    <a href="#incident-queue">Review queue <?= icon('arrow', 'tiny-icon') ?></a>
</section>
<section class="monitor-stat-grid">
    <article class="monitor-stat"><span class="monitor-stat-label"><i class="live-pulse"></i> In progress</span><strong>32</strong><small>of 38 enrolled students</small></article>
    <article class="monitor-stat"><span class="monitor-stat-label">Connection status</span><strong>31 <span class="stat-unit">online</span></strong><small>1 reconnecting</small></article>
    <article class="monitor-stat"><span class="monitor-stat-label">Flags for review</span><strong>3</strong><small>Across 2 students</small></article>
</section>
<section class="panel list-panel" id="incident-queue">
    <div class="list-toolbar">
        <div><p class="section-kicker">INTRODUCTION TO INFORMATION ASSURANCE · BSIT 2A</p><h2 class="toolbar-title">Activity review queue</h2></div>
        <div class="toolbar-actions"><select class="select-control" aria-label="Filter by review status" data-select-filter="reviewStatus"><option value="">All activity</option><option value="needs review">Needs review</option><option value="reviewed">Reviewed</option></select><button class="button button-outline" type="button" data-export-table="incident-table"><?= icon('download') ?> Export</button></div>
    </div>
    <div class="table-wrap"><table class="data-table full-table" id="incident-table">
        <thead><tr><th>Student</th><th>Activity signal</th><th>Severity</th><th>Time</th><th>Review status</th><th><span class="sr-only">Action</span></th></tr></thead>
        <tbody>
        <?php foreach ($demoIncidents as $incident): ?>
            <tr data-review-status="<?= e(strtolower($incident['status'])) ?>" data-searchable="<?= e(strtolower($incident['student'] . ' ' . $incident['event'] . ' ' . $incident['severity'] . ' ' . $incident['status'])) ?>">
                <td><div class="person-cell"><span class="avatar avatar-soft"><?= e($incident['initials']) ?></span><span><strong><?= e($incident['student']) ?></strong><small>Introduction to Information Assurance</small></span></div></td>
                <td><strong class="signal-title"><?= e($incident['event']) ?></strong><small class="signal-detail"><?= e($incident['detail']) ?></small></td>
                <td><span class="severity-pill severity-<?= e(strtolower($incident['severity'])) ?>"><?= e($incident['severity']) ?></span></td>
                <td><?= e(substr($incident['detail'], strrpos($incident['detail'], '·') + 2)) ?></td>
                <td><?= status_badge($incident['status']) ?></td>
                <td><button class="button button-small button-quiet" type="button" data-review-toggle>Review</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table><p class="empty-state" hidden>No activity matches your search.</p></div>
</section>
<section class="monitor-footnote"><?= icon('info') ?><p>Only browser events permitted by the exam’s monitoring notice are represented. This prototype does not observe or record device activity.</p></section>
