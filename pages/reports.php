<?php $allExamsPage = $requiredRole === 'admin' ? 'admin-exams' : 'exams'; ?>
<section class="page-heading heading-with-action">
    <div><p class="eyebrow">INSIGHTS & OUTCOMES</p><h1>Reports</h1><p class="heading-subtitle">Understand participation and results across your academic workspace.</p></div>
    <button class="button button-primary" type="button" data-export-table="report-table"><?= icon('download') ?> Export CSV</button>
</section>
<section class="report-filter-row">
    <span class="filter-label">Reporting period: This semester</span>
    <label class="filter-label">Class section<select class="select-control" data-select-filter="class"><option value="">All classes</option><option>BSIT 2A</option><option>BSIT 3B</option><option>BSCS 2A</option></select></label>
    <span class="report-updated"><?= icon('clock', 'tiny-icon') ?> Updated today at 9:42 AM</span>
</section>
<section class="report-metrics">
    <article class="report-metric"><div><span>Exams completed</span><span class="metric-icon"><?= icon('clipboard') ?></span></div><strong>18</strong><small><b>+3</b> compared to last term</small></article>
    <article class="report-metric"><div><span>Average participation</span><span class="metric-icon"><?= icon('users') ?></span></div><strong>87<span>%</span></strong><small><b>+4.2%</b> compared to last term</small></article>
    <article class="report-metric"><div><span>Average score</span><span class="metric-icon"><?= icon('chart') ?></span></div><strong>78<span>%</span></strong><small>Across released results</small></article>
    <article class="report-metric"><div><span>Activity for review</span><span class="metric-icon metric-icon-alert"><?= icon('shield') ?></span></div><strong>7</strong><small>Requires staff context</small></article>
</section>
<section class="report-panels">
    <article class="panel report-chart-panel">
        <div class="panel-heading"><div><p class="section-kicker">COMPLETION OVER TIME</p><h2>Exam participation</h2><p class="panel-subtitle">Students who submitted, by week.</p></div><span class="date-chip">This semester <?= icon('chevron', 'tiny-icon') ?></span></div>
        <div class="chart-legend"><span><i></i> Completed</span><span><i></i> Enrolled</span></div>
        <div class="bar-chart" role="img" aria-label="Weekly completed exams: 68, 74, 62, 86, 79, 94, 88, 100 percent">
            <?php foreach ([68, 74, 62, 86, 79, 94, 88, 100] as $i => $value): ?>
                <div class="bar-group"><div class="bar-pair"><span class="chart-bar chart-bar-mint" style="--height:<?= $value ?>%"></span><span class="chart-bar chart-bar-pale" style="--height:<?= min(100, $value + 10) ?>%"></span></div><small>W<?= $i + 1 ?></small></div>
            <?php endforeach; ?>
        </div>
        <div class="chart-axis"><span>Aug 18</span><span>Sep 15</span><span>Oct 13</span><span>Nov 10</span></div>
    </article>
    <article class="panel report-chart-panel score-panel">
        <div class="panel-heading"><div><p class="section-kicker">OUTCOMES</p><h2>Score distribution</h2><p class="panel-subtitle">Released examination results.</p></div></div>
        <div class="score-visual"><div class="score-ring"><div><strong>78<span>%</span></strong><small>class average</small></div></div><div class="score-legend"><span><i class="legend-mint"></i> 80–100 <b>42%</b></span><span><i class="legend-blue"></i> 60–79 <b>38%</b></span><span><i class="legend-soft"></i> Below 60 <b>20%</b></span></div></div>
    </article>
</section>
<section class="panel list-panel report-table-panel">
    <div class="list-toolbar"><div><p class="section-kicker">LATEST RESULTS</p><h2 class="toolbar-title">Examination summary</h2></div><a class="button button-quiet" href="?page=<?= e($allExamsPage) ?>">View all exams <?= icon('arrow', 'tiny-icon') ?></a></div>
    <div class="table-wrap"><table class="data-table full-table" id="report-table">
        <thead><tr><th>Examination</th><th>Class</th><th>Participants</th><th>Average score</th><th>Completion</th></tr></thead>
        <tbody><tr data-class="BSCS 2A"><td><strong>Web Systems and Technologies</strong></td><td>BSCS 2A</td><td>41 / 42</td><td>82%</td><td><span class="completion-cell"><span><i style="width:97%"></i></span>97%</span></td></tr><tr data-class="BSIT 1A"><td><strong>Network Fundamentals Quiz</strong></td><td>BSIT 1A</td><td>36 / 36</td><td>76%</td><td><span class="completion-cell"><span><i style="width:100%"></i></span>100%</span></td></tr><tr data-class="BSIT 2B"><td><strong>Data Structures: Quiz 2</strong></td><td>BSIT 2B</td><td>39 / 41</td><td>74%</td><td><span class="completion-cell"><span><i style="width:95%"></i></span>95%</span></td></tr></tbody>
    </table></div>
</section>
