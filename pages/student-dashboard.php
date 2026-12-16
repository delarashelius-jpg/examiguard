<section class="page-heading heading-with-action">
    <div><p class="eyebrow">MY LEARNING SPACE</p><h1>Welcome back, <span data-welcome-name>Student</span></h1><p class="heading-subtitle">A summary of your classes, exams, and results.</p></div>
    <a class="button button-primary" href="?page=join-class"><?= icon('key') ?> Join a class</a>
</section>
<section class="student-dashboard-grid" aria-label="Student dashboard">
    <article class="panel student-classes-panel">
        <div class="panel-heading panel-heading-tight"><div><p class="section-kicker">CLASSES</p><h2>My classes</h2></div></div>
        <p class="empty-state">No class records are available in this UI prototype.</p>
        <div class="panel-heading"><a class="small-link" href="?page=student-classes">View classes <?= icon('arrow', 'tiny-icon') ?></a></div>
    </article>
    <article class="panel student-up-next-panel">
        <div class="panel-heading panel-heading-tight"><div><p class="section-kicker">SCHEDULE</p><h2>Upcoming exams</h2></div></div>
        <p class="empty-state">No upcoming exam records are available.</p>
        <div class="panel-heading"><a class="small-link" href="?page=upcoming-exams">View schedule <?= icon('arrow', 'tiny-icon') ?></a></div>
    </article>
    <article class="panel recent-results-panel">
        <div class="panel-heading panel-heading-tight"><div><p class="section-kicker">RESULTS</p><h2>Released results</h2></div></div>
        <p class="empty-state">No released results are available.</p>
        <div class="panel-heading"><a class="small-link" href="?page=my-results">View results <?= icon('arrow', 'tiny-icon') ?></a></div>
    </article>
    <article class="panel student-classes-panel">
        <div class="panel-heading panel-heading-tight"><div><p class="section-kicker">UPDATES</p><h2>Notifications</h2></div></div>
        <p class="empty-state">No notifications are available.</p>
        <div class="panel-heading"><a class="small-link" href="?page=student-notifications">View notifications <?= icon('arrow', 'tiny-icon') ?></a></div>
    </article>
</section>
