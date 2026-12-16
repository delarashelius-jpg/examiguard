<section class="auth-state-card auth-form-card">
    <a class="auth-back-link" href="?page=login">← Back to sign in</a>
    <span class="auth-state-icon"><?= icon('key') ?></span>
    <p class="auth-kicker">ACCOUNT RECOVERY</p>
    <h1>Forgot your password?</h1>
    <p class="auth-state-copy">Enter your institutional email and we’ll show the next recovery step.</p>
    <form id="forgot-password-form" novalidate>
        <label class="field-label" for="recovery-email">Institutional email</label>
        <div class="input-with-icon"><?= icon('mail') ?><input class="form-control" id="recovery-email" name="email" type="email" autocomplete="email" placeholder="name@plpasig.edu.ph" required></div>
        <p class="form-message" id="recovery-message" role="status" hidden></p>
        <button class="button button-primary button-wide auth-submit" type="submit">Continue <?= icon('arrow', 'tiny-icon') ?></button>
        <a class="recovery-link" id="recovery-reset-link" href="?page=reset-password" hidden>Continue to the demo reset screen</a>
    </form>
    <p class="privacy-note">Demo only: no recovery email is sent and no password is changed.</p>
</section>
