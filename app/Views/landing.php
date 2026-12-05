<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager | Organize your work</title>
    <?= view('partials/theme_head') ?>
    <!-- Local copies in public/assets so the page works offline -->
    <link href="/assets/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/theme.css" rel="stylesheet">
    <style>
        @font-face { font-family: 'Poppins'; font-weight: 400; font-display: swap; src: url('/assets/fonts/poppins-latin-400-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Poppins'; font-weight: 500; font-display: swap; src: url('/assets/fonts/poppins-latin-500-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Poppins'; font-weight: 600; font-display: swap; src: url('/assets/fonts/poppins-latin-600-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Poppins'; font-weight: 700; font-display: swap; src: url('/assets/fonts/poppins-latin-700-normal.woff2') format('woff2'); }

        :root {
            --brand: #f26b2a;
            --brand-dark: #d9561a;
            --peach: #fdf0ea;
            --ink: #1f2430;
            --muted: #6b7280;
            --surface: #ffffff;
            --surface-2: #fafafa;
            --hair: rgba(31, 36, 48, .08);
            --hair-bg: rgba(31, 36, 48, .04);
            --nav-glass: rgba(255, 255, 255, .86);
            --track: #f3e3db;
        }

        /* Dark theme (set by partials/theme_head + assets/js/theme.js) */
        [data-theme="dark"] {
            --brand: #f47a3d;
            --brand-dark: #ff9a66;
            --peach: #1f1a17;
            --ink: #e8eaef;
            --muted: #9aa3b2;
            --surface: #0f1115;
            --surface-2: #1c2029;
            --hair: rgba(255, 255, 255, .09);
            --hair-bg: rgba(255, 255, 255, .05);
            --nav-glass: rgba(15, 17, 21, .82);
            --track: #2a2f3a;
            color-scheme: dark;
        }
        [data-theme="dark"] .mockup, [data-theme="dark"] .feature-card, [data-theme="dark"] .progress-card,
        [data-theme="dark"] .audience-card, [data-theme="dark"] .floating-chip, [data-theme="dark"] .nav-pill .nav-link.active,
        [data-theme="dark"] .nav-user, [data-theme="dark"] .nav-toggle, [data-theme="dark"] .explore-link .circle { background: #171a21; }
        [data-theme="dark"] .mockup, [data-theme="dark"] .feature-card, [data-theme="dark"] .progress-card, [data-theme="dark"] .audience-card {
            border: 1px solid var(--hair); box-shadow: 0 16px 40px rgba(0, 0, 0, .35);
        }
        [data-theme="dark"] .code-card { background: #0b0d11; border: 1px solid var(--hair); }
        [data-theme="dark"] .site-nav .navbar-collapse { background: #171a21; }

        body {
            font-family: 'Poppins', system-ui, sans-serif;
            color: var(--ink);
            background: var(--surface);
            overflow-x: clip; /* clip (not hidden) so the sticky navbar keeps working */
        }

        @media (prefers-reduced-motion: no-preference) { html { scroll-behavior: smooth; } }
        section[id] { scroll-margin-top: 84px; } /* keep section titles clear of the sticky nav */

        /* Wider layout on big screens */
        @media (min-width: 1400px) { .container { max-width: 1440px; } }

        .text-brand { color: var(--brand); }
        .bg-peach { background: var(--peach); }
        .text-muted-2 { color: var(--muted); }

        .btn-brand {
            background: var(--brand);
            color: #fff;
            border: 2px solid var(--brand);
            border-radius: 10px;
            padding: .85rem 1.9rem;
            font-weight: 500;
            font-size: 1.05rem;
            box-shadow: 0 6px 16px rgba(242, 107, 42, .25);
        }
        .btn-brand:hover, .btn-brand:focus { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }

        .btn-outline-brand {
            color: var(--brand);
            border: 2px solid var(--brand);
            border-radius: 10px;
            padding: .85rem 1.9rem;
            font-weight: 500;
            font-size: 1.05rem;
            background: transparent;
        }
        .btn-outline-brand:hover, .btn-outline-brand:focus { background: var(--brand); color: #fff; }

        /* Navbar: transparent at the top, frosted + compact once scrolled */
        .site-nav {
            background: rgba(255, 255, 255, 0); padding: 1.1rem 0;
            transition: background .25s ease, box-shadow .25s ease, padding .25s ease;
        }
        .site-nav.scrolled {
            background: var(--nav-glass); backdrop-filter: saturate(180%) blur(12px);
            -webkit-backdrop-filter: saturate(180%) blur(12px);
            box-shadow: 0 1px 0 rgba(31, 36, 48, .06), 0 8px 24px rgba(31, 36, 48, .06); padding: .55rem 0;
        }
        .brand-logo { font-weight: 700; color: var(--ink); text-decoration: none; font-size: 1.15rem; }
        .brand-logo .mark {
            width: 36px; height: 36px; border-radius: 10px; display: inline-grid; place-items: center;
            background: var(--brand); color: #fff; font-size: 1.15rem; box-shadow: 0 6px 14px rgba(242, 107, 42, .3);
        }
        .brand-logo:hover { color: var(--ink); }

        .nav-pill {
            background: var(--hair-bg); border: 1px solid var(--hair);
            border-radius: 999px; padding: .3rem; gap: .15rem;
        }
        .nav-pill .nav-link {
            color: var(--muted); font-weight: 500; font-size: .95rem; border-radius: 999px;
            padding: .45rem 1rem !important; transition: color .15s ease, background .15s ease;
        }
        .nav-pill .nav-link:hover { color: var(--ink); }
        .nav-pill .nav-link.active { color: var(--brand); background: var(--surface); box-shadow: 0 2px 8px rgba(31, 36, 48, .08); }

        .nav-cta { padding: .55rem 1.25rem !important; font-size: .95rem !important; }
        .nav-login { color: var(--ink); font-weight: 500; text-decoration: none; padding: .55rem .9rem; border-radius: 10px; }
        .nav-login:hover { color: var(--brand); background: var(--peach); }

        .nav-user {
            display: flex; align-items: center; gap: .55rem; border: 1px solid var(--hair); background: var(--surface);
            border-radius: 999px; padding: .25rem .8rem .25rem .25rem; font-weight: 500; color: var(--ink);
        }
        .nav-user:hover, .nav-user:focus-visible { border-color: var(--brand); }
        .nav-user .avatar {
            width: 32px; height: 32px; border-radius: 50%; display: inline-grid; place-items: center;
            background: var(--brand); color: #fff; font-weight: 600; font-size: .85rem;
        }
        .site-nav .dropdown-menu { border: 1px solid var(--hair); border-radius: 14px; box-shadow: 0 16px 40px rgba(31, 36, 48, .12); padding: .4rem; min-width: 210px; }
        .site-nav .dropdown-item { border-radius: 9px; padding: .55rem .8rem; font-weight: 500; }
        .site-nav .dropdown-item:active { background: var(--brand); }

        .nav-toggle { border: 1px solid var(--hair); border-radius: 10px; width: 42px; height: 42px; background: var(--surface); color: var(--ink); font-size: 1.35rem; display: grid; place-items: center; }

        @media (max-width: 991.98px) {
            .site-nav .navbar-collapse {
                background: var(--surface); border: 1px solid var(--hair); border-radius: 16px;
                box-shadow: 0 16px 40px rgba(31, 36, 48, .1); padding: .75rem; margin-top: .75rem;
            }
            .nav-pill { background: transparent; border: 0; padding: 0; }
            .nav-pill .nav-link { border-radius: 10px; padding: .7rem .9rem !important; }
            .nav-pill .nav-link.active { box-shadow: none; background: var(--peach); }
            .nav-actions { border-top: 1px solid var(--hair); padding-top: .75rem; margin-top: .5rem; }
            .nav-actions .btn, .nav-actions .nav-login { flex: 1; text-align: center; }
        }

        @media (prefers-reduced-motion: reduce) {
            .site-nav, .nav-pill .nav-link { transition: none; }
        }

        /* Decorative dots */
        .dots { position: absolute; pointer-events: none; }
        .dots span { position: absolute; border-radius: 50%; background: var(--brand); opacity: .35; }

        /* Hero */
        .hero {
            position: relative; overflow: hidden; padding: 6rem 0;
            min-height: calc(100vh - 80px); display: flex; align-items: center;
        }
        .hero > .container { width: 100%; }
        .hero h1 { font-weight: 700; font-size: clamp(2.6rem, 6vw, 4.6rem); line-height: 1.1; }
        .hero .lead-text { font-size: 1.2rem; max-width: 560px; }
        .explore-link { color: var(--ink); text-decoration: none; font-size: .9rem; font-weight: 500; }
        .explore-link .circle {
            width: 40px; height: 40px; border-radius: 50%; display: inline-grid; place-items: center;
            background: var(--surface); box-shadow: 0 4px 14px rgba(0, 0, 0, .08); color: var(--brand); margin-right: .5rem;
        }

        /* App mockup in hero */
        .mockup {
            background: var(--surface); border-radius: 22px; padding: 1.9rem;
            box-shadow: 0 24px 60px rgba(31, 36, 48, .12); max-width: 560px; margin-left: auto; position: relative;
        }
        .mockup-bar span { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 4px; }
        .mock-task {
            display: flex; align-items: center; justify-content: space-between; gap: .75rem;
            padding: 1rem 1.2rem; border-radius: 14px; background: var(--surface-2); margin-top: .8rem; font-size: 1rem;
        }
        .mock-task i.bi-check-circle-fill { color: #22a06b; }
        .floating-chip {
            position: absolute; background: var(--surface); border-radius: 12px; padding: .55rem .85rem; font-size: .8rem; font-weight: 500;
            box-shadow: 0 10px 30px rgba(31, 36, 48, .12);
        }
        .floating-chip.one { left: -28px; bottom: 40px; }
        .floating-chip.two { right: -18px; top: -18px; }

        /* Feature cards */
        .section { padding: 7rem 0; position: relative; overflow: hidden; }
        .section-title { font-weight: 700; font-size: clamp(1.9rem, 3.6vw, 2.8rem); }
        .section-sub { font-size: 1.1rem; }
        .feature-card {
            background: var(--surface); border-radius: 18px; padding: 2.4rem 2rem; height: 100%;
            box-shadow: 0 10px 30px rgba(31, 36, 48, .07); transition: transform .2s ease, box-shadow .2s ease;
        }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(31, 36, 48, .12); }
        .icon-tile {
            width: 64px; height: 64px; border-radius: 16px; display: grid; place-items: center;
            color: #fff; font-size: 1.7rem; margin-bottom: 1.25rem;
        }
        .feature-card h3, .audience-card h3 { font-size: 1.15rem; }
        .feature-card p, .audience-card p { font-size: .98rem; }

        /* Steps */
        .step-num {
            width: 48px; height: 48px; border-radius: 50%; background: var(--brand); color: #fff; font-size: 1.1rem;
            display: grid; place-items: center; font-weight: 600; flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(242, 107, 42, .3);
        }
        .progress-card { background: var(--surface); border-radius: 22px; padding: 2.25rem; box-shadow: 0 20px 50px rgba(31, 36, 48, .1); }
        .progress { height: 10px; border-radius: 10px; background: var(--track); }
        .progress-bar { background: var(--brand); border-radius: 10px; }

        /* Code card */
        .code-card {
            background: #1f2430; color: #e5e7eb; border-radius: 20px; padding: 2.25rem;
            font-family: ui-monospace, SFMono-Regular, Consolas, monospace; font-size: .95rem;
            box-shadow: 0 20px 50px rgba(31, 36, 48, .2); overflow-x: auto;
        }
        .code-card .k { color: #f9a26c; }
        .code-card .s { color: #a7f3d0; }
        .code-card .c { color: #9ca3af; }

        /* Audience cards */
        .audience-card { background: var(--surface); border-radius: 18px; padding: 2.25rem; height: 100%; box-shadow: 0 10px 30px rgba(31, 36, 48, .07); }
        .audience-avatar {
            width: 56px; height: 56px; border-radius: 50%; display: grid; place-items: center;
            background: var(--peach); color: var(--brand); font-size: 1.5rem; flex-shrink: 0;
        }

        /* CTA */
        .cta-band {
            background: var(--brand); color: #fff; border-radius: 20px; padding: 3rem 3.5rem;
            box-shadow: 0 18px 40px rgba(242, 107, 42, .3); position: relative; z-index: 2;
        }
        .cta-band .btn { border: 2px solid #fff; color: #fff; border-radius: 8px; font-weight: 500; }
        .cta-band .btn:hover, .cta-band .btn:focus { background: #fff; color: var(--brand); }

        /* Footer */
        footer { background: var(--peach); margin-top: -3rem; padding-top: 6rem; position: relative; }
        footer h6 { font-weight: 600; }
        footer a { color: var(--muted); text-decoration: none; font-size: .9rem; }
        footer a:hover { color: var(--brand); }
        .footer-curve { background: var(--brand); color: #fff; text-align: center; font-size: .8rem; padding: 1.6rem 0 1rem; border-radius: 50% 50% 0 0 / 40px 40px 0 0; }

        @media (max-width: 991.98px) {
            .hero { min-height: auto; padding: 4rem 0; }
            .section { padding: 5rem 0; }
            .cta-band { padding: 2rem 1.5rem; text-align: center; }
            .mockup { margin: 2.5rem auto 0; }
            .floating-chip.one { left: 8px; bottom: -18px; }
            .floating-chip.two { right: 8px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .feature-card { transition: none; }
            .feature-card:hover { transform: none; }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg site-nav sticky-top" id="siteNav" aria-label="Main">
        <div class="container">
            <a class="brand-logo d-flex align-items-center gap-2" href="#home">
                <span class="mark" aria-hidden="true"><i class="bi bi-check2-square"></i></span> Task Manager
            </a>
            <button class="nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
                aria-controls="nav" aria-expanded="false" aria-label="Open menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav nav-pill mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home" aria-current="true">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how">How it works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#api">API</a></li>
                    <li class="nav-item"><a class="nav-link" href="#audience">Who it's for</a></li>
                </ul>
                <div class="nav-actions d-flex align-items-center gap-2">
                    <?= view('partials/theme_toggle') ?>
                    <?php if (session()->get('logged_in')): ?>
                        <?php $userName = (string) session()->get('user_name'); ?>
                        <div class="dropdown">
                            <button class="nav-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar" aria-hidden="true">
                                    <?php if ($avatar = \App\Models\UserModel::avatarUrl(session()->get('user_avatar'))): ?>
                                        <img src="<?= esc($avatar, 'attr') ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                                    <?php else: ?>
                                        <?= esc(mb_strtoupper(mb_substr($userName, 0, 1))) ?>
                                    <?php endif; ?>
                                </span>
                                <span><?= esc($userName) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/dashboard"><i class="bi bi-grid-1x2 me-2 text-brand" aria-hidden="true"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="/tasks"><i class="bi bi-list-check me-2 text-brand" aria-hidden="true"></i>My Tasks</a></li>
                                <li><a class="dropdown-item" href="/tasks/create"><i class="bi bi-plus-lg me-2 text-brand" aria-hidden="true"></i>New Task</a></li>
                                <li><a class="dropdown-item" href="/profile"><i class="bi bi-person me-2 text-brand" aria-hidden="true"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/logout"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Log out</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="/login" class="nav-login">Log in</a>
                        <a href="/register" class="btn btn-brand nav-cta">Get started <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="dots" style="left:2%;top:40px;width:80px;height:80px" aria-hidden="true">
            <span style="width:12px;height:12px;left:20px;top:0"></span>
            <span style="width:16px;height:16px;left:0;top:30px"></span>
            <span style="width:8px;height:8px;left:50px;top:45px"></span>
        </div>
        <div class="dots" style="right:3%;bottom:30px;width:90px;height:90px" aria-hidden="true">
            <span style="width:10px;height:10px;left:10px;top:10px"></span>
            <span style="width:18px;height:18px;left:55px;top:25px"></span>
            <span style="width:12px;height:12px;left:45px;top:65px"></span>
        </div>

        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Organize your <span class="text-brand">tasks</span>,<br>finish what matters</h1>
                    <p class="text-muted-2 mt-4 mb-5 lead-text">
                        Create tasks, set due dates, and track progress from pending to completed.
                        Everything in one simple place, plus a REST API and email summaries.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <a href="/register" class="btn btn-brand">Get Started</a>
                        <a href="#features" class="explore-link">
                            <span class="circle"><i class="bi bi-chevron-down" aria-hidden="true"></i></span>Explore more
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mockup" aria-hidden="true">
                        <div class="mockup-bar mb-2">
                            <span style="background:#ff5f57"></span><span style="background:#febc2e"></span><span style="background:#28c840"></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>My Tasks</strong>
                            <span class="badge rounded-pill" style="background:var(--peach);color:var(--brand)">3 today</span>
                        </div>
                        <div class="mock-task">
                            <span><i class="bi bi-check-circle-fill me-2"></i>Set up dev environment</span>
                            <span class="badge bg-success">completed</span>
                        </div>
                        <div class="mock-task">
                            <span><i class="bi bi-arrow-repeat me-2 text-warning"></i>Learn CI4 routing</span>
                            <span class="badge bg-warning text-dark">in-progress</span>
                        </div>
                        <div class="mock-task">
                            <span><i class="bi bi-circle me-2 text-secondary"></i>Build CRUD operations</span>
                            <span class="badge bg-secondary">pending</span>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between small text-muted-2 mb-1"><span>Progress</span><span>33%</span></div>
                            <div class="progress"><div class="progress-bar" style="width:33%"></div></div>
                        </div>
                        <div class="floating-chip one"><i class="bi bi-envelope-check text-brand me-1"></i> Summary sent</div>
                        <div class="floating-chip two"><i class="bi bi-calendar-event text-brand me-1"></i> Due Dec 10</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="section pt-4" id="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Everything You Need to <span class="text-brand">Stay on Track</span></h2>
                <p class="text-muted-2 section-sub">Simple tools that keep your work moving forward.</p>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card">
                        <div class="icon-tile" style="background:#f5b301"><i class="bi bi-plus-square" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-semibold">Create &amp; Organize</h3>
                        <p class="small text-muted-2 mb-0">Add tasks with a title, description and due date in seconds. Edit or delete anytime.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card">
                        <div class="icon-tile" style="background:#22a06b"><i class="bi bi-bar-chart-steps" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-semibold">Track Status</h3>
                        <p class="small text-muted-2 mb-0">Move tasks from pending to in-progress to completed and see where things stand.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card">
                        <div class="icon-tile" style="background:#7c5cff"><i class="bi bi-envelope-paper" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-semibold">Email Summaries</h3>
                        <p class="small text-muted-2 mb-0">Send your task list straight to any inbox, neatly formatted, with one request.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card">
                        <div class="icon-tile" style="background:var(--brand)"><i class="bi bi-shield-lock" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-semibold">Private &amp; Secure</h3>
                        <p class="small text-muted-2 mb-0">Your tasks are yours. Accounts and API tokens keep everyone's work separate.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="section bg-peach" id="how">
        <div class="dots" style="right:4%;top:60%;width:80px;height:80px" aria-hidden="true">
            <span style="width:10px;height:10px;left:0;top:0"></span>
            <span style="width:14px;height:14px;left:40px;top:20px"></span>
            <span style="width:9px;height:9px;left:20px;top:55px"></span>
        </div>
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="progress-card mx-auto" style="max-width:420px" aria-hidden="true">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="audience-avatar"><i class="bi bi-trophy"></i></div>
                            <div>
                                <div class="fw-semibold">Weekly progress</div>
                                <div class="small text-muted-2">Keep the streak going</div>
                            </div>
                        </div>
                        <div class="small d-flex justify-content-between mb-1"><span>Completed</span><span>8 / 10</span></div>
                        <div class="progress mb-3"><div class="progress-bar" style="width:80%"></div></div>
                        <div class="small d-flex justify-content-between mb-1"><span>In progress</span><span>2</span></div>
                        <div class="progress mb-3"><div class="progress-bar" style="width:20%;background:#f5b301"></div></div>
                        <div class="small d-flex justify-content-between mb-1"><span>Overdue</span><span>0</span></div>
                        <div class="progress"><div class="progress-bar" style="width:0%"></div></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">Simple <span class="text-brand">Workflow!</span></h2>
                    <p class="text-muted-2 mb-4">No setup headaches. Go from sign up to your first finished task in minutes.</p>
                    <div class="d-flex gap-3 mb-3">
                        <div class="step-num">1</div>
                        <div><div class="fw-semibold">Create an account</div><div class="small text-muted-2">Sign up with your name, email and password.</div></div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div class="step-num">2</div>
                        <div><div class="fw-semibold">Add your tasks</div><div class="small text-muted-2">Give each one a title, status and due date.</div></div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div class="step-num">3</div>
                        <div><div class="fw-semibold">Track progress</div><div class="small text-muted-2">Update status as you work and see what's left.</div></div>
                    </div>
                    <div class="d-flex gap-3 mb-4">
                        <div class="step-num">4</div>
                        <div><div class="fw-semibold">Get it done</div><div class="small text-muted-2">Mark tasks completed and email yourself a summary.</div></div>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/register" class="btn btn-brand">Get Started</a>
                        <a href="#api" class="btn btn-outline-brand">Read more</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- API -->
    <section class="section" id="api">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="section-title">Built-in <span class="text-brand">REST API</span></h2>
                    <p class="text-muted-2">
                        Connect your own tools. Log in once to get a token, then create, read, update and delete
                        tasks over HTTP. Works great with Postman.
                    </p>
                    <ul class="list-unstyled text-muted-2 small mb-4">
                        <li class="mb-2"><i class="bi bi-check2 text-brand me-2"></i>Bearer token authentication</li>
                        <li class="mb-2"><i class="bi bi-check2 text-brand me-2"></i>JSON in, JSON out</li>
                        <li><i class="bi bi-check2 text-brand me-2"></i>Email your task list with one endpoint</li>
                    </ul>
                    <a href="/register" class="btn btn-brand">Get your token</a>
                </div>
                <div class="col-lg-6">
                    <pre class="code-card mb-0"><span class="c"># 1. Log in to get a token</span>
<span class="k">POST</span> /api/login
{ <span class="s">"email"</span>: <span class="s">"you@mail.com"</span>, <span class="s">"password"</span>: <span class="s">"..."</span> }

<span class="c"># 2. Use it on every request</span>
<span class="k">GET</span> /api/tasks
Authorization: Bearer &lt;token&gt;

<span class="c"># 3. Email your tasks</span>
<span class="k">POST</span> /api/tasks/email
{ <span class="s">"to"</span>: <span class="s">"you@mail.com"</span> }</pre>
                </div>
            </div>
        </div>
    </section>

    <!-- Audience -->
    <section class="section pt-0" id="audience">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Made for <span class="text-brand">Everyone</span></h2>
                <p class="text-muted-2 section-sub">Whatever you're working on, keep it in one list.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="audience-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="audience-avatar"><i class="bi bi-mortarboard" aria-hidden="true"></i></div>
                            <h3 class="h6 fw-semibold mb-0">Students</h3>
                        </div>
                        <p class="small text-muted-2 mb-0">Keep track of assignments, projects and exam reviews with clear due dates.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="audience-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="audience-avatar"><i class="bi bi-laptop" aria-hidden="true"></i></div>
                            <h3 class="h6 fw-semibold mb-0">Freelancers</h3>
                        </div>
                        <p class="small text-muted-2 mb-0">Juggle client work without missing deadlines. Send yourself a daily summary.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="audience-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="audience-avatar"><i class="bi bi-code-slash" aria-hidden="true"></i></div>
                            <h3 class="h6 fw-semibold mb-0">Developers</h3>
                        </div>
                        <p class="small text-muted-2 mb-0">Automate your workflow with the REST API and plug tasks into your own tools.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <div class="container">
        <div class="cta-band d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
            <h2 class="h2 fw-semibold mb-0">Ready to get organized?</h2>
            <a href="/register" class="btn px-4">Sign Up Free</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container pb-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a class="brand-logo d-flex align-items-center gap-2 mb-2" href="/">
                        <i class="bi bi-check2-square" aria-hidden="true"></i> Task Manager
                    </a>
                    <p class="small text-muted-2 mb-0">A simple way to plan, track and finish your work.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Product</h6>
                    <ul class="list-unstyled">
                        <li><a href="#features">Features</a></li>
                        <li><a href="#how">How it works</a></li>
                        <li><a href="#api">API</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Account</h6>
                    <ul class="list-unstyled">
                        <li><a href="/login">Login</a></li>
                        <li><a href="/register">Sign Up</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6>Built with</h6>
                    <p class="small text-muted-2 mb-0">CodeIgniter 4, MySQL and Bootstrap 5.</p>
                </div>
            </div>
        </div>
        <div class="footer-curve">&copy; <?= date('Y') ?> Task Manager. All rights reserved.</div>
    </footer>

    <script src="/assets/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/theme.js"></script>
    <script>
        (function () {
            var nav = document.getElementById('siteNav');
            var links = Array.prototype.slice.call(nav.querySelectorAll('.nav-pill .nav-link'));
            var menu = document.getElementById('nav');

            // Frosted / compact nav once the page is scrolled
            function onScroll() { nav.classList.toggle('scrolled', window.scrollY > 8); }
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });

            // Scroll-spy: highlight the link of the section currently in view
            function setActive(id) {
                links.forEach(function (a) {
                    var on = a.getAttribute('href') === '#' + id;
                    a.classList.toggle('active', on);
                    if (on) { a.setAttribute('aria-current', 'true'); } else { a.removeAttribute('aria-current'); }
                });
            }
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) { if (e.isIntersecting) { setActive(e.target.id); } });
                }, { rootMargin: '-45% 0px -50% 0px' });
                links.forEach(function (a) {
                    var section = document.querySelector(a.getAttribute('href'));
                    if (section) { observer.observe(section); }
                });
            }

            // Close the mobile menu after picking a link
            links.forEach(function (a) {
                a.addEventListener('click', function () {
                    if (menu.classList.contains('show')) { bootstrap.Collapse.getOrCreateInstance(menu).hide(); }
                });
            });
        })();
    </script>
</body>

</html>
