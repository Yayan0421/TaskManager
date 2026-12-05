<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$errors = (array) (session()->getFlashdata('errors') ?? []);
// old() escapes submitted input but returns its default raw, so escape DB values ourselves
$val  = static fn (string $field, ?string $fallback) => old($field) ?? esc((string) $fallback);
$err  = static fn (string $f): string => isset($errors[$f])
    ? '<div class="field-error" id="' . $f . '-error"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>' . esc($errors[$f]) . '</div>' : '';
$inv  = static fn (string $f): string => isset($errors[$f]) ? ' is-invalid' : '';
$aria = static fn (string $f): string => isset($errors[$f]) ? ' aria-invalid="true" aria-describedby="' . $f . '-error"' : '';
$initial   = mb_strtoupper(mb_substr((string) $user['name'], 0, 1));
$avatarUrl = \App\Models\UserModel::avatarUrl($user['avatar'] ?? null);
?>

<!-- Header -->
<section class="surface profile-hero mb-4">
    <div class="d-flex flex-wrap align-items-end gap-3 pt-4">
        <div class="avatar-xl">
            <?php if ($avatarUrl): ?>
                <img src="<?= esc($avatarUrl, 'attr') ?>" alt="<?= esc($user['name'], 'attr') ?>'s profile photo">
            <?php else: ?>
                <span aria-hidden="true"><?= esc($initial) ?></span>
            <?php endif; ?>
            <a href="#photo" class="avatar-edit" aria-label="Change profile photo" title="Change photo"><i class="bi bi-camera" aria-hidden="true"></i></a>
        </div>
        <div class="flex-grow-1">
            <h1 class="profile-name"><?= esc($user['name']) ?></h1>
            <div class="text-muted-2">
                <i class="bi bi-envelope me-1" aria-hidden="true"></i><?= esc($user['email']) ?>
                <?php if (! empty($user['created_at'])): ?>
                    <span class="mx-2" aria-hidden="true">&middot;</span>
                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>Member since <?= date('F Y', strtotime($user['created_at'])) ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="d-flex surface py-2">
            <div class="mini-stat"><b><?= $stats['total'] ?></b><span>Tasks</span></div>
            <div class="mini-stat"><b><?= $stats['completed'] ?></b><span>Completed</span></div>
            <div class="mini-stat"><b><?= $rate ?>%</b><span>Done rate</span></div>
        </div>
    </div>
</section>

