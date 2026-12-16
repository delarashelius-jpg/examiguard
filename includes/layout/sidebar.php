<?php
$role = $requiredRole ?: 'admin';
$roleLabels = array_map(static fn(array $roleConfig): string => $roleConfig['label'], $appConfig['roles']);
$navGroupsByRole = [
    'student' => [
        'My learning' => [
            ['page' => 'student-dashboard', 'label' => 'My overview', 'icon' => 'grid'],
            ['page' => 'student-classes', 'label' => 'My classes', 'icon' => 'school'],
            ['page' => 'join-class', 'label' => 'Join a class', 'icon' => 'key'],
            ['page' => 'upcoming-exams', 'label' => 'Upcoming exams', 'icon' => 'clipboard'],
        ],
        'My account' => [
            ['page' => 'my-results', 'label' => 'My results', 'icon' => 'chart'],
            ['page' => 'student-notifications', 'label' => 'Notifications', 'icon' => 'bell'],
            ['page' => 'student-profile', 'label' => 'My profile', 'icon' => 'users'],
        ],
    ],
    'professor' => [
        'Teaching' => [
            ['page' => 'professor-dashboard', 'label' => 'Teaching overview', 'icon' => 'grid'],
            ['page' => 'professor-classes', 'label' => 'My classes', 'icon' => 'school'],
            ['page' => 'exams', 'label' => 'Exam management', 'icon' => 'clipboard'],
            ['page' => 'questions', 'label' => 'Question bank', 'icon' => 'book'],
        ],
        'Integrity & results' => [
            ['page' => 'monitoring', 'label' => 'Live monitor', 'icon' => 'eye'],
            ['page' => 'incident-queue', 'label' => 'Incident queue', 'icon' => 'shield'],
            ['page' => 'reports', 'label' => 'Grading & reports', 'icon' => 'chart'],
            ['page' => 'professor-notifications', 'label' => 'Notifications', 'icon' => 'bell'],
            ['page' => 'professor-profile', 'label' => 'My profile', 'icon' => 'users'],
        ],
    ],
    'admin' => [
        'Administration' => [
            ['page' => 'admin-dashboard', 'label' => 'System overview', 'icon' => 'grid'],
            ['page' => 'user-management', 'label' => 'User management', 'icon' => 'users'],
            ['page' => 'all-classes', 'label' => 'All classes', 'icon' => 'school'],
            ['page' => 'professor-assignments', 'label' => 'Professor assignments', 'icon' => 'book'],
            ['page' => 'staff-access', 'label' => 'Staff access', 'icon' => 'key'],
        ],
        'Oversight' => [
            ['page' => 'admin-exams', 'label' => 'Examination oversight', 'icon' => 'clipboard'],
            ['page' => 'join-attempts', 'label' => 'Join attempts', 'icon' => 'eye'],
            ['page' => 'incident-oversight', 'label' => 'Incident oversight', 'icon' => 'shield'],
            ['page' => 'admin-reports', 'label' => 'System reports', 'icon' => 'chart'],
            ['page' => 'audit-logs', 'label' => 'Audit logs', 'icon' => 'chart'],
            ['page' => 'admin-notifications', 'label' => 'Notifications', 'icon' => 'bell'],
            ['page' => 'admin-profile', 'label' => 'My profile', 'icon' => 'users'],
        ],
    ],
];
$navGroups = $navGroupsByRole[$role] ?? $navGroupsByRole['admin'];
$displayName = $role === 'student' ? 'Alex Reyes' : ($role === 'professor' ? 'Andrea Mendoza' : 'Leslie Navarro');
?>
<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <a class="brand" href="?page=<?= e($roleDashboards[$role]) ?>" aria-label="ExamiGuard home">
        <span class="brand-mark"><?= icon('shield', 'brand-shield') ?></span>
        <span class="brand-copy"><strong>exami<span>guard</span></strong><small>EXAM INTEGRITY PLATFORM</small></span>
    </a>
    <div class="workspace-switcher">
        <span class="workspace-avatar"><?= $role === 'student' ? 'S' : ($role === 'professor' ? 'P' : 'A') ?></span>
        <span class="workspace-copy"><strong><?= $role === 'student' ? 'Student workspace' : 'PLP · Pasig' ?></strong><small><?= e($roleLabels[$role]) ?> access</small></span>
        <?= icon('chevron', 'switch-chevron') ?>
    </div>
    <nav class="side-nav">
        <?php foreach ($navGroups as $group => $items): ?>
            <div class="nav-group">
                <p class="nav-group-label"><?= e($group) ?></p>
                <?php foreach ($items as $item): ?>
                    <?php $active = $page === $item['page'] || ($page === 'dashboard' && $item['page'] === 'admin-dashboard'); ?>
                    <a class="nav-link <?= $active ? 'is-active' : '' ?>" href="?page=<?= e($item['page']) ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                        <?= icon($item['icon']) ?>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-spacer"></div>
    <div class="integrity-card">
        <div class="integrity-icon"><?= icon('spark') ?></div>
        <a href="?page=<?= e($role === 'student' ? 'student-dashboard' : ($role === 'professor' ? 'monitoring' : 'incident-oversight')) ?>">Integrity at a glance <?= icon('arrow', 'tiny-icon') ?></a>
    </div>
    <div class="profile-link">
        <span class="avatar avatar-navy" data-user-initials><?= initials($displayName) ?></span>
        <span class="profile-copy"><strong data-user-name><?= e($displayName) ?></strong><small><?= e($roleLabels[$role]) ?></small></span>
        <button class="icon-button signout-button" type="button" data-signout aria-label="Sign out"><?= icon('external') ?></button>
    </div>
</aside>
<button class="sidebar-scrim" id="sidebar-scrim" type="button" aria-label="Close navigation"></button>
