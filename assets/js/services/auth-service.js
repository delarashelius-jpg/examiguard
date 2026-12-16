import { setFormMessage } from '../ui/form-feedback.js';

const sessionKeys = [
    'egRole',
    'egName',
    'egEmail',
    'egStudentNumber',
    'egEnrollment',
    'egPendingRole',
    'egPendingEmail',
];

const clearAuthSession = () => {
    sessionKeys.forEach((key) => sessionStorage.removeItem(key));
};

const isInstitutionalEmail = (email) => /^[^\s@]+@plpasig\.edu\.ph$/i.test(email);

export function initAuth() {
    const body = document.body;
    const requiredRole = body.dataset.requiredRole;
    if (requiredRole) {
        const signedInRole = sessionStorage.getItem('egRole');
        if (!signedInRole) {
            window.location.replace('?page=login');
            return false;
        }
        if (signedInRole !== requiredRole) {
            window.location.replace('?page=unauthorized');
            return false;
        }
        window.addEventListener('pageshow', () => {
            const currentRole = sessionStorage.getItem('egRole');
            if (!currentRole) {
                window.location.replace('?page=login');
            } else if (currentRole !== requiredRole) {
                window.location.replace('?page=unauthorized');
            }
        });

        const signedInName = sessionStorage.getItem('egName') || 'ExamiGuard user';
        const signedInEmail = sessionStorage.getItem('egEmail') || '';
        const signedInStudentNumber = sessionStorage.getItem('egStudentNumber') || '';
        document.querySelectorAll('[data-user-name], [data-profile-name]').forEach((item) => { item.textContent = signedInName; });
        document.querySelectorAll('[data-profile-email]').forEach((item) => { item.textContent = signedInEmail; });
        document.querySelectorAll('[data-profile-student-number]').forEach((item) => {
            if (signedInStudentNumber) item.textContent = signedInStudentNumber + ' · Format checked, not verified';
        });
        document.querySelectorAll('[data-welcome-name]').forEach((item) => { item.textContent = signedInName.split(/\s+/)[0]; });
        document.querySelectorAll('[data-profile-role], [data-user-role]').forEach((item) => {
            item.textContent = signedInRole === 'admin' ? 'Administrator' : signedInRole.charAt(0).toUpperCase() + signedInRole.slice(1);
        });
        document.querySelectorAll('[data-user-initials], [data-profile-initials]').forEach((item) => {
            item.textContent = signedInName.trim().split(/\s+/).slice(0, 2).map((part) => part[0]).join('').toUpperCase();
        });
        document.querySelectorAll('.student-only-detail').forEach((item) => {
            item.hidden = signedInRole !== 'student';
        });
        const pendingBanner = document.getElementById('student-pending-banner');
        const enrollment = sessionStorage.getItem('egEnrollment') || 'approved';
        if (pendingBanner) pendingBanner.hidden = enrollment !== 'pending';
        const enrollmentBadge = document.querySelector('[data-enrollment-badge]');
        if (enrollmentBadge) {
            const badgeLabel = enrollment.charAt(0).toUpperCase() + enrollment.slice(1);
            enrollmentBadge.className = `status-badge status-${enrollment}`;
            const statusDot = document.createElement('span');
            statusDot.className = 'status-dot';
            enrollmentBadge.replaceChildren(statusDot, document.createTextNode(badgeLabel));
        }
    }

    const demoAccounts = JSON.parse(body.dataset.demoAccounts || '[]');
    const staffAllowlist = JSON.parse(body.dataset.staffAllowlist || '[]');
    const roleDashboards = JSON.parse(body.dataset.roleDashboards || '{}');
    const loginForm = document.getElementById('login-form');
    const loginMessage = document.getElementById('login-message');

    document.querySelectorAll('[data-demo-email]').forEach((button) => {
        button.addEventListener('click', () => {
            const account = demoAccounts.find((item) => item.email === button.dataset.demoEmail && item.status === 'active');
            if (!account) return;
            document.getElementById('login-email').value = account.email;
            document.getElementById('login-password').value = account.password;
            document.getElementById('login-email').focus();
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
            button.setAttribute('aria-pressed', String(!showing));
            if (button.hasAttribute('data-password-toggle-text')) {
                button.textContent = showing ? 'Show' : 'Hide';
            }
        });
    });

    loginForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const email = loginForm.elements.email.value.trim().toLocaleLowerCase();
        const password = loginForm.elements.password.value;
        if (!email || !password) {
            setFormMessage(loginMessage, 'Enter your institutional email and password.');
            return;
        }
        const account = demoAccounts.find((item) => item.email.toLocaleLowerCase() === email);
        if (!account || account.password !== password) {
            setFormMessage(loginMessage, 'Invalid institutional email or password.');
            return;
        }
        if (account.role !== 'student' && !staffAllowlist.some((item) => item.email.toLocaleLowerCase() === email && item.role === account.role && item.status === 'active')) {
            setFormMessage(loginMessage, 'This staff account is not authorized. Contact an Administrator.');
            return;
        }
        if (account.status === 'deactivated') {
            clearAuthSession();
            sessionStorage.setItem('egEmail', account.email);
            window.location.href = '?page=deactivated';
            return;
        }
        if (!roleDashboards[account.role]) {
            setFormMessage(loginMessage, 'This account has no configured workspace. Contact an Administrator.');
            return;
        }
        sessionStorage.setItem('egRole', account.role);
        sessionStorage.setItem('egName', account.name);
        sessionStorage.setItem('egEmail', account.email);
        sessionStorage.setItem('egStudentNumber', account.studentNumber || '');
        sessionStorage.setItem('egEnrollment', account.enrollment || 'approved');
        window.location.href = `?page=${roleDashboards[account.role]}`;
    });

    document.querySelectorAll('[data-register-role]').forEach((button) => {
        button.addEventListener('click', () => {
            const selected = button.dataset.registerRole;
            document.querySelectorAll('[data-register-role]').forEach((tab) => {
                const isSelected = tab === button && selected !== 'admin';
                tab.classList.toggle('is-active', isSelected);
                tab.setAttribute('aria-selected', String(isSelected));
            });
            const studentPanel = document.getElementById('student-registration-panel');
            if (studentPanel) studentPanel.hidden = selected !== 'student';
            const professorPanel = document.getElementById('professor-registration-panel');
            if (professorPanel) professorPanel.hidden = selected !== 'professor';
            const adminPanel = document.getElementById('admin-registration-notice');
            if (adminPanel) adminPanel.hidden = selected !== 'admin';
        });
    });

    const studentEmail = document.getElementById('student-email');
    const studentEmailHint = document.getElementById('student-email-hint');
    const studentNumber = document.getElementById('registration-student-number');
    const studentNumberHint = document.getElementById('student-number-validation');
    const studentEmailPattern = /^[a-z][a-z'-]*_[a-z][a-z'-]*@plpasig\.edu\.ph$/i;
    const studentNumberPattern = /^\d{2}-\d{5}$/;
    studentEmail?.addEventListener('input', () => {
        const valid = studentEmailPattern.test(studentEmail.value.trim());
        studentEmailHint.textContent = valid ? 'Looks valid · email verification is still required.' : 'Use surname_givenname@plpasig.edu.ph';
        studentEmailHint.classList.toggle('is-valid', valid);
    });
    studentNumber?.addEventListener('input', () => {
        const valid = studentNumberPattern.test(studentNumber.value.trim());
        studentNumberHint.textContent = valid ? 'Looks valid · this does not verify enrollment.' : 'Format: two-digit year, hyphen, five digits.';
        studentNumberHint.classList.toggle('is-valid', valid);
    });

    const savePendingRegistration = (role, email) => {
        sessionStorage.setItem('egPendingRole', role);
        sessionStorage.setItem('egPendingEmail', email);
        window.location.href = '?page=registered';
    };
    document.getElementById('student-registration-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const fullName = form.elements.fullName.value.trim();
        const email = form.elements.email.value.trim().toLocaleLowerCase();
        const number = form.elements.studentNumber.value.trim();
        const message = document.getElementById('student-register-message');
        if (fullName.length < 2) {
            setFormMessage(message, 'Enter your full name as it appears on your school records.');
            form.elements.fullName.focus();
            return;
        }
        if (!studentEmailPattern.test(email)) {
            setFormMessage(message, 'Use the institutional format surname_givenname@plpasig.edu.ph.');
            form.elements.email.focus();
            return;
        }
        if (!studentNumberPattern.test(number)) {
            setFormMessage(message, 'Use the student number format YY-NNNNN. This format check does not verify enrollment.');
            form.elements.studentNumber.focus();
            return;
        }
        if (demoAccounts.some((item) => item.email.toLocaleLowerCase() === email || item.studentNumber === number)) {
            setFormMessage(message, 'That email or student number is already in use. Check your details or sign in.');
            return;
        }
        if (form.elements.password.value.length < 8 || form.elements.password.value !== form.elements.confirmPassword.value) {
            setFormMessage(message, 'Use a password of at least 8 characters and make sure both password fields match.');
            form.elements.password.focus();
            return;
        }
        if (!form.elements.terms.checked) {
            setFormMessage(message, 'Please accept the Terms and Privacy notice to continue.');
            return;
        }
        savePendingRegistration('Student', email);
    });

    const professorEmail = document.getElementById('professor-email');
    const allowlistStatus = document.getElementById('allowlist-status');
    const isAllowedProfessor = (email) => staffAllowlist.some((item) => item.email.toLocaleLowerCase() === email && item.role === 'professor' && item.status === 'active');
    professorEmail?.addEventListener('input', () => {
        const email = professorEmail.value.trim().toLocaleLowerCase();
        if (!email) {
            allowlistStatus.textContent = 'Enter your staff email to check demo allowlist access.';
            allowlistStatus.className = 'allowlist-status';
        } else if (isAllowedProfessor(email)) {
            allowlistStatus.textContent = 'Authorized staff email found. Continue to the demo verification step.';
            allowlistStatus.className = 'allowlist-status is-valid';
        } else {
            allowlistStatus.textContent = 'This email is not on the Professor allowlist. Ask an Administrator to authorize it.';
            allowlistStatus.className = 'allowlist-status is-invalid';
        }
    });
    document.getElementById('professor-registration-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const fullName = form.elements.fullName.value.trim();
        const email = form.elements.email.value.trim().toLocaleLowerCase();
        const message = document.getElementById('professor-register-message');
        if (fullName.length < 2) {
            setFormMessage(message, 'Enter your full name.');
            form.elements.fullName.focus();
            return;
        }
        if (!isInstitutionalEmail(email)) {
            setFormMessage(message, 'Enter a valid institutional email ending in @plpasig.edu.ph.');
            form.elements.email.focus();
            return;
        }
        if (!isAllowedProfessor(email)) {
            setFormMessage(message, 'Professor registration is restricted. This institutional email is not on the active staff allowlist.');
            form.elements.email.focus();
            return;
        }
        if (demoAccounts.some((item) => item.email.toLocaleLowerCase() === email)) {
            setFormMessage(message, 'A demo account already exists for this address. Sign in instead.');
            return;
        }
        if (form.elements.password.value.length < 8 || form.elements.password.value !== form.elements.confirmPassword.value) {
            setFormMessage(message, 'Use a password of at least 8 characters and make sure both password fields match.');
            form.elements.password.focus();
            return;
        }
        if (!form.elements.terms.checked) {
            setFormMessage(message, 'Please accept the Terms and Privacy notice to continue.');
            return;
        }
        savePendingRegistration('Professor', email);
    });

    document.getElementById('forgot-password-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const email = event.currentTarget.elements.email.value.trim();
        if (!isInstitutionalEmail(email)) {
            setFormMessage(document.getElementById('recovery-message'), 'Enter a valid institutional email ending in @plpasig.edu.ph.');
            return;
        }
        sessionStorage.setItem('egPendingEmail', email);
        const message = document.getElementById('recovery-message');
        setFormMessage(message, 'If an account exists for this address, recovery instructions would be sent. Demo email delivery is disabled.', 'success');
        document.getElementById('recovery-reset-link')?.removeAttribute('hidden');
    });
    document.getElementById('reset-password-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        if (form.elements.password.value.length < 8 || form.elements.password.value !== form.elements.confirmPassword.value) {
            setFormMessage(document.getElementById('reset-message'), 'Use at least 8 characters and make sure both passwords match.');
            return;
        }
        setFormMessage(document.getElementById('reset-message'), 'Demo reset complete. The sample account password is unchanged; sign in with Demo123!.', 'success');
    });
    document.querySelectorAll('[data-pending-email]').forEach((item) => {
        item.textContent = sessionStorage.getItem('egPendingEmail') || sessionStorage.getItem('egEmail') || 'your institutional email';
    });
    document.querySelectorAll('[data-pending-role]').forEach((item) => {
        item.textContent = sessionStorage.getItem('egPendingRole') || 'account';
    });

    const logoutDialog = document.getElementById('logout-confirmation');
    let logoutTrigger = null;
    document.querySelectorAll('[data-signout]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!logoutDialog || logoutDialog.open) return;
            logoutTrigger = button;
            logoutDialog.showModal();
            document.body.classList.add('modal-open');
            logoutDialog.querySelector('[data-logout-cancel]')?.focus();
        });
    });
    document.querySelector('[data-logout-cancel]')?.addEventListener('click', () => logoutDialog?.close());
    logoutDialog?.addEventListener('close', () => {
        document.body.classList.remove('modal-open');
        if (logoutTrigger?.isConnected) logoutTrigger.focus();
        logoutTrigger = null;
    });
    logoutDialog?.addEventListener('click', (event) => {
        if (event.target === logoutDialog) logoutDialog.close();
    });
    document.querySelector('[data-logout-confirm]')?.addEventListener('click', () => {
        if (!logoutDialog?.open) return;
        logoutTrigger = null;
        logoutDialog.close();
        clearAuthSession();
        window.location.replace('?page=login');
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && logoutDialog?.open) {
            event.preventDefault();
            event.stopImmediatePropagation();
            logoutDialog.close();
        }
    });

    return true;
}