<?php if ($errors): ?>
    <div class="alert alert-danger app-alert" role="alert">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
        <span>Please fix the highlighted field<?= count($errors) > 1 ? 's' : '' ?> below.</span>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Section nav -->
    <div class="col-lg-3 d-none d-lg-block">
        <nav class="surface p-2 profile-nav" aria-label="Profile sections">
            <a href="#photo"><i class="bi bi-camera" aria-hidden="true"></i>Profile photo</a>
            <a href="#details"><i class="bi bi-person" aria-hidden="true"></i>Profile details</a>
            <a href="#security"><i class="bi bi-shield-lock" aria-hidden="true"></i>Password</a>
            <a href="#api"><i class="bi bi-key" aria-hidden="true"></i>API access</a>
            <a href="#danger" class="danger"><i class="bi bi-exclamation-octagon" aria-hidden="true"></i>Delete account</a>
        </nav>
    </div>

    <div class="col-lg-9 d-grid gap-4">
        <!-- Photo -->
        <section class="surface settings-card" id="photo" aria-labelledby="h-photo">
            <h2 id="h-photo">Profile photo</h2>
            <p class="lead-sm">JPG, PNG, WebP or GIF, up to 2 MB. It will be cropped to a square.</p>
            <form action="/profile/avatar" method="post" enctype="multipart/form-data" id="photoForm" novalidate>
                <?= csrf_field() ?>
                <div class="photo-row">
                    <div class="photo-preview" id="photoPreview">
                        <?php if ($avatarUrl): ?>
                            <img src="<?= esc($avatarUrl, 'attr') ?>" alt="Current profile photo">
                        <?php else: ?>
                            <span aria-hidden="true"><?= esc($initial) ?></span>
                        <?php endif; ?>
                    </div>
                    <label class="drop-zone" id="dropZone" for="avatar">
                        <span class="dz-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                        <span>
                            <strong class="d-block" id="dzTitle">Click to choose a photo</strong>
                            <small class="text-muted-2" id="dzSub">or drag and drop it here</small>
                        </span>
                        <input type="file" name="avatar" id="avatar" class="visually-hidden" accept="image/jpeg,image/png,image/webp,image/gif"<?= $aria('avatar') ?>>
                    </label>
                </div>
                <?= $err('avatar') ?>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="submit" class="btn btn-brand" id="photoSave" disabled><i class="bi bi-upload me-1" aria-hidden="true"></i>Save photo</button>
                    <button type="button" class="btn btn-soft d-none" id="photoCancel">Cancel</button>
                </div>
            </form>
            <?php if ($avatarUrl): ?>
                <form action="/profile/avatar/remove" method="post" class="mt-2" onsubmit="return confirm('Remove your profile photo?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-link text-danger p-0 small text-decoration-none"><i class="bi bi-trash3 me-1" aria-hidden="true"></i>Remove current photo</button>
                </form>
            <?php endif; ?>
        </section>

        <!-- Details -->
        <section class="surface settings-card" id="details" aria-labelledby="h-details">
            <h2 id="h-details">Profile details</h2>
            <p class="lead-sm">Your name is shown in the app. Your email is used to log in.</p>
            <form action="/profile" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Full name</label>
                        <input type="text" id="name" name="name" class="form-control<?= $inv('name') ?>" maxlength="100"
                            value="<?= $val('name', $user['name']) ?>" autocomplete="name" required<?= $aria('name') ?>>
                        <?= $err('name') ?>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" id="email" name="email" class="form-control<?= $inv('email') ?>" maxlength="255"
                            value="<?= $val('email', $user['email']) ?>" autocomplete="email" required<?= $aria('email') ?>>
                        <?= $err('email') ?>
                    </div>
                </div>
                <div class="mt-4"><button type="submit" class="btn btn-brand">Save changes</button></div>
            </form>
        </section>

        <!-- Password -->
        <section class="surface settings-card" id="security" aria-labelledby="h-security">
            <h2 id="h-security">Change password</h2>
            <p class="lead-sm">Use at least 6 characters. You'll stay logged in on this device.</p>
            <form action="/profile/password" method="post" id="pwForm" novalidate>
                <?= csrf_field() ?>
                <input type="text" name="username" value="<?= esc($user['email'], 'attr') ?>" autocomplete="username" hidden>
                <div class="row g-3">
                    <div class="col-md-12" style="max-width:420px">
                        <label for="current_password" class="form-label">Current password</label>
                        <div class="pw-wrap">
                            <input type="password" id="current_password" name="current_password" class="form-control<?= $inv('current_password') ?>"
                                autocomplete="current-password" required<?= $aria('current_password') ?>>
                            <button type="button" class="pw-toggle" data-target="current_password" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                        <?= $err('current_password') ?>
                    </div>
                    <div class="col-md-6">
                        <label for="new_password" class="form-label">New password</label>
                        <div class="pw-wrap">
                            <input type="password" id="new_password" name="new_password" class="form-control<?= $inv('new_password') ?>"
                                autocomplete="new-password" minlength="6" required aria-describedby="pw-hint<?= isset($errors['new_password']) ? ' new_password-error' : '' ?>">
                            <button type="button" class="pw-toggle" data-target="new_password" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                        <div class="strength" id="strength" data-level="0" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
                        <div class="field-hint" id="pw-hint" aria-live="polite">Mix letters, numbers and symbols for a stronger password.</div>
                        <?= $err('new_password') ?>
                    </div>
                    <div class="col-md-6">
                        <label for="confirm_password" class="form-label">Confirm new password</label>
                        <div class="pw-wrap">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control<?= $inv('confirm_password') ?>"
                                autocomplete="new-password" required aria-describedby="confirm-hint<?= isset($errors['confirm_password']) ? ' confirm_password-error' : '' ?>">
                            <button type="button" class="pw-toggle" data-target="confirm_password" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                        <div class="field-hint" id="confirm-hint" aria-live="polite"></div>
                        <?= $err('confirm_password') ?>
                    </div>
                </div>
                <div class="mt-4"><button type="submit" class="btn btn-brand">Update password</button></div>
            </form>
        </section>

        <!-- API token -->
        <section class="surface settings-card" id="api" aria-labelledby="h-api">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <div>
                    <h2 id="h-api">API access</h2>
                    <p class="lead-sm mb-3">Use a token to call the REST API from Postman or your own apps.</p>
                </div>
                <?php if (! empty($user['api_token'])): ?>
                    <span class="pill p-low" style="background:var(--tone-green-bg);color:var(--tone-green-fg)"><span class="status-dot" style="background:var(--s-done)" aria-hidden="true"></span>Token active</span>
                <?php else: ?>
                    <span class="pill" style="background:var(--tone-gray-bg);color:var(--tone-gray-fg)"><span class="status-dot" style="background:var(--muted)" aria-hidden="true"></span>No active token</span>
                <?php endif; ?>
            </div>

            <?php if ($newToken): ?>
                <div class="alert alert-warning app-alert mb-3" role="status" style="background:var(--tone-amber-bg);color:var(--tone-amber-fg)">
                    <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                    <span><strong>Copy your token now.</strong> For your security it won't be shown again. Treat it like a password.</span>
                </div>
                <div class="token-box mb-3">
                    <code id="tokenValue"><?= esc($newToken) ?></code>
                    <button type="button" class="btn btn-sm btn-light" id="copyToken"><i class="bi bi-clipboard me-1" aria-hidden="true"></i><span>Copy</span></button>
                </div>
            <?php endif; ?>

            <p class="small text-muted-2 mb-3">
                Send it as <code>Authorization: Bearer &lt;token&gt;</code>. Creating a new token replaces the old one,
                and logging in through <code>POST /api/login</code> also creates a new one.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <form action="/profile/token" method="post" class="m-0"
                    <?= ! empty($user['api_token']) ? 'onsubmit="return confirm(\'Create a new token? The current one will stop working.\')"' : '' ?>>
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-brand"><i class="bi bi-key me-1" aria-hidden="true"></i><?= ! empty($user['api_token']) ? 'Regenerate token' : 'Create token' ?></button>
                </form>
                <?php if (! empty($user['api_token'])): ?>
                    <form action="/profile/token/revoke" method="post" class="m-0"
                        onsubmit="return confirm('Revoke your API token? Apps using it will stop working.')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-soft-danger"><i class="bi bi-x-circle me-1" aria-hidden="true"></i>Revoke token</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>

        <!-- Danger zone -->
        <section class="surface settings-card danger" id="danger" aria-labelledby="h-danger">
            <h2 id="h-danger" class="text-danger"><i class="bi bi-exclamation-octagon me-1" aria-hidden="true"></i>Delete account</h2>
            <p class="lead-sm">This permanently deletes your account and <strong><?= $stats['total'] ?> task<?= $stats['total'] === 1 ? '' : 's' ?></strong>. This cannot be undone.</p>
            <form action="/profile/delete" method="post" novalidate
                onsubmit="return confirm('Delete your account and all your tasks permanently? This cannot be undone.')">
                <?= csrf_field() ?>
                <div style="max-width:420px">
                    <label for="delete_password" class="form-label">Enter your password to confirm</label>
                    <input type="password" id="delete_password" name="delete_password" class="form-control<?= $inv('delete_password') ?>"
                        autocomplete="current-password" required<?= $aria('delete_password') ?>>
                    <?= $err('delete_password') ?>
                </div>
                <div class="mt-3"><button type="submit" class="btn btn-danger" style="border-radius:10px">Delete my account</button></div>
            </form>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Show / hide password fields
    document.querySelectorAll('.pw-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show);
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    // Strength meter + match check (UI hints only; the server enforces the rules)
    var pw = document.getElementById('new_password');
    var cf = document.getElementById('confirm_password');
    var meter = document.getElementById('strength');
    var hint = document.getElementById('pw-hint');
    var cHint = document.getElementById('confirm-hint');
    var labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    function score(v) {
        if (!v) return 0;
        if (v.length < 6) return 1;
        var s = 1;
        if (v.length >= 10) s++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
        if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) s++;
        return Math.min(s, 4);
    }
    function match() {
        if (!cf.value) { cHint.textContent = ''; cHint.className = 'field-hint'; return; }
        var ok = cf.value === pw.value;
        cHint.textContent = ok ? 'Passwords match.' : 'Passwords do not match.';
        cHint.className = 'field-hint ' + (ok ? 'ok' : 'bad');
    }
    pw.addEventListener('input', function () {
        var l = score(pw.value);
        meter.dataset.level = l;
        hint.textContent = !pw.value ? 'Mix letters, numbers and symbols for a stronger password.'
            : (pw.value.length < 6 ? 'Too short: at least 6 characters.' : 'Strength: ' + labels[l]);
        hint.className = 'field-hint' + (pw.value && pw.value.length < 6 ? ' bad' : (l >= 3 ? ' ok' : ''));
        match();
    });
    cf.addEventListener('input', match);

    // Profile photo: preview before upload, drag & drop, quick client-side checks
    (function () {
        var input = document.getElementById('avatar');
        var zone = document.getElementById('dropZone');
        var preview = document.getElementById('photoPreview');
        var save = document.getElementById('photoSave');
        var cancel = document.getElementById('photoCancel');
        var title = document.getElementById('dzTitle');
        var sub = document.getElementById('dzSub');
        var original = preview.innerHTML;
        var allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        function reset(msg) {
            input.value = '';
            preview.innerHTML = original;
            save.disabled = true;
            cancel.classList.add('d-none');
            title.textContent = 'Click to choose a photo';
            sub.textContent = msg || 'or drag and drop it here';
            sub.className = msg ? 'text-danger small' : 'text-muted-2 small';
        }
        function show(file) {
            if (!file) return reset();
            if (allowed.indexOf(file.type) === -1) return reset('Use a JPG, PNG, WebP or GIF image.');
            if (file.size > 2 * 1024 * 1024) return reset('Image is too large (max 2 MB).');
            var img = document.createElement('img');
            img.alt = 'Preview of new profile photo';
            img.src = URL.createObjectURL(file);
            preview.innerHTML = '';
            preview.appendChild(img);
            save.disabled = false;
            cancel.classList.remove('d-none');
            title.textContent = file.name;
            sub.textContent = (file.size / 1024).toFixed(0) + ' KB · ready to save';
            sub.className = 'text-muted-2 small';
        }
        input.addEventListener('change', function () { show(input.files[0]); });
        cancel.addEventListener('click', function () { reset(); });
        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('dragover'); });
        });
        zone.addEventListener('drop', function (e) {
            if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; show(input.files[0]); }
        });
        document.getElementById('photoForm').addEventListener('submit', function () {
            save.disabled = true;
            save.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Uploading...';
        });
    })();

    // Copy new API token
    var copyBtn = document.getElementById('copyToken');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var text = document.getElementById('tokenValue').textContent;
            var done = function () { copyBtn.querySelector('span').textContent = 'Copied!'; setTimeout(function () { copyBtn.querySelector('span').textContent = 'Copy'; }, 2000); };
            if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done); }
            else { var r = document.createRange(); r.selectNode(document.getElementById('tokenValue')); getSelection().removeAllRanges(); getSelection().addRange(r); document.execCommand('copy'); done(); }
        });
    }
</script>
<?= $this->endSection() ?>
