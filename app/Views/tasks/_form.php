<?php
/**
 * Shared create/edit form.
 * @var array|null $task   Existing task (edit) or null (create)
 * @var string     $action Form action URL
 * @var string     $submit Submit button label
 */
$task   ??= null;
$errors = (array) (session()->getFlashdata('errors') ?? []);
// old() escapes submitted input but returns its $default raw, so escape the DB value ourselves
$val    = static fn (string $field, $default = '') => old($field) ?? esc((string) ($task[$field] ?? $default));
$err    = static fn (string $field): string => isset($errors[$field])
    ? '<div class="field-error" id="' . $field . '-error">' . esc($errors[$field]) . '</div>' : '';
$inv    = static fn (string $field): string => isset($errors[$field]) ? ' is-invalid' : '';
$aria   = static fn (string $field): string => isset($errors[$field]) ? ' aria-describedby="' . $field . '-error" aria-invalid="true"' : '';
$status   = $val('status', 'pending');
$priority = $val('priority', 'medium');
?>
<?php if ($errors): ?>
    <div class="alert alert-danger app-alert" role="alert">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
        <span>Please fix the highlighted field<?= count($errors) > 1 ? 's' : '' ?> below.</span>
    </div>
<?php endif; ?>

<form action="<?= esc($action, 'attr') ?>" method="post" class="surface p-4 p-md-5" novalidate>
    <?= csrf_field() ?>

    <div class="mb-4">
        <label for="title" class="form-label">Title <span class="text-danger" aria-hidden="true">*</span></label>
        <input type="text" name="title" id="title" class="form-control<?= $inv('title') ?>" maxlength="255"
            placeholder="e.g. Finish the project report" value="<?= $val('title') ?>" required autofocus<?= $aria('title') ?>>
        <?= $err('title') ?>
    </div>

    <div class="mb-4">
        <label for="description" class="form-label">Description <span class="text-muted-2 fw-normal">(optional)</span></label>
        <textarea name="description" id="description" class="form-control<?= $inv('description') ?>" rows="4" maxlength="1000"
            placeholder="Add details, links or notes..."<?= $aria('description') ?>><?= $val('description') ?></textarea>
        <?= $err('description') ?>
    </div>

    <div class="row g-4 mb-4">
        <fieldset class="col-md-6">
            <legend class="form-label fs-6">Priority</legend>
            <div class="choice-group">
                <?php foreach (['low' => ['Low', 'var(--tone-blue-fg)'], 'medium' => ['Medium', 'var(--tone-amber-fg)'], 'high' => ['High', 'var(--tone-red-fg)']] as $p => [$lbl, $color]): ?>
                    <div>
                        <input type="radio" name="priority" id="pr-<?= $p ?>" value="<?= $p ?>" <?= $priority === $p ? 'checked' : '' ?>>
                        <label for="pr-<?= $p ?>"><i class="bi bi-flag-fill" style="color:<?= $color ?>" aria-hidden="true"></i><?= $lbl ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <?= $err('priority') ?>
        </fieldset>

        <fieldset class="col-md-6">
            <legend class="form-label fs-6">Status</legend>
            <div class="choice-group">
                <?php foreach (['pending' => 'Pending', 'in-progress' => 'In progress', 'completed' => 'Completed'] as $s => $lbl): ?>
                    <div>
                        <input type="radio" name="status" id="st-<?= $s ?>" value="<?= $s ?>" <?= $status === $s ? 'checked' : '' ?>>
                        <label for="st-<?= $s ?>"><?= $lbl ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <?= $err('status') ?>
        </fieldset>
    </div>

    <div class="row g-3 mb-4" style="max-width:560px">
        <div class="col-sm-6">
            <label for="due_date" class="form-label">Due date <span class="text-muted-2 fw-normal">(optional)</span></label>
            <input type="date" name="due_date" id="due_date" class="form-control<?= $inv('due_date') ?>"
                value="<?= $val('due_date') ?>"<?= $aria('due_date') ?>>
            <?= $err('due_date') ?>
        </div>
        <div class="col-sm-6">
            <label for="due_time" class="form-label">Due time <span class="text-muted-2 fw-normal">(optional)</span></label>
            <input type="time" name="due_time" id="due_time" class="form-control<?= $inv('due_time') ?>"
                value="<?= substr((string) $val('due_time'), 0, 5) /* input wants HH:MM */ ?>"<?= $aria('due_time') ?>>
            <?= $err('due_time') ?>
        </div>
        <div class="col-12 field-hint text-muted-2 small mt-1">No time set means the task is due by the end of that day.</div>
    </div>

    <div class="d-flex flex-wrap gap-2 pt-2">
        <button type="submit" class="btn btn-brand px-4"><?= esc($submit) ?></button>
        <a href="<?= $task ? '/tasks/show/' . $task['id'] : '/tasks' ?>" class="btn btn-soft">Cancel</a>
    </div>
</form>
