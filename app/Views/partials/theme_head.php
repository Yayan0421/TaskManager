<?php /* Sets the theme before the page paints (no light/dark flash). Logic mirrors public/assets/js/theme.js */ ?>
<meta name="color-scheme" content="light dark">
<script>
    (function () {
        var p = null;
        try { p = localStorage.getItem('tm-theme'); } catch (e) {}
        var dark = p === 'dark' || (p !== 'light' && window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches);
        var t = dark ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', t);
        document.documentElement.setAttribute('data-bs-theme', t);
    })();
</script>
