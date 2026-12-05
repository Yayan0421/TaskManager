<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="max-width:760px" class="mx-auto">
    <a href="/tasks/show/<?= $task['id'] ?>" class="text-decoration-none small fw-medium"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to task</a>
    <h1 class="page-title mt-2 mb-1">Edit task</h1>
    <p class="text-muted-2 mb-4">Update the details below.</p>

    <?= view('tasks/_form', ['task' => $task, 'action' => '/tasks/update/' . $task['id'], 'submit' => 'Save changes']) ?>
</div>
<?= $this->endSection() ?>
