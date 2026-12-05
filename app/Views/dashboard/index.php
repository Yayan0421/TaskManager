<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$name       = (string) session()->get('user_name');
$hour       = (int) date('G');
$greeting   = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$open       = $status['pending'] + $status['in-progress'];
$statusMeta = [
    'pending'     => ['Pending', 'var(--s-pending)', 'bi-circle'],
    'in-progress' => ['In progress', 'var(--s-progress)', 'bi-arrow-repeat'],
    'completed'   => ['Completed', 'var(--s-done)', 'bi-check2-circle'],
];
$priorityLabels = ['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'];
$maxPriority    = max(1, max($priority));
$maxCreated     = max(1, max($created));
$createdTotal   = array_sum($created);

// Small date badge used in the lists: "05 / DEC", red when overdue, orange when due today
$dateChip = static function (array $t) use ($today): string {
    $date = $t['due_date'] ?? null;
    if (! $date) {
        return '<div class="date-chip" aria-hidden="true"><b>&ndash;</b><span>none</span></div>';
    }
    $cls = \App\Models\TaskModel::isOverdue($t) ? ' late' : ($date === $today ? ' now' : '');
    return '<div class="date-chip' . $cls . '" aria-hidden="true"><b>' . date('d', strtotime($date)) . '</b><span>' . date('M', strtotime($date)) . '</span></div>';
};
// "Due today at 3:00 PM", "Overdue by 2 days", "Due in 4 days"...
$relDue = static function (array $t) use ($today): string {
    $date = $t['due_date'] ?? null;
    if (! $date) {
        return 'No due date';
    }
    $at   = empty($t['due_time']) ? '' : ' at ' . date('g:i A', strtotime($t['due_time']));
    $days = (int) round((strtotime($date) - strtotime($today)) / 86400);
    if (\App\Models\TaskModel::isOverdue($t)) {
        return $days >= 0
            ? 'Overdue since ' . date('g:i A', strtotime($t['due_time'])) . ' today'
            : 'Overdue by ' . abs($days) . ' day' . ($days === -1 ? '' : 's');
    }
    return match (true) {
        $days === 0 => 'Due today' . $at,
        $days === 1 => 'Due tomorrow' . $at,
        default     => 'Due in ' . $days . ' days',
    };
};
?>

<!-- Header -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="text-muted-2 mb-1"><?= date('l, F j, Y') ?></p>
        <h1 class="hello"><?= $greeting ?>, <?= esc(explode(' ', trim($name))[0] ?: $name) ?> <span aria-hidden="true">👋</span></h1>
        <p class="text-muted-2 mb-0 mt-1">
            <?php if ($total === 0): ?>
                Let's add your first task.
            <?php elseif ($open === 0): ?>
                All caught up. Nothing left to do!
            <?php else: ?>
                You have <strong class="text-body"><?= $open ?> open task<?= $open === 1 ? '' : 's' ?></strong><?php if ($dueToday): ?>, <strong class="text-brand"><?= $dueToday ?> due today</strong><?php endif; ?><?php if ($overdueN): ?> and <strong class="text-danger"><?= $overdueN ?> overdue</strong><?php endif; ?>.
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="/tasks" class="btn btn-soft"><i class="bi bi-list-check me-1" aria-hidden="true"></i>All tasks</a>
        <a href="/tasks/create" class="btn btn-brand"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New Task</a>
    </div>
</div>

