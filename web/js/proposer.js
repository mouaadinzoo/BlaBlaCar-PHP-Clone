(function (w, $) {
    const App = w.App || {};

    $(function () {
        // Formulaire "proposer un voyage" : enregistrement en AJAX puis reset du formulaire
        $('#form-proposer').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: App.buildUrl('proposer-voyage-ajax'),
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize() + '&_csrf=' + encodeURIComponent(App.csrf()),
                success: function (res, status, xhr) {
                    App.handleResponse(res, '#profil', xhr);
                    if (res.success) {
                        App.goToProfil();
                        $('#form-proposer')[0].reset();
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
