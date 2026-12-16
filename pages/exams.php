<?php
$assignmentsByQuiz = [];
foreach ($demoExamAssignments as $assignment) {
    $assignmentsByQuiz[$assignment['quizId']][] = $assignment;
}
$sectionOptions = array_map(
    static fn(array $class): array => [
        'code' => $class['code'],
        'section' => $class['section'],
        'name' => $class['name'],
        'status' => $class['status'],
    ],
    $demoClasses,
);
$sectionOptionsJson = json_encode($sectionOptions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>
<section class="page-heading heading-with-action">
    <div><p class="eyebrow">ASSESSMENT MANAGEMENT</p><h1>Quiz management</h1><p class="heading-subtitle">Create a quiz once, then distribute it to one or more class sections.</p></div>
    <button class="button button-primary" type="button" data-modal-open="quiz-modal"><?= icon('plus') ?> Create quiz</button>
</section>
<section class="panel list-panel">
    <div class="list-toolbar">
        <div class="segmented-control" role="group" aria-label="Filter quizzes">
            <button class="segment is-selected" type="button" data-status-filter="all">All</button>
            <button class="segment" type="button" data-status-filter="Draft">Draft</button>
            <button class="segment" type="button" data-status-filter="Scheduled">Scheduled</button>
            <button class="segment" type="button" data-status-filter="Ongoing">Ongoing</button>
            <button class="segment" type="button" data-status-filter="Completed">Completed</button>
        </div>
        <div class="toolbar-actions">
            <label class="table-search"><?= icon('search') ?><input type="search" placeholder="Search quizzes or sections" data-table-search></label>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table full-table" id="exams-table">
            <thead><tr><th>Quiz</th><th>Status</th><th>Assigned sections</th><th>Duration</th><th>Questions</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($demoQuizzes as $quiz): ?>
                <?php
                $assignments = $assignmentsByQuiz[$quiz['id']] ?? [];
                $assignmentStatuses = array_column($assignments, 'status');
                $quizStatus = !$assignments ? 'Draft' : (
                    in_array('Ongoing', $assignmentStatuses, true) ? 'Ongoing' : (
                        in_array('Scheduled', $assignmentStatuses, true) ? 'Scheduled' : (
                            in_array('Draft', $assignmentStatuses, true) ? 'Draft' : 'Completed'
                        )
                    )
                );
                $questionsLocked = in_array('Ongoing', $assignmentStatuses, true) || in_array('Completed', $assignmentStatuses, true);
                $questionSetJson = json_encode($quiz['questionItems'] ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                $assignmentsJson = json_encode($assignments, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                $sectionSearchText = implode(' ', array_column($assignments, 'sectionLabel'));
                $searchable = strtolower($quiz['title'] . ' ' . $sectionSearchText . ' ' . $quizStatus);
                ?>
                <tr
                    data-quiz-id="<?= e($quiz['id']) ?>"
                    data-question-set="<?= e($questionSetJson ?: '[]') ?>"
                    data-question-count="<?= e((string)$quiz['questions']) ?>"
                    data-duration="<?= e($quiz['duration']) ?>"
                    data-assignments="<?= e($assignmentsJson ?: '[]') ?>"
                    data-questions-locked="<?= $questionsLocked ? 'true' : 'false' ?>"
                    data-status="<?= e($quizStatus) ?>"
                    data-searchable="<?= e($searchable) ?>"
                >
                    <td><div class="exam-title-cell"><span class="exam-row-icon"><?= icon('clipboard') ?></span><span><strong><?= e($quiz['title']) ?></strong><small>Shared quiz template</small></span></div></td>
                    <td data-quiz-status-cell><?= status_badge($quizStatus) ?></td>
                    <td data-quiz-sections-cell>
                        <?php if ($assignments): ?>
                            <div class="quiz-section-chip-list">
                                <?php foreach ($assignments as $assignment): ?>
                                    <span class="quiz-section-chip"><strong><?= e($assignment['sectionLabel']) ?></strong><small><?= e($assignment['status']) ?></small></span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <span class="quiz-no-sections">Not distributed yet</span>
                        <?php endif; ?>
                    </td>
                    <td><span data-quiz-duration><?= e($quiz['duration']) ?></span></td>
                    <td><span data-quiz-question-count><?= e((string)$quiz['questions']) ?> questions</span></td>
                    <td><div class="quiz-row-actions">
                        <button class="button button-outline button-small" type="button" data-quiz-question-open><?= $questionsLocked ? 'View questions' : 'Edit questions' ?></button>
                        <button class="button button-quiet button-small" type="button" data-quiz-distribute>Distribute</button>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="empty-state" hidden>No quizzes match this view.</p>
    </div>
</section>
<div class="modal-backdrop question-editor-modal" id="question-editor-modal" role="dialog" aria-modal="true" aria-labelledby="question-editor-title" hidden>
    <form class="modal-card question-editor-card" id="question-editor-form">
        <div class="modal-heading">
            <div><p class="section-kicker">ASSESSMENT CONTENT</p><h2 id="question-editor-title">Manage exam questions</h2></div>
            <button class="icon-button" type="button" data-question-modal-close aria-label="Close question editor"><?= icon('close') ?></button>
        </div>
        <p class="modal-description" id="question-editor-description"></p>
        <div class="question-editor-list" id="question-editor-list"></div>
        <button class="button button-outline button-small question-add-button" type="button" id="question-add-button"><?= icon('plus') ?> Add question</button>
        <div class="question-type-picker" id="question-type-picker" hidden>
            <label for="new-question-type"><span>Choose a type before adding this question</span>
                <select class="form-control" id="new-question-type">
                    <option value="">Choose question type</option>
                    <option value="Multiple choice">Multiple choice</option>
                    <option value="Typed response">Typed response</option>
                    <option value="True or false">True or false</option>
                </select>
            </label>
            <div class="question-type-picker-actions">
                <button class="button button-primary button-small" type="button" id="add-selected-question">Add question</button>
                <button class="button button-quiet button-small" type="button" id="cancel-question-type">Cancel</button>
            </div>
        </div>
        <p class="form-message" id="question-editor-message" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="button button-quiet" type="button" data-question-modal-close data-question-cancel>Cancel</button>
            <button class="button button-primary" type="submit" id="question-editor-save">Save changes</button>
        </div>
        <p class="demo-disclaimer">Demo only — question edits are saved in this browser session.</p>
    </form>
</div>
<div class="modal-backdrop" id="quiz-modal" role="dialog" aria-modal="true" aria-labelledby="quiz-modal-title" hidden>
    <form class="modal-card" id="quiz-form">
        <div class="modal-heading"><div><p class="section-kicker">NEW QUIZ TEMPLATE</p><h2 id="quiz-modal-title">Create a quiz</h2></div><button class="icon-button" type="button" data-modal-close aria-label="Close dialog"><?= icon('close') ?></button></div>
        <p class="modal-description">Build the quiz once. You can add questions and distribute it to sections afterward.</p>
        <label class="field-label" for="quiz-title">Quiz title</label><input class="form-control" id="quiz-title" name="title" required maxlength="90" placeholder="e.g. Information Assurance · Midterm">
        <label class="field-label" for="quiz-duration">Duration (minutes)</label><input class="form-control" id="quiz-duration" name="duration" type="number" min="1" max="300" required value="60">
        <p class="form-message" id="quiz-form-message" role="alert" hidden></p>
        <div class="modal-actions"><button class="button button-quiet" type="button" data-modal-close>Cancel</button><button class="button button-primary" type="submit">Create quiz <?= icon('arrow', 'tiny-icon') ?></button></div>
        <p class="demo-disclaimer">Demo only — quiz templates are held in this browser session.</p>
    </form>
</div>
<div class="modal-backdrop distribution-modal" id="distribution-modal" role="dialog" aria-modal="true" aria-labelledby="distribution-title" data-section-options="<?= e($sectionOptionsJson ?: '[]') ?>" hidden>
    <form class="modal-card distribution-card" id="distribution-form">
        <div class="modal-heading">
            <div><p class="section-kicker">SECTION ASSIGNMENTS</p><h2 id="distribution-title">Distribute quiz</h2></div>
            <button class="icon-button" type="button" data-distribution-close aria-label="Close distribution dialog"><?= icon('close') ?></button>
        </div>
        <p class="modal-description" id="distribution-description">Choose sections and configure the schedule and attempt limit for each one.</p>
        <div class="distribution-section-list" id="distribution-section-list"></div>
        <p class="form-message" id="distribution-message" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="button button-quiet" type="button" data-distribution-close>Cancel</button>
            <button class="button button-primary" type="submit">Save section assignments</button>
        </div>
        <p class="demo-disclaimer">Each section has its own schedule and attempt limit. Quiz questions are shared.</p>
    </form>
</div>