<!-- KPI row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="/tasks" class="surface kpi d-block text-decoration-none text-body stat-card">
            <p class="card-title-sm mb-2">Total tasks</p>
            <div class="kpi-num"><?= $total ?></div>
            <div class="kpi-sub"><?= $open ?> still open</div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="/tasks?status=in-progress" class="surface kpi d-block text-decoration-none text-body stat-card">
            <p class="card-title-sm mb-2">In progress</p>
            <div class="kpi-num"><?= $status['in-progress'] ?></div>
            <div class="kpi-sub"><?= $status['pending'] ?> not started yet</div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="/tasks?status=completed" class="surface kpi d-block text-decoration-none text-body stat-card">
            <p class="card-title-sm mb-2">Completed</p>
            <div class="kpi-num"><?= $status['completed'] ?></div>
            <div class="kpi-sub"><?= $rate ?>% of all tasks</div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="/tasks?overdue=1" class="surface kpi d-block text-decoration-none text-body stat-card">
            <p class="card-title-sm mb-2">Overdue</p>
            <div class="kpi-num<?= $overdueN ? ' text-danger' : '' ?>"><?= $overdueN ?></div>
            <div class="kpi-sub">
                <?php if ($overdueN): ?><i class="bi bi-exclamation-triangle text-danger me-1" aria-hidden="true"></i>Needs attention<?php else: ?><i class="bi bi-check2 me-1" aria-hidden="true"></i>You're on track<?php endif; ?>
            </div>
        </a>
    </div>
</div>

<!-- Rewards strip -->
<?php $lv = $rewards['level']; $nx = $rewards['next']; ?>
<a href="/rewards" class="surface d-block text-decoration-none text-body p-3 p-md-4 mb-4 stat-card" aria-label="Rewards: level <?= $lv['level'] ?>, <?= $lv['xp'] ?> XP">
    <div class="row g-3 align-items-center">
        <div class="col-md-4 d-flex align-items-center gap-3">
            <div class="level-badge" style="background:var(--brand);color:#fff;border:0;width:56px;height:56px;border-radius:16px" aria-hidden="true"><span>LVL</span><b style="font-size:1.4rem"><?= $lv['level'] ?></b></div>
            <div class="flex-grow-1">
                <div class="fw-semibold"><?= esc($lv['title']) ?> &middot; <?= $lv['xp'] ?> XP</div>
                <div class="track mt-2" aria-hidden="true"><span style="width:<?= $lv['percent'] ?>%"></span></div>
                <div class="small text-muted-2 mt-1"><?= $lv['need'] - $lv['into'] ?> XP to level <?= $lv['level'] + 1 ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3 text-md-center">
            <div class="small text-muted-2">Streak</div>
            <div class="fw-bold fs-5"><?= $rewards['metrics']['streak'] ?> day<?= $rewards['metrics']['streak'] === 1 ? '' : 's' ?> <span aria-hidden="true">🔥</span></div>
        </div>
        <div class="col-6 col-md-5">
            <?php if ($nx): ?>
                <div class="small text-muted-2">Next badge</div>
                <div class="fw-semibold"><i class="bi <?= esc($nx['icon'], 'attr') ?> text-brand me-1" aria-hidden="true"></i><?= esc($nx['title']) ?> <span class="small text-muted-2 fw-normal">(<?= $nx['value'] ?>/<?= $nx['goal'] ?>)</span></div>
                <div class="small text-muted-2"><?= esc($nx['desc']) ?></div>
            <?php else: ?>
                <div class="fw-semibold"><i class="bi bi-stars text-brand me-1" aria-hidden="true"></i>All badges earned!</div>
            <?php endif; ?>
        </div>
    </div>
</a>

