<section class="page-heading heading-with-action">
    <div><p class="eyebrow">ASSESSMENT MANAGEMENT</p><h1>Examinations</h1><p class="heading-subtitle">Create fair, well-organized assessments for your classes.</p></div>
    <button class="button button-primary" type="button" data-modal-open="exam-modal"><?= icon('plus') ?> Create examination</button>
</section>
<section class="panel list-panel">
    <div class="list-toolbar">
        <div class="segmented-control" role="group" aria-label="Filter examinations">
            <button class="segment is-selected" type="button" data-status-filter="all">All</button>
            <button class="segment" type="button" data-status-filter="Ongoing">Ongoing</button>
            <button class="segment" type="button" data-status-filter="Scheduled">Scheduled</button>
            <button class="segment" type="button" data-status-filter="Draft">Draft</button>
        </div>
        <div class="toolbar-actions">
            <label class="table-search"><?= icon('search') ?><input type="search" placeholder="Search examinations" data-table-search></label>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table full-table" id="exams-table">
            <thead><tr><th>Examination</th><th>Status</th><th>Schedule</th><th>Duration</th><th>Questions</th><th>Participants</th></tr></thead>
            <tbody>
            <?php foreach ($demoExams as $exam): ?>
                <tr data-status="<?= e($exam['status']) ?>" data-searchable="<?= e(strtolower($exam['title'] . ' ' . $exam['class'] . ' ' . $exam['status'])) ?>">
                    <td><div class="exam-title-cell"><span class="exam-row-icon"><?= icon('clipboard') ?></span><span><strong><?= e($exam['title']) ?></strong><small><?= e($exam['class']) ?></small></span></div></td>
                    <td><?= status_badge($exam['status']) ?></td><td><?= e($exam['date']) ?></td><td><?= e($exam['duration']) ?></td><td><?= e((string)$exam['questions']) ?> questions</td><td><?= e($exam['participants']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="empty-state" hidden>No examinations match this view.</p>
    </div>
</section>
<div class="modal-backdrop" id="exam-modal" role="dialog" aria-modal="true" aria-labelledby="exam-modal-title" hidden>
    <form class="modal-card" id="exam-form">
        <div class="modal-heading"><div><p class="section-kicker">NEW ASSESSMENT</p><h2 id="exam-modal-title">Create an examination</h2></div><button class="icon-button" type="button" data-modal-close aria-label="Close dialog"><?= icon('close') ?></button></div>
        <p class="modal-description">Start with the essentials. You can add questions and scheduling in the next step.</p>
        <label class="field-label" for="exam-title">Examination title</label><input class="form-control" id="exam-title" name="title" required maxlength="90" placeholder="e.g. Information Assurance · Midterm">
        <label class="field-label" for="exam-class">Class section</label><select class="form-control" id="exam-class" name="class" required><option value="">Choose a class</option><option>BSIT 2A · IT 204</option><option>BSIT 3B · IT 305</option><option>BSCS 2A · CS 210</option></select>
        <p class="form-message" id="exam-form-message" role="alert" hidden></p>
        <div class="modal-actions"><button class="button button-quiet" type="button" data-modal-close>Cancel</button><button class="button button-primary" type="submit">Create draft <?= icon('arrow', 'tiny-icon') ?></button></div>
        <p class="demo-disclaimer">Demo only — this draft is added in your browser and is not saved to a server.</p>
    </form>
</div>
