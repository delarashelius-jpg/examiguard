<?php
$visibleClasses = $requiredRole === 'professor'
    ? array_values(array_filter($demoClasses, static fn(array $class): bool => $class['professor'] === 'Prof. Andrea Mendoza'))
    : $demoClasses;
$classesTitle = $requiredRole === 'professor' ? 'My classes' : 'All classes';
?>
<section class="page-heading heading-with-action">
    <div><p class="eyebrow">ACADEMIC STRUCTURE</p><h1><?= e($classesTitle) ?></h1><p class="heading-subtitle"><?= $requiredRole === 'professor' ? 'Manage your assigned classes, rosters, and enrollment requests.' : 'Keep sections, class rosters, and teaching assignments in sync.' ?></p></div>
</section>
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
