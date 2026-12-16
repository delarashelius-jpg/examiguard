<section class="page-heading heading-with-action">
    <div><p class="eyebrow">ASSESSMENT LIBRARY</p><h1>Question bank</h1><p class="heading-subtitle">Reusable questions, ready to assemble into thoughtful assessments.</p></div>
</section>
<section class="question-summary-grid">
    <article class="question-summary"><span class="question-summary-icon"><?= icon('book') ?></span><span><small>Questions in library</small><strong>186</strong></span></article>
    <article class="question-summary"><span class="question-summary-icon question-summary-mint"><?= icon('spark') ?></span><span><small>Used in examinations</small><strong>142</strong></span></article>
    <article class="question-summary"><span class="question-summary-icon question-summary-pale"><?= icon('clock') ?></span><span><small>Recently updated</small><strong>18 <small>this month</small></strong></span></article>
</section>
<section class="panel list-panel">
    <div class="list-toolbar">
        <div><p class="section-kicker">YOUR LIBRARY</p><h2 class="toolbar-title">All questions</h2></div>
        <div class="toolbar-actions">
            <label class="table-search"><?= icon('search') ?><input type="search" placeholder="Search questions" data-table-search></label>
            <select class="select-control" aria-label="Filter by question type" data-select-filter="type"><option value="">All types</option><option>Multiple choice</option><option>Typed response</option><option>True or false</option></select>
        </div>
    </div>
    <div class="table-wrap"><table class="data-table full-table">
        <thead><tr><th>Question</th><th>Type</th><th>Topic</th><th>Updated</th></tr></thead>
        <tbody>
        <?php foreach ($demoQuestions as $index => $question): ?>
            <tr data-type="<?= e($question['type']) ?>" data-searchable="<?= e(strtolower($question['prompt'] . ' ' . $question['type'] . ' ' . $question['tags'])) ?>">
                <td><div class="question-cell"><span class="question-number"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span><strong><?= e($question['prompt']) ?></strong></div></td><td><span class="type-chip"><?= e($question['type']) ?></span></td><td><span class="tag-chip"><?= e($question['tags']) ?></span></td><td><?= e($question['updated']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table><p class="empty-state" hidden>No questions match this view.</p></div>
    <div class="library-note"><?= icon('info') ?><span>Questions used in started exams are preserved as snapshots. Archiving hides a question without changing existing attempts.</span></div>
</section>
