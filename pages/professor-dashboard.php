<section class="page-heading heading-with-action">
    <div><p class="eyebrow">PROFESSOR WORKSPACE</p><h1>Teaching overview</h1><p class="heading-subtitle">A summary of your classes and assessment work.</p></div>
    <a class="button button-primary" href="?page=exams#new-exam"><?= icon('plus') ?> Create examination</a>
</section>
<section class="dashboard-empty-grid" aria-label="Professor dashboard">
    <article class="panel dashboard-empty-card">
        <p class="section-kicker">TEACHING</p><h2>Assigned classes</h2>
        <p class="empty-state">No class records are available in this UI prototype.</p>
        <a class="panel-link" href="?page=professor-classes">View classes <?= icon('arrow', 'tiny-icon') ?></a>
    </article>
    <article class="panel dashboard-empty-card">
        <p class="section-kicker">ASSESSMENTS</p><h2>Examinations</h2>
        <p class="empty-state">No examination records are available.</p>
        <a class="panel-link" href="?page=exams">Manage exams <?= icon('arrow', 'tiny-icon') ?></a>
    </article>
    <article class="panel dashboard-empty-card">
        <p class="section-kicker">ENROLLMENT</p><h2>Enrollment requests</h2>
        <p class="empty-state">No enrollment requests are available.</p>
        <a class="panel-link" href="?page=professor-classes">Review classes <?= icon('arrow', 'tiny-icon') ?></a>
    </article>
    <article class="panel dashboard-empty-card">
        <p class="section-kicker">INTEGRITY</p><h2>Incident queue</h2>
        <p class="empty-state">No incidents are available.</p>
        <a class="panel-link" href="?page=incident-queue">Open queue <?= icon('arrow', 'tiny-icon') ?></a>
    </article>
</section>
