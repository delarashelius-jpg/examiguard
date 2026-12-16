<section class="auth-state-card auth-form-card">
    <a class="auth-back-link" href="?page=login">← Back to sign in</a>
    <span class="auth-state-icon"><?= icon('lock') ?></span>
    <p class="auth-kicker">SECURE YOUR ACCOUNT</p>
    <h1>Choose a new password.</h1>
    <p class="auth-state-copy">Use at least 8 characters. This is a local UI demonstration only.</p>
    <form id="reset-password-form" novalidate>
        <label class="field-label" for="new-password">New password</label><div class="password-field"><input class="form-control" id="new-password" name="password" type="password" autocomplete="new-password" minlength="8" required><button class="password-toggle" type="button" data-password-toggle="new-password" aria-label="Show password"><?= icon('eye') ?></button></div>
        <label class="field-label" for="new-password-confirm">Confirm new password</label><input class="form-control" id="new-password-confirm" name="confirmPassword" type="password" autocomplete="new-password" minlength="8" required>
        <p class="form-message" id="reset-message" role="alert" hidden></p>
        <button class="button button-primary button-wide auth-submit" type="submit">Save new password <?= icon('arrow', 'tiny-icon') ?></button>
    </form>
</section>
