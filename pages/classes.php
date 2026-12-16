<?php
$visibleClasses = $requiredRole === 'professor'
    ? array_values(array_filter($demoClasses, static fn(array $class): bool => $class['professor'] === 'Prof. Andrea Mendoza'))
    : $demoClasses;
$classesTitle = $requiredRole === 'professor' ? 'My classes' : 'All classes';
?>
<section class="page-heading heading-with-action">
    <div><p class="eyebrow">ACADEMIC STRUCTURE</p><h1><?= e($classesTitle) ?></h1><p class="heading-subtitle"><?= $requiredRole === 'professor' ? 'Manage your assigned classes, rosters, and enrollment requests.' : 'Keep sections, class rosters, and teaching assignments in sync.' ?></p></div>
    <?php if ($requiredRole === 'professor'): ?>
        <button class="button button-primary" type="button" data-modal-open="roster-import-modal"><?= icon('upload') ?> Import students</button>
    <?php endif; ?>
</section>
<?php if ($requiredRole === 'professor'): ?>
<div class="modal-backdrop roster-import-backdrop" id="roster-import-modal" role="dialog" aria-modal="true" aria-labelledby="roster-import-title" hidden>
    <section class="panel roster-import-panel roster-import-modal">
        <div class="panel-heading roster-import-heading">
            <div><p class="section-kicker">CLASS ROSTER</p><h2 id="roster-import-title">Import students</h2><p class="panel-subtitle">Drag in an Excel or CSV class list. Student accounts are created from this roster.</p></div>
            <button class="icon-button" type="button" data-roster-modal-close aria-label="Close import dialog"><?= icon('close') ?></button>
        </div>
        <div class="roster-import-controls">
            <label>
                <span class="field-label">Class</span>
                <select class="select-control" id="roster-class-select" aria-label="Class for imported roster" data-modal-autofocus>
                    <?php foreach ($visibleClasses as $class): ?>
                        <option value="<?= e($class['code']) ?>"><?= e($class['code']) ?> · <?= e($class['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label class="roster-dropzone" id="roster-dropzone" for="roster-file">
            <input type="file" id="roster-file" accept=".xlsx,.xls,.csv" hidden>
            <span class="roster-drop-icon"><?= icon('upload') ?></span>
            <strong>Drop your class list here</strong>
            <span>or <u>browse a file</u></span>
            <small>Excel (.xlsx, .xls) or CSV · Required columns: Name, Email, Student Number</small>
        </label>
        <div class="roster-import-status" id="roster-import-status" role="status" hidden></div>
        <div class="roster-preview" id="roster-preview" hidden>
            <div class="roster-preview-heading"><strong>Roster preview</strong><span id="roster-preview-count">0 students</span></div>
            <div class="table-wrap"><table class="data-table full-table"><thead><tr><th>Student</th><th>Institutional email</th><th>Student number</th><th>Account</th></tr></thead><tbody id="roster-preview-body"></tbody></table></div>
            <div class="roster-preview-actions"><button class="button button-outline" type="button" id="roster-cancel">Cancel</button><button class="button button-primary" type="button" id="roster-confirm">Create accounts and enroll</button></div>
        </div>
    </section>
</div>
<?php endif; ?>
<section class="class-card-grid">
    <?php foreach ($visibleClasses as $class): ?>
        <article class="class-card">
            <div class="class-card-top"><span class="class-code-badge"><?= e($class['code']) ?></span><?= status_badge($class['status']) ?></div>
            <h2><?= e($class['name']) ?></h2><p class="class-section"><?= e($class['section']) ?> <span>·</span> <?= e($class['term']) ?></p>
            <div class="class-card-rule"></div>
            <div class="class-card-meta"><span><?= icon('users', 'tiny-icon') ?> <?= e($class['students']) ?></span><span><?= icon('school', 'tiny-icon') ?> <?= e($class['professor']) ?></span></div>
        </article>
    <?php endforeach; ?>
</section>
<?php if ($requiredRole === 'admin'): ?><section class="panel notice-panel">
    <div class="notice-symbol"><?= icon('key') ?></div><div><strong>Class codes stay protected.</strong><p>In the connected system, codes are generated and validated through trusted server-side workflows. Raw class codes and secrets never appear in the interface or browser source.</p></div>
</section><?php endif; ?>
