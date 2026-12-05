<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Builds a /tasks URL from the current filters with some values changed (null removes a key).
$filterUrl = static function (array $changes) use ($filters): string {
    $params = array_merge([
        'q'        => $filters['q'],
        'status'   => $filters['status'],
        'priority' => $filters['priority'],
        'sort'     => $filters['sort'] === 'newest' ? '' : $filters['sort'],
        'overdue'  => $filters['overdue'] ? '1' : '',
    ], $changes);
    $params = array_filter($params, static fn ($v) => $v !== null && $v !== '');
    return '/tasks' . ($params ? '?' . http_build_query($params) : '');
};
$statusLabels   = ['pending' => 'Pending', 'in-progress' => 'In progress', 'completed' => 'Completed'];
$priorityLabels = ['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'];
$noFilterCard   = $filters['status'] === '' && ! $filters['overdue'];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="page-title">My Tasks</h1>
        <p class="text-muted-2 mb-0">
            <?= $stats['total'] ?> task<?= $stats['total'] === 1 ? '' : 's' ?> in total
            <?php if ($stats['overdue'] > 0): ?>
                &middot; <span class="text-danger fw-semibold"><?= $stats['overdue'] ?> overdue</span>
            <?php endif; ?>
        </p>
    </div>
    <a href="/tasks/create" class="btn btn-brand"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New Task</a>
</div>

<!-- Stats (click to filter) -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Total', $stats['total'], 'bi-collection', 'var(--tone-gray-bg)', 'var(--tone-gray-fg)', $filterUrl(['status' => null, 'overdue' => null]), $noFilterCard],
        ['Pending', $stats['pending'], 'bi-circle', 'var(--tone-gray-bg)', 'var(--tone-gray-fg)', $filterUrl(['status' => 'pending', 'overdue' => null]), $filters['status'] === 'pending'],
        ['In progress', $stats['in-progress'], 'bi-arrow-repeat', 'var(--tone-amber-bg)', 'var(--tone-amber-fg)', $filterUrl(['status' => 'in-progress', 'overdue' => null]), $filters['status'] === 'in-progress'],
        ['Completed', $stats['completed'], 'bi-check2-circle', 'var(--tone-green-bg)', 'var(--tone-green-fg)', $filterUrl(['status' => 'completed', 'overdue' => null]), $filters['status'] === 'completed'],
        ['Overdue', $stats['overdue'], 'bi-exclamation-triangle', 'var(--tone-red-bg)', 'var(--tone-red-fg)', $filterUrl(['status' => null, 'overdue' => '1']), $filters['overdue']],
    ];
    ?>
    <?php foreach ($cards as [$label, $num, $icon, $bg, $fg, $url, $active]): ?>
        <div class="col-6 col-md-4 col-lg">
            <a href="<?= esc($url, 'attr') ?>" class="surface stat-card<?= $active ? ' active' : '' ?>"
                <?= $active ? 'aria-current="true"' : '' ?>>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon" style="background:<?= $bg ?>;color:<?= $fg ?>"><i class="bi <?= $icon ?>" aria-hidden="true"></i></span>
                </div>
                <div class="stat-num"><?= $num ?></div>
                <div class="stat-label"><?= $label ?></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Search / filter / sort -->
<form method="get" action="/tasks" class="surface p-3 mb-3" role="search">
    <?php if ($filters['overdue']): ?><input type="hidden" name="overdue" value="1"><?php endif; ?>
    <div class="row g-2 align-items-center">
        <div class="col-12 col-lg">
            <label for="q" class="visually-hidden">Search tasks</label>
            <div class="search-wrap">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" id="q" name="q" class="form-control" placeholder="Search title or description..."
                    value="<?= esc($filters['q'], 'attr') ?>">
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="f-status" class="visually-hidden">Status</label>
            <select id="f-status" name="status" class="form-select">
                <option value="">All statuses</option>
                <?php foreach ($statusLabels as $val => $lbl): ?>
                    <option value="<?= $val ?>" <?= $filters['status'] === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="f-priority" class="visually-hidden">Priority</label>
            <select id="f-priority" name="priority" class="form-select">
                <option value="">All priorities</option>
                <?php foreach ($priorityLabels as $val => $lbl): ?>
                    <option value="<?= $val ?>" <?= $filters['priority'] === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="f-sort" class="visually-hidden">Sort by</label>
            <select id="f-sort" name="sort" class="form-select">
                <?php foreach ($sorts as $val => $lbl): ?>
                    <option value="<?= $val ?>" <?= $filters['sort'] === $val ? 'selected' : '' ?>>Sort: <?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-auto d-flex gap-2">
            <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-search me-1" aria-hidden="true"></i>Search</button>
            <?php if ($filtering || $filters['sort'] !== 'newest'): ?>
                <a href="/tasks" class="btn btn-soft flex-fill" title="Clear all filters">Clear</a>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($filters['overdue']): ?>
        <div class="small mt-2 text-danger"><i class="bi bi-funnel me-1" aria-hidden="true"></i>Showing overdue tasks only.
            <a href="<?= esc($filterUrl(['overdue' => null]), 'attr') ?>">Remove</a></div>
    <?php endif; ?>
</form>

