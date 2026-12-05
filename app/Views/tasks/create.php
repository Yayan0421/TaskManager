<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="max-width:760px" class="mx-auto">
    <a href="/tasks" class="text-decoration-none small fw-medium"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to tasks</a>
    <h1 class="page-title mt-2 mb-1">New task</h1>
    <p class="text-muted-2 mb-4">Add what you need to get done.</p>

    <?= view('tasks/_form', ['action' => '/tasks/store', 'submit' => 'Create task']) ?>
</div>
<?= $this->endSection() ?>