<div class="row g-4 mb-4">
    <!-- Completion + status breakdown -->
    <div class="col-lg-5">
        <section class="surface p-4 h-100" aria-labelledby="h-progress">
            <h2 class="card-title-sm mb-3" id="h-progress">Overall progress</h2>
            <div class="d-flex align-items-end gap-2 mb-2">
                <span class="hero-rate"><?= $rate ?>%</span>
                <span class="text-muted-2 mb-1">completed</span>
            </div>
            <div class="track mb-4" role="progressbar" aria-valuenow="<?= $rate ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Completion rate">
                <span style="width:<?= $rate ?>%"></span>
            </div>

            <h3 class="card-title-sm mb-2">By status</h3>
            <?php if ($total): ?>
                <div class="seg-bar mb-3" role="img"
                    aria-label="<?= esc(implode(', ', array_map(fn ($k) => $statusMeta[$k][0] . ' ' . $status[$k], array_keys($statusMeta))), 'attr') ?>">
                    <?php foreach ($statusMeta as $key => [$label, $color]): ?>
                        <?php if ($status[$key]): ?>
                            <span style="flex:<?= $status[$key] ?>;background:<?= $color ?>" title="<?= $label ?>: <?= $status[$key] ?>"></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <ul class="legend">
                    <?php foreach ($statusMeta as $key => [$label, $color, $icon]): ?>
                        <li>
                            <span class="sw" style="background:<?= $color ?>" aria-hidden="true"></span>
                            <a href="/tasks?status=<?= $key ?>" class="text-body text-decoration-none"><?= $label ?></a>
                            <span class="val"><?= $status[$key] ?></span>
                            <span class="pct"><?= (int) round($status[$key] / $total * 100) ?>%</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="mini-empty mb-0"><i class="bi bi-inbox" aria-hidden="true"></i>No tasks yet.</p>
            <?php endif; ?>
        </section>
    </div>

    <!-- Activity: created last 7 days -->
    <div class="col-lg-7">
        <section class="surface p-4 h-100" aria-labelledby="h-activity">
            <div class="d-flex justify-content-between align-items-start mb-1">
                <h2 class="card-title-sm" id="h-activity">Tasks added, last 7 days</h2>
                <span class="small text-muted-2"><?= $createdTotal ?> total</span>
            </div>
            <div class="cols" aria-hidden="true">
                <?php foreach ($created as $day => $n): ?>
                    <?php $h = $n ? max(4, (int) round($n / $maxCreated * 100)) : 0; ?>
                    <div class="cday<?= $day === $today ? ' is-today' : '' ?>" style="--h:<?= $h ?>%">
                        <span class="tip"><?= date('D, M j', strtotime($day)) ?>: <?= $n ?> task<?= $n === 1 ? '' : 's' ?></span>
                        <span class="bar" style="height:<?= $h ?>%"></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="col-labels" aria-hidden="true">
                <?php foreach (array_keys($created) as $day): ?>
                    <span class="<?= $day === $today ? 'today' : '' ?>"><?= $day === $today ? 'Today' : date('D', strtotime($day)) ?></span>
                <?php endforeach; ?>
            </div>
            <details class="table-view mt-3">
                <summary>View as table</summary>
                <table class="table table-sm mt-2 mb-0">
                    <thead><tr><th scope="col">Day</th><th scope="col" class="text-end">Tasks added</th></tr></thead>
                    <tbody>
                        <?php foreach ($created as $day => $n): ?>
                            <tr><td><?= date('D, M j', strtotime($day)) ?></td><td class="text-end"><?= $n ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </details>
        </section>
    </div>
</div>

