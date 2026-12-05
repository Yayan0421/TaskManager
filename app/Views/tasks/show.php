<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$statusLabels   = ['pending' => 'Pending', 'in-progress' => 'In progress', 'completed' => 'Completed'];
$priorityLabels = ['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'];
$priority = $task['priority'] ?? 'medium';
$done     = $task['status'] === 'completed';
$overdue  = \App\Models\TaskModel::isOverdue($task);
?>
<div style="max-width:860px" class="mx-auto">
    <a href="/tasks" class="text-decoration-none small fw-medium"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to tasks</a>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mt-2 mb-4">
        <div>
            <h1 class="page-title<?= $done ? ' text-muted-2 text-decoration-line-through' : '' ?>"><?= esc($task['title']) ?></h1>
            <div class="d-flex flex-wrap gap-2 mt-2">
                <span class="pill p-<?= esc($priority, 'attr') ?>"><span class="dot" aria-hidden="true"></span><?= $priorityLabels[$priority] ?? esc($priority) ?> priority</span>
                <span class="status-select s-<?= esc($task['status'], 'attr') ?> d-inline-flex align-items-center" style="padding:.3rem .8rem"><?= $statusLabels[$task['status']] ?? esc($task['status']) ?></span>
                <?php if ($overdue): ?><span class="pill p-high"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>Overdue</span><?php endif; ?>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <form action="/tasks/status/<?= $task['id'] ?>" method="post" class="m-0">
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="<?= $done ? 'pending' : 'completed' ?>">
                <button type="submit" class="btn <?= $done ? 'btn-soft' : 'btn-brand' ?>">
                    <i class="bi <?= $done ? 'bi-arrow-counterclockwise' : 'bi-check2-circle' ?> me-1" aria-hidden="true"></i><?= $done ? 'Reopen' : 'Mark as done' ?>
                </button>
            </form>
            <a href="/tasks/edit/<?= $task['id'] ?>" class="btn btn-soft"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</a>
            <form action="/tasks/delete/<?= $task['id'] ?>" method="post" class="m-0"
                onsubmit="return confirm('Delete this task? This cannot be undone.')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-soft-danger"><i class="bi bi-trash3 me-1" aria-hidden="true"></i>Delete</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="surface p-4 h-100">
                <h2 class="h6 text-muted-2 text-uppercase fw-semibold small mb-3">Description</h2>
                <?php if ($task['description']): ?>
                    <div style="white-space:normal;line-height:1.7"><?= nl2br(esc($task['description'])) ?></div>
                <?php else: ?>
                    <p class="text-muted-2 mb-0">No description. <a href="/tasks/edit/<?= $task['id'] ?>">Add one</a></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="surface px-4 py-2">
                <div class="meta-item">
                    <span class="meta-icon"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                    <div>
                        <div class="small text-muted-2">Due date</div>
                        <div class="fw-medium<?= $overdue ? ' text-danger' : '' ?>">
                            <?= $task['due_date'] ? esc(\App\Models\TaskModel::dueLabel($task, 'F d, Y')) : 'No due date' ?>
                        </div>
                    </div>
                </div>
                <div class="meta-item">
                    <span class="meta-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
                    <div>
                        <div class="small text-muted-2">Created</div>
                        <div class="fw-medium"><?= $task['created_at'] ? date('M d, Y g:i A', strtotime($task['created_at'])) : '-' ?></div>
                    </div>
                </div>
                <?php if ($task['updated_at'] && $task['updated_at'] !== $task['created_at']): ?>
                    <div class="meta-item">
                        <span class="meta-icon"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
                        <div>
                            <div class="small text-muted-2">Last updated</div>
                            <div class="fw-medium"><?= date('M d, Y g:i A', strtotime($task['updated_at'])) ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
