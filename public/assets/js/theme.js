/* Theme switcher: "light", "dark" or "system" (follows the OS). Choice is kept per browser. */
(function () {
    var KEY = 'tm-theme';
    var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    function getPref() {
        try { return localStorage.getItem(KEY) || 'system'; } catch (e) { return 'system'; }
    }
    function setPref(pref) {
        try {
            if (pref === 'system') { localStorage.removeItem(KEY); } else { localStorage.setItem(KEY, pref); }
        } catch (e) { /* storage blocked: theme still applies for this page */ }
    }
    function apply(pref) {
        var dark = pref === 'dark' || (pref === 'system' && media && media.matches);
        var theme = dark ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', theme);
        document.documentElement.setAttribute('data-bs-theme', theme);
        document.querySelectorAll('[data-theme-set]').forEach(function (btn) {
            var on = btn.getAttribute('data-theme-set') === pref;
            btn.setAttribute('aria-checked', on ? 'true' : 'false');
            btn.classList.toggle('active', on);
        });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-theme-set]');
        if (!btn) return;
        var pref = btn.getAttribute('data-theme-set');
        setPref(pref);
        apply(pref);
    });

    // Follow OS changes while on "system"
    if (media) {
        var onChange = function () { if (getPref() === 'system') apply('system'); };
        if (media.addEventListener) { media.addEventListener('change', onChange); } else if (media.addListener) { media.addListener(onChange); }
    }

    // Sync theme across open tabs
    window.addEventListener('storage', function (e) { if (e.key === KEY) apply(getPref()); });

    apply(getPref());
})();
