<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$appConfig = require __DIR__ . '/config/app.php';
$routes = require __DIR__ . '/config/routes.php';
$demoData = require __DIR__ . '/data/demo-data.php';

$demoQuizzes = $demoData['quizzes'];
$demoExamAssignments = $demoData['examAssignments'];
$demoStudents = $demoData['students'];
$demoQuestions = $demoData['questions'];
$demoIncidents = $demoData['incidents'];
$demoClasses = $demoData['classes'];
$demoAccounts = $demoData['accounts'];
$demoStaffAllowlist = $demoData['staffAllowlist'];

$requestedPage = isset($_GET['page']) && is_string($_GET['page']) ? $_GET['page'] : 'login';
$page = array_key_exists($requestedPage, $routes) ? $requestedPage : 'login';
$route = $routes[$page];
$title = $route['title'];
$isAuthPage = ($route['layout'] ?? 'app') === 'auth';
$requiredRole = $route['role'] ?? '';
if ($requiredRole !== '') {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}
$demoAccountsJson = json_encode($demoAccounts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$staffAllowlistJson = json_encode($demoStaffAllowlist, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$roleDashboards = array_map(static fn(array $role): string => $role['dashboard'], $appConfig['roles']);
$roleDashboardsJson = json_encode($roleDashboards, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#E6F0FA">
    <meta name="description" content="ExamiGuard examination integrity platform prototype.">
    <title><?= e($title) ?> · <?= e($appConfig['name']) ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script type="module" src="assets/js/app.js"></script>
</head>
<body class="<?= $isAuthPage ? 'auth-body' : 'app-body' ?>" data-required-role="<?= e($requiredRole) ?>" data-auth-mode="<?= e($appConfig['mode']) ?>" data-role-dashboards="<?= e($roleDashboardsJson ?: '{}') ?>" data-demo-accounts="<?= e($demoAccountsJson ?: '[]') ?>" data-staff-allowlist="<?= e($staffAllowlistJson ?: '[]') ?>" data-current-page="<?= e($page) ?>">
<?php if ($isAuthPage): ?>
    <main class="auth-shell">
        <a class="auth-brand" href="?page=login" aria-label="ExamiGuard sign in">
            <span class="brand-mark"><?= icon('shield', 'brand-shield') ?></span>
            <span class="brand-copy"><strong>exami<span>guard</span></strong><?php if ($page === 'login'): ?><small>EXAM INTEGRITY PLATFORM</small><?php endif; ?></span>
        </a>
        <?php require __DIR__ . '/pages/' . $route['template']; ?>
        <footer class="auth-footer"><?php if ($page === 'login'): ?><span>ExamiGuard · Built for fair, secure assessment.</span><?php endif; ?><span>UI prototype · No account data is saved</span></footer>
    </main>
<?php else: ?>
    <div class="app-shell">
        <?php require __DIR__ . '/includes/layout/sidebar.php'; ?>
        <div class="app-main">
            <?php require __DIR__ . '/includes/layout/topbar.php'; ?>
            <main class="page-content" id="main-content">
                <?php require __DIR__ . '/pages/' . $route['template']; ?>
            </main>
            <footer class="app-footer">
                <span>ExamiGuard <span class="footer-dot">·</span> Examination integrity, made thoughtful.</span>
                <span class="prototype-note"><?= icon('info') ?> UI prototype · Demo data only</span>
            </footer>
        </div>
    </div>
<?php endif; ?>
<dialog class="logout-dialog modal-card" id="logout-confirmation" aria-labelledby="logout-confirm-title" aria-describedby="logout-confirm-description">
    <p class="section-kicker">SIGN OUT</p>
    <h2 id="logout-confirm-title">Are you sure you want to log out?</h2>
    <p class="modal-description" id="logout-confirm-description">You can sign in again at any time.</p>
    <div class="modal-actions">
        <button class="button button-outline" type="button" data-logout-cancel>Cancel</button>
        <button class="button button-primary" type="button" data-logout-confirm>Yes, Logout</button>
    </div>
</dialog>
<div class="toast-region" id="toast-region" aria-live="polite" aria-atomic="true"></div>
</body>
</html>