<div class="row g-4">
    <!-- Upcoming -->
    <div class="col-lg-6 col-xl-4">
        <section class="surface p-4 h-100" aria-labelledby="h-upcoming">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="card-title-sm" id="h-upcoming">Due this week</h2>
                <a href="/tasks?sort=due" class="small">See all</a>
            </div>
            <?php if ($upcoming): ?>
                <ul class="mini-list">
                    <?php foreach ($upcoming as $t): ?>
                        <li>
                            <?= $dateChip($t) ?>
                            <div class="t">
                                <a href="/tasks/show/<?= $t['id'] ?>"><?= esc($t['title']) ?></a>
                                <small><?= $relDue($t) ?> &middot; <?= $priorityLabels[$t['priority']] ?? '' ?> priority</small>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="mini-empty mb-0"><i class="bi bi-calendar-check" aria-hidden="true"></i>Nothing due in the next 7 days.</p>
            <?php endif; ?>
        </section>
    </div>

    <!-- Overdue + priority -->
    <div class="col-lg-6 col-xl-4">
        <section class="surface p-4 mb-4" aria-labelledby="h-overdue">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="card-title-sm" id="h-overdue">Overdue</h2>
                <?php if ($overdueN): ?><a href="/tasks?overdue=1" class="small">See all (<?= $overdueN ?>)</a><?php endif; ?>
            </div>
            <?php if ($overdue): ?>
                <ul class="mini-list">
                    <?php foreach ($overdue as $t): ?>
                        <li>
                            <?= $dateChip($t) ?>
                            <div class="t">
                                <a href="/tasks/show/<?= $t['id'] ?>"><?= esc($t['title']) ?></a>
                                <small class="text-danger"><?= $relDue($t) ?></small>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="mini-empty mb-0"><i class="bi bi-emoji-smile" aria-hidden="true"></i>No overdue tasks. Nice work!</p>
            <?php endif; ?>
        </section>

        <section class="surface p-4" aria-labelledby="h-priority">
            <h2 class="card-title-sm mb-3" id="h-priority">Open tasks by priority</h2>
            <?php foreach ($priorityLabels as $key => $label): ?>
                <a href="/tasks?priority=<?= $key ?>" class="hbar text-body text-decoration-none" title="<?= $label ?>: <?= $priority[$key] ?> open">
                    <span><?= $label ?></span>
                    <span class="bar-track" aria-hidden="true"><span class="bar-fill d-block" style="width:<?= $priority[$key] ? max(2, (int) round($priority[$key] / $maxPriority * 100)) : 0 ?>%"></span></span>
                    <span class="num"><?= $priority[$key] ?></span>
                </a>
            <?php endforeach; ?>
        </section>
    </div>

    <!-- High priority + recent -->
    <div class="col-lg-12 col-xl-4">
        <div class="row g-4">
            <div class="col-lg-6 col-xl-12">
                <section class="surface p-4 h-100" aria-labelledby="h-urgent">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="card-title-sm" id="h-urgent"><i class="bi bi-flag-fill me-1" style="color:var(--tone-red-fg)" aria-hidden="true"></i>High priority</h2>
                        <a href="/tasks?priority=high&amp;sort=due" class="small">See all</a>
                    </div>
                    <?php if ($urgent): ?>
                        <ul class="mini-list">
                            <?php foreach ($urgent as $t): ?>
                                <li>
                                    <span class="dot-status" style="background:<?= $statusMeta[$t['status']][1] ?>" aria-hidden="true"></span>
                                    <div class="t">
                                        <a href="/tasks/show/<?= $t['id'] ?>"><?= esc($t['title']) ?></a>
                                        <small><?= $statusMeta[$t['status']][0] ?> &middot; <?= $relDue($t) ?></small>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="mini-empty mb-0"><i class="bi bi-check2-all" aria-hidden="true"></i>No open high-priority tasks.</p>
                    <?php endif; ?>
                </section>
            </div>
            <div class="col-lg-6 col-xl-12">
                <section class="surface p-4 h-100" aria-labelledby="h-recent">
                    <h2 class="card-title-sm mb-2" id="h-recent">Recently updated</h2>
                    <?php if ($recent): ?>
                        <ul class="mini-list">
                            <?php foreach ($recent as $t): ?>
                                <li>
                                    <span class="dot-status" style="background:<?= $statusMeta[$t['status']][1] ?>" aria-hidden="true"></span>
                                    <div class="t">
                                        <a href="/tasks/show/<?= $t['id'] ?>"><?= esc($t['title']) ?></a>
                                        <small><?= $statusMeta[$t['status']][0] ?> &middot; <?= $t['updated_at'] ? date('M j, g:i A', strtotime($t['updated_at'])) : '' ?></small>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="mini-empty mb-0"><i class="bi bi-clock-history" aria-hidden="true"></i>No activity yet.</p>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
