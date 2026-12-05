<?php /* Light / Dark / System picker. Behaviour lives in public/assets/js/theme.js */ ?>
<div class="dropdown theme-toggle">
    <button class="theme-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Change theme" title="Theme">
        <i class="bi bi-sun theme-icon-light" aria-hidden="true"></i>
        <i class="bi bi-moon-stars theme-icon-dark" aria-hidden="true"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" role="menu" aria-label="Theme">
        <li><button type="button" class="dropdown-item" data-theme-set="light" role="menuitemradio" aria-checked="false"><i class="bi bi-sun me-2" aria-hidden="true"></i>Light<i class="bi bi-check2 ms-auto theme-check" aria-hidden="true"></i></button></li>
        <li><button type="button" class="dropdown-item" data-theme-set="dark" role="menuitemradio" aria-checked="false"><i class="bi bi-moon-stars me-2" aria-hidden="true"></i>Dark<i class="bi bi-check2 ms-auto theme-check" aria-hidden="true"></i></button></li>
        <li><button type="button" class="dropdown-item" data-theme-set="system" role="menuitemradio" aria-checked="false"><i class="bi bi-circle-half me-2" aria-hidden="true"></i>System<i class="bi bi-check2 ms-auto theme-check" aria-hidden="true"></i></button></li>
    </ul>
</div>
