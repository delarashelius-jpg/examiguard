<section class="auth-layout">
    <aside class="auth-story">
        <span class="auth-story-badge"><?= icon('shield') ?> CONFIDENTIALITY · INTEGRITY · AVAILABILITY</span>
        <h1>Exams that feel<br><span>fair to everyone.</span></h1>
        <p>A considered space for secure assessment, clear oversight, and better learning.</p>
        <div class="auth-story-points">
            <div><span class="auth-point-icon"><?= icon('lock') ?></span><span><strong>Thoughtful security</strong><small>Designed around trust and privacy.</small></span></div>
            <div><span class="auth-point-icon auth-point-mint"><?= icon('check-circle') ?></span><span><strong>Human-centered review</strong><small>Activity flags are signals, never verdicts.</small></span></div>
        </div>
        <div class="auth-story-art" aria-hidden="true"><span class="art-orbit orbit-one"></span><span class="art-orbit orbit-two"></span><span class="art-shield"><?= icon('shield') ?></span><span class="art-spark art-spark-one">✳</span><span class="art-spark art-spark-two">·</span></div>
    </aside>
    <section class="auth-card login-card" aria-labelledby="login-title">
        <p class="auth-kicker">WELCOME BACK</p>
        <h2 id="login-title">Sign in to ExamiGuard</h2>
        <p class="auth-intro">Enter your institutional account. Your workspace is identified automatically.</p>
        <form id="login-form" novalidate>
            <label class="field-label" for="login-email">Institutional email</label>
            <div class="input-with-icon"><?= icon('mail') ?><input class="form-control" id="login-email" name="email" type="email" autocomplete="username" placeholder="name@plpasig.edu.ph" required></div>
            <label class="field-label" for="login-password">Password</label>
            <div class="password-field"><?= icon('lock') ?><input class="form-control" id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required><button class="password-toggle" type="button" data-password-toggle="login-password" aria-label="Show password"><?= icon('eye') ?></button></div>
            <div class="login-options"><a href="?page=forgot-password">Forgot password?</a></div>
            <p class="form-message" id="login-message" role="alert" hidden></p>
            <button class="button button-primary button-wide auth-submit" type="submit">Sign in <?= icon('arrow', 'tiny-icon') ?></button>
        </form>
        <div class="auth-divider"><span>Student access</span></div>
        <p class="staff-access-note">Student accounts are created by your Professor from the official class list. No public student registration is available.</p>
        <details class="demo-accounts">
            <summary>Explore with a demo account</summary>
            <div class="demo-account-list">
                <?php foreach (['student' => 'Student', 'professor' => 'Professor', 'admin' => 'Administrator'] as $demoRole => $demoRoleLabel): ?>
                    <div class="demo-account-group" role="group" aria-label="<?= e($demoRoleLabel) ?> demo accounts">
                        <strong><?= e($demoRoleLabel) ?></strong>
                        <?php foreach ($demoAccounts as $account): ?>
                            <?php if ($account['role'] !== $demoRole || $account['status'] !== 'active') continue; ?>
                            <button type="button" data-demo-email="<?= e($account['email']) ?>">
                                <span><?= e($account['name']) ?></span><small><?= e($account['email']) ?></small>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
                <p>Demo password: <code>Demo123!</code>.</p>
            </div>
        </details>
        <p class="staff-access-note"><?= icon('info') ?> Professor and Admin accounts require an authorized staff allowlist entry.</p>
    </section>
</section>
