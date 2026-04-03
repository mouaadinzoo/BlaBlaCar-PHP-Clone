(function (w, $) {
    const App = w.App || {};

    $(function () {
        // Soumission AJAX du formulaire d'inscription
        $('#form-inscription').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: App.buildUrl('inscription-ajax'),
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize() + '&_csrf=' + encodeURIComponent(App.csrf()),
                success: function (res, status, xhr) {
                    App.handleResponse(res, '#profil', xhr);
                    if (res.success) {
                        App.goToProfil();
                        App.reloadRechercheIfNeeded();
                    }
                },
                error: function () {
                    App.setNotice('error', 'Erreur AJAX');
                }
            });
        });

        // Soumission AJAX du formulaire de connexion
        $('#form-connexion').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: App.buildUrl('connexion-ajax'),
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize() + '&_csrf=' + encodeURIComponent(App.csrf()),
                success: function (res, status, xhr) {
                    App.handleResponse(res, '#profil', xhr);
                    if (res.success) {
                        App.goToProfil();
                        App.reloadRechercheIfNeeded();
                    }
                },
                error: function () {
                    App.setNotice('error', 'Erreur AJAX');
                }
            });
        });

        // Bouton de déconnexion dans le bloc profil
        $(document).on('click', '#btn-deconnexion', function (e) {
            e.preventDefault();
            $.ajax({
                url: App.buildUrl('deconnexion-ajax'),
                type: 'POST',
                dataType: 'json',
                data: { _csrf: App.csrf() },
                success: function (res, status, xhr) {
                    App.handleResponse(res, '#profil', xhr);
                    if (res.success) {
                        App.setAuthUi(false);
                        App.switchToSection('section-connexion');
                        App.reloadRechercheIfNeeded();
                    }
                },
                error: function () {
                    App.setNotice('error', 'Erreur AJAX');
                }
            });
        });
    });

    w.App = App;
})(window, jQuery);
