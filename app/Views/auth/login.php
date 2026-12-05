<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login') ?> | Task Manager</title>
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
                <h2 class="side-title mb-3">Pick up right where you left off.</h2>
                <p class="side-text mb-4">Your tasks, due dates and progress are waiting. Log in and keep things moving.</p>

                <div class="side-card" aria-hidden="true">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Today</strong>
                        <span class="small" style="opacity:.85">2 of 3 done</span>
                    </div>
                    <div class="side-task"><i class="bi bi-check-circle-fill"></i><span class="done">Review project brief</span></div>
                    <div class="side-task"><i class="bi bi-check-circle-fill"></i><span class="done">Update task statuses</span></div>
                    <div class="side-task"><i class="bi bi-circle"></i><span>Send weekly summary</span></div>
                </div>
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
                <h1 class="mb-2">Welcome back</h1>
                <p class="auth-sub mb-4">Log in to manage your tasks.</p>

                <?php
                $errors  = session()->getFlashdata('errors');
                $message = session()->getFlashdata('message');
                // Shown as a popup (partials/auth_popup) at the end of the page
                $popup = null;
                if ($errors) {
                    $list  = array_values((array) $errors);
                    $popup = ['type' => 'error', 'messages' => $list, 'button' => 'Try again',
                        'title' => $list === ['Please login first.'] ? 'Login required' : 'Login failed'];
                } elseif ($message) {
                    $popup = ['type' => 'success', 'messages' => [$message], 'button' => 'Continue',
                        'title' => str_starts_with($message, 'Account created') ? 'Account created!' : ($message === 'Logged out.' ? 'See you soon!' : 'All set!')];
                }
                ?>

                <form action="/login" method="post" id="loginForm" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <div class="input-icon">
                            <i class="bi bi-envelope lead-icon" aria-hidden="true"></i>
                            <input type="email" name="email" id="email" class="form-control<?= $errors ? ' is-invalid' : '' ?>"
                                placeholder="you@example.com" value="<?= old('email') /* old() already HTML-escapes */ ?>"
                                autocomplete="email" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-icon has-toggle">
                            <i class="bi bi-lock lead-icon" aria-hidden="true"></i>
                            <input type="password" name="password" id="password" class="form-control<?= $errors ? ' is-invalid' : '' ?>"
                                placeholder="Enter your password" autocomplete="current-password" required>
                            <button type="button" class="toggle-pass" data-target="password"
                                aria-label="Show password" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-brand w-100" id="loginBtn">
                        <span class="btn-label">Log in</span>
                    </button>
                </form>

                <p class="text-center mt-4 mb-0 auth-sub">
                    Don't have an account? <a href="/register" class="link-brand">Create one</a>
                </p>
            </div>

            <p class="auth-footer mb-0">Your data stays private to your account.</p>
        </main>
    </div>

    <?= $popup ? view('partials/auth_popup', $popup) : '' ?>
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

        // Browser validation + loading state (prevents double submit)
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                this.reportValidity();
                return;
            }
            var btn = document.getElementById('loginBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Logging in...';
        });
    </script>
</body>

</html>
