{{-- Applique le thème choisi avant l'affichage (évite un flash blanc en mode sombre). --}}
<script>
    (function () {
        try {
            var theme = localStorage.getItem('cak-theme');
            if (theme === 'light' || theme === 'dark') {
                document.documentElement.setAttribute('data-theme', theme);
            }
        } catch (e) {}
    })();
</script>
