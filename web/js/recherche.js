(function (w, $) {
    const App = w.App || {};

    $(function () {
        // Formulaire de recherche : envoi en AJAX et rafraîchissement de la zone résultats
        $('#form-recherche').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            // Gestion d'un mode silencieux pour éviter de spammer les notifications lors d'autoreloads
            const silentNotice = App.state.skipNextNotice || $form.data('silent-notice') === true;
            App.state.skipNextNotice = false;
            $form.data('silent-notice', false);

            $.ajax({
                url: App.buildUrl('recherche-ajax'),
                type: 'POST',
                dataType: 'json',
                data: $form.serialize() + '&_csrf=' + encodeURIComponent(App.csrf()),
                success: function (res, status, xhr) {
                    if (res.success) {
                        $('#resultats').html(res.html);
                        if (!silentNotice) App.setNotice('success', res.message);
                    } else {
                        $('#resultats').html('');
                        if (!silentNotice) App.setNotice('warning', res.message);
                    }
                },
                error: function () {
                    if (!silentNotice) App.setNotice('error', 'Erreur AJAX');
                }
            });
        });
    });

    w.App = App;
})(window, jQuery);