<!-- Task list -->
<div class="surface overflow-hidden">
    <?php if (! empty($tasks)): ?>
        <div class="table-responsive">
            <table class="table task-table">
                <thead>
                    <tr>
                        <th scope="col"><span class="visually-hidden">Done</span></th>
                        <th scope="col">#</th>
                        <th scope="col">Task</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Status</th>
                        <th scope="col">Due date</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $offset = ($pager->getCurrentPage() - 1) * $pager->getPerPage(); // display number only, not the DB id ?>
                    <?php foreach ($tasks as $i => $task): ?>
                        <?php
                        $done     = $task['status'] === 'completed';
                        $due      = $task['due_date'];
                        $overdue  = \App\Models\TaskModel::isOverdue($task);
                        $dueToday = $due && ! $done && ! $overdue && $due === $today;
                        $priority = $task['priority'] ?? 'medium';
                        ?>
                        <tr class="<?= $done ? 'is-done' : '' ?>">
                            <td>
                                <form action="/tasks/status/<?= $task['id'] ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="<?= $done ? 'pending' : 'completed' ?>">
                                    <button type="submit" class="check-btn<?= $done ? ' done' : '' ?>"
                                        aria-label="<?= $done ? 'Mark as not done' : 'Mark as completed' ?>: <?= esc($task['title'], 'attr') ?>"
                                        title="<?= $done ? 'Mark as not done' : 'Mark as completed' ?>">
                                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="row-num"><?= $offset + $i + 1 ?></td>
                            <td>
                                <a href="/tasks/show/<?= $task['id'] ?>" class="task-title"><?= esc($task['title']) ?></a>
                                <?php if (! empty($task['description'])): ?>
                                    <div class="task-desc"><?= esc($task['description']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="pill p-<?= esc($priority, 'attr') ?>"><span class="dot" aria-hidden="true"></span><?= $priorityLabels[$priority] ?? esc($priority) ?></span>
                            </td>
                            <td>
                                <form action="/tasks/status/<?= $task['id'] ?>" method="post" class="m-0 quick-status">
                                    <?= csrf_field() ?>
                                    <label for="st-<?= $task['id'] ?>" class="visually-hidden">Status of <?= esc($task['title']) ?></label>
                                    <select id="st-<?= $task['id'] ?>" name="status" class="form-select status-select s-<?= esc($task['status'], 'attr') ?>">
                                        <?php foreach ($statusLabels as $val => $lbl): ?>
                                            <option value="<?= $val ?>" <?= $task['status'] === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <noscript><button type="submit" class="btn btn-sm btn-soft mt-1">Save</button></noscript>
                                </form>
                            </td>
                            <td>
                                <?php if ($due): ?>
                                    <span class="due<?= $overdue ? ' overdue' : ($dueToday ? ' today' : '') ?>">
                                        <?php if ($overdue): ?><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i><?php endif; ?>
                                        <?= esc(\App\Models\TaskModel::dueLabel($task)) ?>
                                        <?php if ($overdue): ?><span class="visually-hidden">(overdue)</span><?php endif; ?>
                                        <?php if ($dueToday): ?> &middot; Today<?php endif; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted-2 small">No due date</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="/tasks/show/<?= $task['id'] ?>" class="icon-btn" title="View" aria-label="View <?= esc($task['title'], 'attr') ?>"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <a href="/tasks/edit/<?= $task['id'] ?>" class="icon-btn" title="Edit" aria-label="Edit <?= esc($task['title'], 'attr') ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form action="/tasks/delete/<?= $task['id'] ?>" method="post" class="d-inline"
                                    onsubmit="return confirm('Delete this task? This cannot be undone.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="icon-btn danger" title="Delete" aria-label="Delete <?= esc($task['title'], 'attr') ?>"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($filtering): ?>
        <div class="empty">
            <div class="empty-icon"><i class="bi bi-search" aria-hidden="true"></i></div>
            <h2 class="h5 fw-semibold">No matching tasks</h2>
            <p class="text-muted-2">Try a different search or remove some filters.</p>
            <a href="/tasks" class="btn btn-soft">Clear filters</a>
        </div>
    <?php else: ?>
        <div class="empty">
            <div class="empty-icon"><i class="bi bi-clipboard-check" aria-hidden="true"></i></div>
            <h2 class="h5 fw-semibold">No tasks yet</h2>
            <p class="text-muted-2">Create your first task and start getting things done.</p>
            <a href="/tasks/create" class="btn btn-brand"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Create a task</a>
        </div>
    <?php endif; ?>
</div>

<?php if ($pager->getPageCount() > 1): ?>
    <div class="d-flex justify-content-center mt-4"><?= $pager->links() ?></div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Filters: picking a status / priority / sort shows the result right away (no Search click needed)
    ['f-status', 'f-priority', 'f-sort'].forEach(function (id) {
        var sel = document.getElementById(id);
        if (sel) sel.addEventListener('change', function () { sel.form.submit(); });
    });

    // Quick status: save as soon as a new status is picked
    document.querySelectorAll('.quick-status select').forEach(function (sel) {
        sel.addEventListener('change', function () { sel.form.submit(); });
    });
</script>
<?= $this->endSection() ?>
