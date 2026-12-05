<?php
/**
 * Success / error popup for the login and register pages.
 * @var string $type     'success' or 'error'
 * @var string $title    Heading
 * @var array  $messages Lines to show (escaped here)
 * @var string $button   Button label
 */
$isError = ($type ?? 'success') === 'error';
?>
<div class="modal fade auth-popup" id="authPopup" tabindex="-1" aria-labelledby="authPopupTitle" aria-describedby="authPopupBody" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px">
        <div class="modal-content">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="popup-icon <?= $isError ? 'is-error' : 'is-success' ?> mx-auto mb-3" aria-hidden="true">
                    <i class="bi <?= $isError ? 'bi-exclamation-lg' : 'bi-check-lg' ?>"></i>
                </div>
                <h2 class="h5 fw-bold mb-2" id="authPopupTitle"><?= esc($title) ?></h2>
                <div id="authPopupBody" class="popup-text mb-4">
                    <?php if (count($messages) > 1): ?>
                        <ul class="text-start mb-0 ps-3">
                            <?php foreach ($messages as $m): ?><li><?= esc($m) ?></li><?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="mb-0"><?= esc($messages[0] ?? '') ?></p>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-brand w-100" data-bs-dismiss="modal" autofocus><?= esc($button ?? 'OK') ?></button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('authPopup');
        var modal = bootstrap.Modal.getOrCreateInstance(el);
        // After closing an error, put the cursor back on the first field that needs fixing
        el.addEventListener('hidden.bs.modal', function () {
            var target = document.querySelector('.form-control.is-invalid') || document.querySelector('.auth-form-box input:not([type=hidden])');
            if (target) target.focus();
        });
        modal.show();
    });
</script>
