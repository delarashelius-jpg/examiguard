<section class="join-class-page">
    <div class="page-heading"><p class="eyebrow">MY LEARNING</p><h1>Join a class</h1><p class="heading-subtitle">Enter the class code your Professor shared with you.</p></div>
    <article class="panel join-class-card">
        <span class="join-class-icon"><?= icon('key') ?></span><h2>Have a class code?</h2><p>Class codes are case-insensitive and only work while the class is open for enrollment.</p>
        <form id="access-form" novalidate>
            <label class="field-label" for="class-code">Class code</label>
            <div class="code-field"><input class="form-control" id="class-code" name="code" autocomplete="off" placeholder="Enter your class code" required minlength="6" maxlength="16" pattern="[A-Za-z0-9]{6,16}" aria-describedby="code-help"><span><?= icon('key') ?></span></div>
            <small class="field-help" id="code-help">Your enrollment may be approved automatically if your details match the official class roster.</small>
            <button class="button button-primary button-wide" type="submit">Request to join <?= icon('arrow', 'tiny-icon') ?></button>
            <p class="access-result" id="access-result" role="status" hidden></p>
        </form>
        <div class="access-notice"><?= icon('info') ?><p>If your enrollment is pending, the class and its examinations remain locked until your Professor approves your request.</p></div>
    </article>
</section>
