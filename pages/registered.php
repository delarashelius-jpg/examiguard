<section class="auth-state-card">
    <span class="auth-state-icon auth-state-success"><?= icon('check-circle') ?></span>
    <p class="auth-kicker">REGISTRATION COMPLETE</p>
    <h1>Your next step is email verification.</h1>
    <p class="auth-state-copy">The <strong data-pending-role>account</strong> registration flow is complete for <strong data-pending-email>your institutional email</strong>.</p>
    <div class="verification-callout"><?= icon('info') ?><span>This is a demo state. No account is created or stored. Verification is required before accessing a real account.</span></div>
    <a class="button button-primary button-wide" href="?page=verify-email">Continue to email verification <?= icon('arrow', 'tiny-icon') ?></a>
    <a class="auth-text-link" href="?page=login">Back to sign in</a>
</section>
