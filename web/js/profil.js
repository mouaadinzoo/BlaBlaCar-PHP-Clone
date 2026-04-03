(function (w, $) {
    const App = w.App || {};

    // Recharge le panneau profil et met à jour la navigation selon l'état d'authentification
    App.loadProfil = function (options = {}) {
        const silentNotice = options.silentNotice === true;
        const autoSwitchProfile = options.autoSwitchProfile === true;
        $.ajax({
            url: App.buildUrl('profil-ajax'),
            type: 'POST',
            dataType: 'json',
            data: { _csrf: App.csrf() },
            success: function (res, status, xhr) {
                App.handleResponse(res, '#profil', xhr, { silentNotice });
                App.setAuthUi(!!res.success);
                if (res.success && autoSwitchProfile) {
                    App.goToProfil();
                }
            },
            error: function () {
                if (!silentNotice) {
                    App.setNotice('error', 'Erreur AJAX');
                }
            }
        });
    };

    $(function () {
        App.loadProfil({ silentNotice: true, autoSwitchProfile: false });
    });

    w.App = App;
})(window, jQuery);
