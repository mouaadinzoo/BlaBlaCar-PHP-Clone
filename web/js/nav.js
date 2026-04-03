(function (w, $) {
    const App = w.App || {};

    $(function () {
        // Navigation interne : changement de section sans rechargement
        $('.nav-switch').on('click', function (e) {
            e.preventDefault();
            const targetId = $(this).data('section');
            if (!targetId) return;
            App.switchToSection(targetId);
            if (targetId === 'section-profil' && typeof App.loadProfil === 'function') {
                App.loadProfil();
            }
        });

        // Section recherche par défaut
        App.switchToSection('section-recherche');
    });

    w.App = App;
})(window, jQuery);
