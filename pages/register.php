<section class="auth-layout auth-layout-register">
    <aside class="auth-story register-story">
        <span class="auth-story-badge"><?= icon('spark') ?> A BETTER WAY TO ASSESS</span>
        <h1>Your learning,<br><span>your next step.</span></h1>
        <p>Create a student account with your institutional details. Enrollment in classes is approved separately.</p>
        <div class="registration-steps">
            <div><span>01</span><strong>Create your account</strong></div><i></i>
            <div><span>02</span><strong>Verify your email</strong></div><i></i>
            <div><span>03</span><strong>Join a class</strong></div>
        </div>
        <div class="auth-trust-card"><?= icon('shield') ?><span><strong>Your details stay yours.</strong><small>We only ask for information needed to match your official class roster.</small></span></div>
    </aside>
    <section class="auth-card registration-card" aria-labelledby="register-title">
        <p class="auth-kicker">GET STARTED</p>
        <h2 id="register-title">Create your account</h2>
        <p class="auth-intro">Choose the account flow that applies to you.</p>
        <div class="registration-role-tabs" role="tablist" aria-label="Account type">
            <button class="registration-tab is-active" id="register-student-tab" type="button" role="tab" aria-selected="true" aria-controls="student-registration-panel" data-register-role="student">Student</button>
            <button class="registration-tab" id="register-professor-tab" type="button" role="tab" aria-selected="false" aria-controls="professor-registration-panel" data-register-role="professor">Professor</button>
            <button class="registration-tab registration-tab-locked" id="register-admin-tab" type="button" role="tab" data-register-role="admin" aria-selected="false" aria-controls="admin-registration-notice" title="Administrator accounts are provisioned by authorized staff"><?= icon('lock') ?><span>Admin · Invite only</span></button>
        </div>
        <div class="registration-panel" id="student-registration-panel" role="tabpanel" aria-labelledby="register-student-tab">
            <form id="student-registration-form" novalidate>
                <label class="field-label" for="student-full-name">Full name</label>
                <input class="form-control" id="student-full-name" name="fullName" autocomplete="name" placeholder="e.g. Alex Reyes" required minlength="2">
                <label class="field-label" for="student-email">Institutional email</label>
                <input class="form-control" id="student-email" name="email" type="email" autocomplete="email" placeholder="surname_givenname@plpasig.edu.ph" required aria-describedby="student-email-hint">
                <small class="validation-hint" id="student-email-hint" aria-live="polite">Use surname_givenname@plpasig.edu.ph</small>
                <label class="field-label" for="registration-student-number">Student number</label>
                <input class="form-control" id="registration-student-number" name="studentNumber" inputmode="numeric" placeholder="YY-NNNNN" required aria-describedby="student-number-validation">
                <small class="validation-hint" id="student-number-validation" aria-live="polite">Format: two-digit year, hyphen, five digits.</small>
                <div class="registration-password-grid">
                    <div><label class="field-label" for="student-password">Password</label><div class="password-field"><input class="form-control" id="student-password" name="password" type="password" autocomplete="new-password" placeholder="8+ characters" required minlength="8"><button class="password-toggle" type="button" data-password-toggle="student-password" aria-label="Show password"><?= icon('eye') ?></button></div></div>
                    <div><label class="field-label" for="student-confirm-password">Confirm password</label><input class="form-control" id="student-confirm-password" name="confirmPassword" type="password" autocomplete="new-password" placeholder="Repeat password" required minlength="8"></div>
                </div>
                <label class="checkbox-label terms-label"><input type="checkbox" name="terms" required><span>I agree to the <a href="#privacy-note">Terms</a> and <a href="#privacy-note">Privacy notice</a>.</span></label>
                <p class="form-message" id="student-register-message" role="alert" hidden></p>
                <button class="button button-primary button-wide auth-submit" type="submit">Create student account <?= icon('arrow', 'tiny-icon') ?></button>
            </form>
        </div>
        <div class="registration-panel" id="professor-registration-panel" role="tabpanel" aria-labelledby="register-professor-tab" hidden>
            <div class="allowlist-callout"><?= icon('lock') ?><p><strong>Staff access is restricted.</strong> Professor registration is available only for email addresses pre-authorized by an Administrator.</p></div>
            <form id="professor-registration-form" novalidate>
                <label class="field-label" for="professor-full-name">Full name</label><input class="form-control" id="professor-full-name" name="fullName" autocomplete="name" placeholder="e.g. Andrea Mendoza" required>
                <label class="field-label" for="professor-email">Authorized institutional email</label><input class="form-control" id="professor-email" name="email" type="email" autocomplete="email" placeholder="name@plpasig.edu.ph" required>
                <p class="allowlist-status" id="allowlist-status" aria-live="polite">Enter your staff email to check demo allowlist access.</p>
                <div class="registration-password-grid">
                    <div><label class="field-label" for="professor-password">Password</label><div class="password-field"><input class="form-control" id="professor-password" name="password" type="password" autocomplete="new-password" placeholder="8+ characters" required minlength="8"><button class="password-toggle" type="button" data-password-toggle="professor-password" aria-label="Show password"><?= icon('eye') ?></button></div></div>
                    <div><label class="field-label" for="professor-confirm-password">Confirm password</label><input class="form-control" id="professor-confirm-password" name="confirmPassword" type="password" autocomplete="new-password" placeholder="Repeat password" required minlength="8"></div>
                </div>
                <label class="checkbox-label terms-label"><input type="checkbox" name="terms" required><span>I agree to the <a href="#privacy-note">Terms</a> and <a href="#privacy-note">Privacy notice</a>.</span></label>
                <p class="form-message" id="professor-register-message" role="alert" hidden></p>
                <button class="button button-primary button-wide auth-submit" type="submit">Continue with staff registration <?= icon('arrow', 'tiny-icon') ?></button>
            </form>
            <p class="demo-allowlist-note">Demo allowlist: <code>mendoza_andrea@plpasig.edu.ph</code> and <code>ramos_daniel@plpasig.edu.ph</code>.</p>
        </div>
        <div class="admin-registration-notice" id="admin-registration-notice" role="tabpanel" aria-labelledby="register-admin-tab" hidden>
            <span class="admin-lock-icon"><?= icon('lock') ?></span><h3>Administrator accounts are invite-only.</h3>
            <p>Public Admin registration is disabled. An authorized Administrator must provision the account through Staff Access.</p>
            <a href="?page=login">Return to sign in</a>
        </div>
        <p class="auth-bottom-link">Already have an account? <a href="?page=login">Sign in</a></p>
        <p class="privacy-note" id="privacy-note">Student number format is checked for guidance only; it is not proof of enrollment. Enrollment and identity checks happen separately.</p>
    </section>
</section>
