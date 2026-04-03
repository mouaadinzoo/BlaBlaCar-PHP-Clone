(function (w, $) {
    // Cœur JS commun : URL de base, CSRF, notifications et helpers partagés
    // Objet global partagé
    const App = w.App || {};

    App.state = App.state || { skipNextNotice: false };

    // Base URL robuste : d’abord le hidden, sinon l’URL courante
    const baseFromInput = ($('#app-base-url').val() || '').trim().replace(/\/$/, '');
    const baseFromLocation = w.location.pathname.replace(/\/index\.php.*/, '').replace(/\/$/, '');
    App.baseUrl = baseFromInput !== '' ? baseFromInput : baseFromLocation;

    App.buildUrl = function (action) {
        return `${App.baseUrl}/index.php?r=site/${action}`;
    };

    App.csrf = function () {
        if (typeof yii !== 'undefined' && yii.getCsrfToken) {
            return yii.getCsrfToken();
        }
        const meta = $('meta[name=csrf-token]').attr('content');
        return meta || '';
    };

    App.setNotice = function (type, text) {
        const $notice = $('#notification');
        $notice
            .removeClass('hidden notice-success notice-warning notice-error')
            .addClass(`notice-${type}`)
            .text(text);
    };

    App.handleResponse = function (res, targetSelector, xhr, options = {}) {
        const silentNotice = options.silentNotice === true;
        if (typeof res.html !== 'undefined' && targetSelector) {
            $(targetSelector).html(res.html);
        }
        if (!silentNotice) {
            App.setNotice(res.success ? 'success' : 'warning', res.message || '');
        }
    };

    App.switchToSection = function (targetId) {
        if (!targetId) return;
        $('.page-section').addClass('hidden-section');
        $('#' + targetId).removeClass('hidden-section');
        $('.nav-link').removeClass('active');
        $(`.nav-link[data-section="${targetId}"]`).addClass('active');
    };

    App.setAuthUi = function (isAuthenticated) {
        const $navConnexion = $('.nav-link[data-section="section-connexion"]');
        const $navInscription = $('.nav-link[data-section="section-inscription"]');
        if (isAuthenticated) {
            $navConnexion.addClass('hidden-nav');
            $navInscription.addClass('hidden-nav');
        } else {
            $navConnexion.removeClass('hidden-nav');
            $navInscription.removeClass('hidden-nav');
        }
    };

    App.goToProfil = function () {
        App.setAuthUi(true);
        App.switchToSection('section-profil');
        window.location.hash = 'section-profil';
    };

    App.reloadRechercheIfNeeded = function () {
        const $form = $('#form-recherche');
        if (!$form.length) return;
        const depart = ($form.find('input[name=depart]').val() || '').trim();
        const arrivee = ($form.find('input[name=arrivee]').val() || '').trim();
        if (depart === '' || arrivee === '') return;
        App.state.skipNextNotice = true;
        $form.data('silent-notice', true);
        $form.trigger('submit');
    };

    w.App = App;
})(window, jQuery);
