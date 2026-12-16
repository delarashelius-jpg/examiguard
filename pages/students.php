<section class="page-heading">
    <div><p class="eyebrow">PEOPLE & ENROLLMENTS</p><h1>User management</h1><p class="heading-subtitle">Manage student accounts, professor access, and class enrollment status.</p></div>
</section>
<section class="metric-grid compact-metrics">
    <article class="metric-card metric-card-white compact-metric"><span class="metric-icon"><?= icon('users') ?></span><div><p>Total students</p><strong>1,284</strong></div><small>Across 32 classes</small></article>
    <article class="metric-card metric-card-white compact-metric"><span class="metric-icon"><?= icon('check') ?></span><div><p>Approved</p><strong>1,241</strong></div><small>96.7% of enrollment</small></article>
    <article class="metric-card metric-card-mint compact-metric"><span class="metric-icon"><?= icon('clock') ?></span><div><p>Pending review</p><strong>12</strong></div><small>Awaiting class approval</small></article>
</section>
<section class="panel list-panel">
    <div class="list-toolbar">
        <div><p class="section-kicker">CLASS ROSTERS</p><h2 class="toolbar-title">Student directory</h2></div>
        <div class="toolbar-actions">
            <label class="table-search"><?= icon('search') ?><input type="search" placeholder="Search name or student no." data-table-search></label>
            <select class="select-control" aria-label="Filter by class" data-select-filter="class"><option value="">All classes</option><option>BSIT 2A</option><option>BSIT 3B</option><option>BSCS 2A</option><option>BSIT 1A</option></select>
        </div>
    </div>
    <div class="table-wrap"><table class="data-table full-table">
        <thead><tr><th>Student</th><th>Student number</th><th>Class</th><th>Enrollment</th><th>Account</th><th>Last activity</th></tr></thead>
        <tbody>
        <?php foreach ($demoStudents as $student): ?>
            <tr data-class="<?= e($student['class']) ?>" data-searchable="<?= e(strtolower($student['name'] . ' ' . $student['id'] . ' ' . $student['class'] . ' ' . $student['email'])) ?>">
                <td><div class="person-cell"><span class="avatar avatar-soft"><?= initials($student['name']) ?></span><span><strong><?= e($student['name']) ?></strong><small><?= e($student['email']) ?></small></span></div></td>
                <td><?= e($student['id']) ?></td><td><span class="class-chip"><?= e($student['class']) ?></span></td><td><?= status_badge($student['enrollment']) ?></td><td><?= status_badge($student['accountStatus']) ?></td><td><?= e($student['activity']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table><p class="empty-state" hidden>No students match your search.</p></div>
</section>
<section class="panel list-panel staff-users-panel"><div class="list-toolbar"><div><p class="section-kicker">AUTHORIZED STAFF</p><h2 class="toolbar-title">Professor accounts</h2></div><a class="button button-outline" href="?page=staff-access">View allowlist <?= icon('arrow', 'tiny-icon') ?></a></div><div class="table-wrap"><table class="data-table full-table"><thead><tr><th>Professor</th><th>Institutional email</th><th>Role</th><th>Account status</th></tr></thead><tbody><tr><td><strong>Andrea Mendoza</strong></td><td>mendoza_andrea@plpasig.edu.ph</td><td>Professor</td><td><?= status_badge('Active') ?></td></tr><tr><td><strong>Daniel Ramos</strong></td><td>ramos_daniel@plpasig.edu.ph</td><td>Professor</td><td><?= status_badge('Active') ?></td></tr></tbody></table></div></section>
