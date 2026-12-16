<?php
$role = $requiredRole ?: 'admin';
$notificationPages = ['student' => 'student-notifications', 'professor' => 'professor-notifications', 'admin' => 'admin-notifications'];
?>
<header class="topbar">
    <button class="icon-button mobile-menu" id="menu-toggle" type="button" aria-label="Open navigation" aria-controls="sidebar" aria-expanded="false"><?= icon('menu') ?></button>
    <?php if ($page === 'monitoring'): ?>
        <button class="icon-button monitor-nav-toggle" id="monitor-nav-toggle" type="button" aria-label="Hide navigation" aria-controls="sidebar" aria-expanded="true"><?= icon('menu') ?></button>
    <?php endif; ?>
    <div class="breadcrumb"><span>Workspace</span><?= icon('chevron', 'breadcrumb-chevron') ?><strong><?= e($title) ?></strong></div>
    <div class="topbar-actions">
        <label class="global-search">
            <?= icon('search') ?>
            <input id="global-search" type="search" placeholder="Search anything..." autocomplete="off" aria-label="Search current page">
            <kbd>⌘ K</kbd>
        </label>
        <div class="popover-wrap">
            <button class="icon-button notification-button" type="button" data-popover-toggle="notifications-popover" aria-label="Notifications" aria-expanded="false">
                <?= icon('bell') ?>
            </button>
            <div class="popover notification-popover" id="notifications-popover" hidden>
                <div class="popover-heading"><strong>Notifications</strong></div>
                <p class="empty-state">No notifications are available in this UI prototype.</p>
                <a class="popover-footer" href="?page=<?= e($notificationPages[$role]) ?>">View all notifications <?= icon('arrow', 'tiny-icon') ?></a>
            </div>
        </div>
        <span class="topbar-divider"></span>
        <span class="topbar-date"><?= date('D, M j') ?></span>
    </div>
</header>
