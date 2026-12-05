<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Task Manager') ?> | Task Manager</title>
    <?= view('partials/theme_head') ?>
    <link href="/assets/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
    <link href="/assets/css/theme.css" rel="stylesheet">
</head>

<body>
    <?php
    $path     = '/' . trim(service('request')->getUri()->getPath(), '/');
    $userName = (string) session()->get('user_name');
    ?>
    <nav class="navbar navbar-expand-md app-nav py-2 sticky-top">
        <div class="container">
            <a class="brand-logo" href="/"><i class="bi bi-check2-square" aria-hidden="true"></i> Task Manager</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#appNav"
                aria-controls="appNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="appNav">
                <?php if (session()->get('logged_in')): ?>
                    <ul class="navbar-nav ms-md-4 me-auto gap-md-1 mt-3 mt-md-0">
                        <li class="nav-item">
                            <a class="nav-link<?= $path === '/dashboard' ? ' active' : '' ?>" href="/dashboard"
                                <?= $path === '/dashboard' ? 'aria-current="page"' : '' ?>><i class="bi bi-grid-1x2 me-1" aria-hidden="true"></i>Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $path === '/tasks' ? ' active' : '' ?>" href="/tasks"
                                <?= $path === '/tasks' ? 'aria-current="page"' : '' ?>><i class="bi bi-list-check me-1" aria-hidden="true"></i>My Tasks</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $path === '/tasks/create' ? ' active' : '' ?>" href="/tasks/create"
                                <?= $path === '/tasks/create' ? 'aria-current="page"' : '' ?>><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New Task</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $path === '/rewards' ? ' active' : '' ?>" href="/rewards"
                                <?= $path === '/rewards' ? 'aria-current="page"' : '' ?>><i class="bi bi-trophy me-1" aria-hidden="true"></i>Rewards</a>
                        </li>
                    </ul>
                    <div class="me-2 my-2 my-md-0"><?= view('partials/theme_toggle') ?></div>
                    <div class="dropdown my-2 my-md-0">
                        <button class="user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar" aria-hidden="true">
                                <?php if ($avatar = \App\Models\UserModel::avatarUrl(session()->get('user_avatar'))): ?>
                                    <img src="<?= esc($avatar, 'attr') ?>" alt="">
                                <?php else: ?>
                                    <?= esc(mb_strtoupper(mb_substr($userName, 0, 1))) ?>
                                <?php endif; ?>
                            </span>
                            <span><?= esc($userName) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item<?= $path === '/profile' ? ' active' : '' ?>" href="/profile"><i class="bi bi-person me-2" aria-hidden="true"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="/"><i class="bi bi-house me-2" aria-hidden="true"></i>Home page</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/logout"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Log out</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="ms-auto d-flex gap-2 my-2 my-md-0">
                        <?= view('partials/theme_toggle') ?>
                        <a class="btn btn-soft" href="/login">Log in</a>
                        <a class="btn btn-brand" href="/register">Sign up</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success app-alert alert-dismissible fade show" role="status">
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <span><?= esc(session()->getFlashdata('message')) ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php $flashErrors = session()->getFlashdata('errors'); ?>
        <?php if ($flashErrors && empty($fieldErrorsInline)): ?>
            <div class="alert alert-danger app-alert" role="alert">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                <div>
                    <?php foreach ((array) $flashErrors as $err): ?>
                        <div><?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <?php $unlockedRewards = session()->getFlashdata('unlocked'); ?>
    <?php if ($unlockedRewards): ?>
        <!-- Reward unlocked celebration -->
        <div class="modal fade" id="rewardModal" tabindex="-1" aria-labelledby="rewardTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content reward-modal text-center">
                    <div class="confetti" aria-hidden="true"></div>
                    <div class="modal-body p-4 p-md-5">
                        <div class="reward-burst mx-auto mb-3" aria-hidden="true"><i class="bi <?= esc($unlockedRewards[0]['icon'], 'attr') ?>"></i></div>
                        <p class="text-brand fw-semibold small text-uppercase mb-1" style="letter-spacing:.08em">
                            <?= count($unlockedRewards) > 1 ? count($unlockedRewards) . ' rewards unlocked!' : ($unlockedRewards[0]['weekly'] ? 'Challenge complete!' : 'Badge unlocked!') ?>
                        </p>
                        <h2 class="h4 fw-bold mb-3" id="rewardTitle"><?= esc($unlockedRewards[0]['title']) ?></h2>
                        <ul class="list-unstyled mb-4">
                            <?php foreach ($unlockedRewards as $r): ?>
                                <li class="reward-line"><i class="bi <?= esc($r['icon'], 'attr') ?> text-brand me-2" aria-hidden="true"></i><?= esc($r['title']) ?> <span class="xp-chip ms-2">+<?= (int) $r['xp'] ?> XP</span></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="/rewards" class="btn btn-soft">View rewards</a>
                            <button type="button" class="btn btn-brand" data-bs-dismiss="modal">Awesome!</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script src="/assets/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/theme.js"></script>
    <?php if ($unlockedRewards): ?>
        <script>
            (function () {
                var el = document.getElementById('rewardModal');
                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    var box = el.querySelector('.confetti');
                    var colors = ['#f26b2a', '#f5b301', '#0f7a4a', '#4f6bd8', '#ff8fab'];
                    for (var i = 0; i < 40; i++) {
                        var p = document.createElement('i');
                        p.style.left = Math.random() * 100 + '%';
                        p.style.background = colors[i % colors.length];
                        p.style.animationDelay = (Math.random() * 0.6) + 's';
                        p.style.animationDuration = (1.6 + Math.random() * 1.2) + 's';
                        p.style.setProperty('--r', (Math.random() * 720 - 360) + 'deg');
                        box.appendChild(p);
                    }
                }
                bootstrap.Modal.getOrCreateInstance(el).show();
            })();
        </script>
    <?php endif; ?>
    <?= $this->renderSection('scripts') ?>
</body>

</html>
