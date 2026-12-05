<?php
// Validation errors are keyed by field name (name, email, password, confirm).
$errors = (array) (session()->getFlashdata('errors') ?? []);
$invalid = static fn (string $field): string => isset($errors[$field]) ? ' is-invalid' : '';
$fieldError = static fn (string $field): string => isset($errors[$field])
    ? '<div class="field-error" id="' . $field . '-error"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>' . esc($errors[$field]) . '</div>'
    : '';
$describedBy = static fn (string $field, string $extra = ''): string =>
    trim((isset($errors[$field]) ? $field . '-error ' : '') . $extra);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Register') ?> | Task Manager</title>
    <?= view('partials/theme_head') ?>
    <link href="/assets/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/auth.css" rel="stylesheet">
    <link href="/assets/css/theme.css" rel="stylesheet">
</head>

<body>
    <div class="auth-wrap">
        <!-- Brand panel (hidden on small screens) -->
        <aside class="auth-side">
            <div class="live-bg" aria-hidden="true">
                <span class="glow g1"></span><span class="glow g2"></span><span class="glow g3"></span>
                <span class="p"></span><span class="p"></span><span class="p"></span><span class="p"></span>
                <span class="p"></span><span class="p"></span><span class="p"></span>
            </div>
            <a href="/" class="brand-logo"><i class="bi bi-check2-square" aria-hidden="true"></i> Task Manager</a>

            <div>
                <h2 class="side-title mb-3">Start organizing your work in minutes.</h2>
                <p class="side-text mb-4">Create a free account and turn your to-dos into finished tasks.</p>

                <ul class="side-benefits">
                    <li>
                        <span class="b-icon"><i class="bi bi-list-check" aria-hidden="true"></i></span>
                        <span><strong>All your tasks in one place</strong><small>Titles, descriptions and due dates.</small></span>
                    </li>
                    <li>
                        <span class="b-icon"><i class="bi bi-bar-chart-steps" aria-hidden="true"></i></span>
                        <span><strong>Track every status</strong><small>Pending, in-progress, completed.</small></span>
                    </li>
                    <li>
                        <span class="b-icon"><i class="bi bi-envelope-paper" aria-hidden="true"></i></span>
                        <span><strong>Email summaries</strong><small>Send your task list to any inbox.</small></span>
                    </li>
                </ul>
            </div>

            <p class="small mb-0" style="opacity:.75">&copy; <?= date('Y') ?> Task Manager</p>
        </aside>

        <!-- Form panel -->
        <main class="auth-main">
            <div class="auth-top">
                <a href="/" class="brand-logo"><i class="bi bi-check2-square" aria-hidden="true"></i> Task Manager</a>
                <div class="d-flex align-items-center gap-3">
                    <a href="/" class="back-link"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to home</a>
                    <?= view('partials/theme_toggle') ?>
                </div>
            </div>

            <div class="auth-form-box">
                <h1 class="mb-2">Create your account</h1>
                <p class="auth-sub mb-4">It's free and only takes a minute.</p>


                <form action="/register" method="post" id="registerForm" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Full name</label>
                        <div class="input-icon">
                            <i class="bi bi-person lead-icon" aria-hidden="true"></i>
                            <input type="text" name="name" id="name" class="form-control<?= $invalid('name') ?>"
                                placeholder="Juan Dela Cruz" value="<?= old('name') /* old() already HTML-escapes */ ?>"
                                autocomplete="name" minlength="2" required autofocus
                                <?= $describedBy('name') ? 'aria-describedby="' . $describedBy('name') . '"' : '' ?>>
                        </div>
                        <?= $fieldError('name') ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <div class="input-icon">
                            <i class="bi bi-envelope lead-icon" aria-hidden="true"></i>
                            <input type="email" name="email" id="email" class="form-control<?= $invalid('email') ?>"
                                placeholder="you@example.com" value="<?= old('email') ?>"
                                autocomplete="email" required
                                <?= $describedBy('email') ? 'aria-describedby="' . $describedBy('email') . '"' : '' ?>>
                        </div>
                        <?= $fieldError('email') ?>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-icon has-toggle">
                            <i class="bi bi-lock lead-icon" aria-hidden="true"></i>
                            <input type="password" name="password" id="password" class="form-control<?= $invalid('password') ?>"
                                placeholder="At least 6 characters" autocomplete="new-password" minlength="6" required
                                aria-describedby="<?= $describedBy('password', 'password-hint') ?>">
                            <button type="button" class="toggle-pass" data-target="password"
                                aria-label="Show password" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="strength" id="strength" data-level="0" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
                        <div class="field-hint" id="password-hint" aria-live="polite">Use 6+ characters. Mix letters, numbers and symbols for a stronger password.</div>
                        <?= $fieldError('password') ?>
                    </div>

                    <div class="mb-4">
                        <label for="confirm" class="form-label">Confirm password</label>
                        <div class="input-icon has-toggle">
                            <i class="bi bi-shield-lock lead-icon" aria-hidden="true"></i>
                            <input type="password" name="confirm" id="confirm" class="form-control<?= $invalid('confirm') ?>"
                                placeholder="Re-enter your password" autocomplete="new-password" required
                                aria-describedby="<?= $describedBy('confirm', 'confirm-hint') ?>">
                            <button type="button" class="toggle-pass" data-target="confirm"
                                aria-label="Show password" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="field-hint" id="confirm-hint" aria-live="polite"></div>
                        <?= $fieldError('confirm') ?>
                    </div>

                    <button type="submit" class="btn btn-brand w-100" id="registerBtn">Create account</button>
                </form>

                <p class="text-center mt-4 mb-0 auth-sub">
                    Already have an account? <a href="/login" class="link-brand">Log in</a>
                </p>
            </div>

            <p class="auth-footer mb-0">Your data stays private to your account.</p>
        </main>
    </div>

    <?= $errors ? view('partials/auth_popup', [
        'type'     => 'error',
        'title'    => "Couldn't create your account",
        'messages' => array_values($errors),
        'button'   => 'Fix it',
    ]) : '' ?>
    <script src="/assets/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/theme.js"></script>
    <script>
        // Show / hide password
        document.querySelectorAll('.toggle-pass').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show);
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });

        var pass = document.getElementById('password');
        var confirmInput = document.getElementById('confirm');
        var meter = document.getElementById('strength');
        var passHint = document.getElementById('password-hint');
        var confirmHint = document.getElementById('confirm-hint');
        var labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];

        // Rough strength score: length + character variety (UI hint only; server enforces min 6)
        function strength(v) {
            if (!v) return 0;
            if (v.length < 6) return 1;
            var score = 1;
            if (v.length >= 10) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) score++;
            return Math.min(score, 4);
        }

        function checkMatch() {
            if (!confirmInput.value) { confirmHint.textContent = ''; confirmHint.className = 'field-hint'; return; }
            var ok = confirmInput.value === pass.value;
            confirmHint.textContent = ok ? 'Passwords match.' : 'Passwords do not match.';
            confirmHint.className = 'field-hint ' + (ok ? 'ok' : 'bad');
            confirmInput.setCustomValidity(ok ? '' : 'Passwords do not match.');
        }

        pass.addEventListener('input', function () {
            var level = strength(pass.value);
            meter.dataset.level = level;
            passHint.textContent = !pass.value
                ? 'Use 6+ characters. Mix letters, numbers and symbols for a stronger password.'
                : (pass.value.length < 6 ? 'Too short: at least 6 characters.' : 'Strength: ' + labels[level]);
            passHint.className = 'field-hint' + (pass.value && pass.value.length < 6 ? ' bad' : (level >= 3 ? ' ok' : ''));
            checkMatch();
        });
        confirmInput.addEventListener('input', checkMatch);

        // Browser validation + loading state (prevents double submit)
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            checkMatch();
            if (!this.checkValidity()) {
                e.preventDefault();
                this.reportValidity();
                return;
            }
            var btn = document.getElementById('registerBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Creating account...';
        });
    </script>
</body>

</html>
