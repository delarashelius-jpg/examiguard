<section class="page-heading heading-with-action"><div><p class="eyebrow">MY LEARNING</p><h1>My classes</h1><p class="heading-subtitle">Your approved enrollments and class requests.</p></div><a class="button button-primary" href="?page=join-class"><?= icon('plus') ?> Join a class</a></section>
<section class="student-enrollment-card">
    <div class="enrollment-card-icon"><?= icon('book') ?></div><div class="enrollment-card-main"><p class="section-kicker">IT 204 · BSIT 2A</p><h2>Information Assurance</h2><p>Prof. Andrea Mendoza <span>·</span> 1st Semester, 2026–27</p></div><?= status_badge('Approved') ?><a class="button button-outline" href="?page=upcoming-exams">View exams</a>
</section>
<section class="student-enrollment-card">
    <div class="enrollment-card-icon enrollment-card-mint"><?= icon('grid') ?></div><div class="enrollment-card-main"><p class="section-kicker">IT 305 · BSIT 3B</p><h2>Database Management Systems</h2><p>Prof. Daniel Ramos <span>·</span> 1st Semester, 2026–27</p></div><?= status_badge('Approved') ?><a class="button button-outline" href="?page=upcoming-exams">View exams</a>
</section>
<section class="student-enrollment-card">
    <div class="enrollment-card-icon enrollment-card-soft"><?= icon('clock') ?></div><div class="enrollment-card-main"><p class="section-kicker">CS 210 · BSCS 2A</p><h2>Web Systems and Technologies</h2><p>Prof. Andrea Mendoza <span>·</span> Request sent Nov 16</p><small class="student-pending-explain">This class remains locked until the Professor reviews your enrollment.</small></div><?= status_badge('Pending') ?>
</section>
<div class="student-privacy-note student-note-wide"><?= icon('info') ?><span>Pending requests cannot open class materials or examinations. A Professor must approve enrollment first.</span></div>
