<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="page-title">Rewards</h1>
        <p class="text-muted-2 mb-0">Finish tasks, earn XP, unlock badges and beat weekly challenges.</p>
    </div>
    <a href="/tasks?status=pending" class="btn btn-brand"><i class="bi bi-play-fill me-1" aria-hidden="true"></i>Work on a task</a>
</div>

<!-- Level + quick stats -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <section class="surface level-card p-4 h-100" aria-labelledby="h-level">
            <div class="d-flex align-items-center gap-3">
                <div class="level-badge" aria-hidden="true"><span>LVL</span><b><?= $level['level'] ?></b></div>
                <div class="flex-grow-1">
                    <h2 class="h5 fw-bold mb-0" id="h-level">Level <?= $level['level'] ?> &middot; <?= esc($level['title']) ?></h2>
                    <div class="small" style="opacity:.9"><?= $level['xp'] ?> XP total</div>
                </div>
            </div>
            <div class="mt-4">
                <div class="d-flex justify-content-between small mb-1" style="opacity:.95">
                    <span><?= $level['into'] ?> / <?= $level['need'] ?> XP</span>
                    <span><?= $level['need'] - $level['into'] ?> XP to level <?= $level['level'] + 1 ?></span>
                </div>
                <div class="xp-track" role="progressbar" aria-valuenow="<?= $level['into'] ?>" aria-valuemin="0" aria-valuemax="<?= $level['need'] ?>" aria-label="XP towards next level">
                    <span style="width:<?= $level['percent'] ?>%"></span>
                </div>
            </div>
        </section>
    </div>
    <div class="col-lg-5">
        <div class="row g-3 h-100">
            <div class="col-4"><div class="surface kpi h-100 text-center"><div class="kpi-num"><?= $earnedCount ?><span class="fs-6 text-muted-2">/<?= count($badges) ?></span></div><div class="kpi-sub">Badges</div></div></div>
            <div class="col-4"><div class="surface kpi h-100 text-center"><div class="kpi-num"><?= $metrics['streak'] ?><span class="fs-6" aria-hidden="true"> 🔥</span></div><div class="kpi-sub">Day streak</div></div></div>
            <div class="col-4"><div class="surface kpi h-100 text-center"><div class="kpi-num"><?= $metrics['completed'] ?></div><div class="kpi-sub">Completed</div></div></div>
        </div>
    </div>
</div>

<!-- Weekly challenges -->
<section class="mb-4" aria-labelledby="h-weekly">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h5 fw-semibold mb-0" id="h-weekly"><i class="bi bi-bullseye text-brand me-1" aria-hidden="true"></i>Weekly challenges</h2>
        <span class="small text-muted-2">Resets Monday &middot; ends <?= esc($weekEnds) ?></span>
    </div>
    <div class="row g-3">
        <?php foreach ($weekly as $c): ?>
            <?php $done = (bool) $c['unlocked_at']; $pct = (int) round($c['value'] / $c['goal'] * 100); ?>
            <div class="col-md-4">
                <div class="surface challenge p-3 h-100<?= $done ? ' is-done' : '' ?>">
                    <div class="d-flex align-items-start gap-3">
                        <span class="ch-icon" aria-hidden="true"><i class="bi <?= $done ? 'bi-check-lg' : $c['icon'] ?>"></i></span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold"><?= esc($c['title']) ?></div>
                            <div class="small text-muted-2"><?= esc($c['desc']) ?></div>
                        </div>
                        <span class="xp-chip">+<?= $c['xp'] ?> XP</span>
                    </div>
                    <div class="d-flex justify-content-between small mt-3 mb-1">
                        <span class="text-muted-2"><?= $done ? 'Completed!' : 'Progress' ?></span>
                        <span class="fw-semibold"><?= $c['value'] ?> / <?= $c['goal'] ?></span>
                    </div>
                    <div class="track" role="progressbar" aria-valuenow="<?= $c['value'] ?>" aria-valuemin="0" aria-valuemax="<?= $c['goal'] ?>" aria-label="<?= esc($c['title'], 'attr') ?> progress">
                        <span style="width:<?= $pct ?>%<?= $done ? ';background:var(--s-done)' : '' ?>"></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Badges -->
<section aria-labelledby="h-badges">
    <h2 class="h5 fw-semibold mb-3" id="h-badges"><i class="bi bi-award text-brand me-1" aria-hidden="true"></i>Badges</h2>
    <div class="row g-3">
        <?php foreach ($badges as $b): ?>
            <?php $on = (bool) $b['unlocked_at']; $pct = (int) round($b['value'] / $b['goal'] * 100); ?>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="surface badge-card h-100<?= $on ? ' is-on' : '' ?>">
                    <div class="badge-medal" aria-hidden="true"><i class="bi <?= $on ? $b['icon'] : 'bi-lock-fill' ?>"></i></div>
                    <div class="fw-semibold mt-2"><?= esc($b['title']) ?></div>
                    <div class="small text-muted-2 mb-2"><?= esc($b['desc']) ?></div>
                    <?php if ($on): ?>
                        <div class="small fw-medium" style="color:var(--s-done)"><i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>Earned <?= date('M j, Y', strtotime($b['unlocked_at'])) ?></div>
                    <?php else: ?>
                        <div class="track mb-1" role="progressbar" aria-valuenow="<?= $b['value'] ?>" aria-valuemin="0" aria-valuemax="<?= $b['goal'] ?>" aria-label="<?= esc($b['title'], 'attr') ?> progress"><span style="width:<?= $pct ?>%"></span></div>
                        <div class="small text-muted-2"><?= $b['value'] ?> / <?= $b['goal'] ?></div>
                    <?php endif; ?>
                    <span class="xp-chip mt-2">+<?= $b['xp'] ?> XP</span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?= $this->endSection() ?>
