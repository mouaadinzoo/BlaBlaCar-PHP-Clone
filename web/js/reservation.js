(function (w, $) {
    const App = w.App || {};

    $(function () {
        // Actions de réservation depuis la liste des résultats
        const $resultats = $('#resultats');

        // Réservation d'un voyage unique (bouton "Réserver ce segment")
        $resultats.on('click', '.btn-reserver', function (e) {
            e.preventDefault();
            const voyageId = $(this).data('voyage');
            const $inputPlaces = $(this).closest('.reservation-inline').find('input[name=nbPlaces]');
            const nbPlaces = parseInt($inputPlaces.val(), 10) || 0;
            if (!voyageId || nbPlaces <= 0) {
                App.setNotice('warning', 'Merci de renseigner un nombre de places valide.');
                return;
            }
            $.ajax({
                url: App.buildUrl('reservation-ajax'),
                type: 'POST',
                dataType: 'json',
                data: { voyageId, nbPlaces, _csrf: App.csrf() },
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

        // Réservation d'un trajet complet multi-segments (bouton "Réserver ce trajet")
        $resultats.on('click', '.btn-reserver-trajet', function (e) {
            e.preventDefault();
            // Chaîne d'IDs de voyages (segments) encodée dans data-voyages
            const voyagesStr = $(this).data('voyages') || '';
            // Tableau d'IDs entiers filtrés
            const voyageIds = voyagesStr.split(',').map(v => parseInt(v, 10)).filter(v => !isNaN(v) && v > 0);
            // Champ nombre de places pour ce trajet complet
            const $input = $(this).closest('.reservation-inline').find('.input-nb-places-trajet');
            // Nombre de places demandé (0 si invalide)
            const nbPlaces = parseInt($input.val(), 10) || 0;
            if (!voyageIds.length || nbPlaces <= 0) {
                App.setNotice('warning', 'Sélection invalide pour la réservation du trajet.');
                return;
            }
            $.ajax({
                url: App.buildUrl('reservation-ajax'),
                type: 'POST',
                dataType: 'json',
                data: { voyageIds, nbPlaces, _csrf: App.csrf() },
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
    });

    w.App = App;
})(window, jQuery);
