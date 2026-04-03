<?php
use yii\helpers\Html;

/**
 * @var array $items [
 *   [
 *     'type' => 'direct'|'correspondance',
 *     'stops' => int,
 *     'legs' => [
 *        [
 *          'voyage' => app\models\Voyage,
 *          'trajet' => app\models\Trajet,
 *          'placesReservees' => int,
 *          'placesRestantes' => int,
 *          'completPourNb' => bool,
 *          'coutParPersonne' => float,
 *          'coutTotal' => float,
 *        ], ...
 *     ],
 *     'totalCoutParPersonne' => float,
 *     'totalCout' => float,
 *   ], ...
 * ]
 * @var int $nbPers
 */
?>

<?php
    $directItems = array_values(array_filter($items, function ($item) {
        return isset($item['stops']) && (int)$item['stops'] === 0;
    }));
    $correspItems = array_values(array_filter($items, function ($item) {
        return isset($item['stops']) && (int)$item['stops'] > 0;
    }));
?>

<?php if (empty($directItems) && empty($correspItems)): ?>
    <p class="muted">Aucun voyage à afficher.</p>
<?php endif; ?>

<?php foreach ($directItems as $item): ?>
    <?php
        $leg             = $item['legs'][0];
        /** @var app\models\Voyage $v */
        $v               = $leg['voyage'];
        $trajet          = $leg['trajet'];
        $placesReservees = $leg['placesReservees'];
        $placesRestantes = $leg['placesRestantes'];
        $completPourNb   = $leg['completPourNb'];
        $coutParPersonne = $leg['coutParPersonne'];
        $coutTotal       = $leg['coutTotal'];

        $badgeClass = $completPourNb ? 'status-danger' : 'status-success';
        $badgeText  = $completPourNb
            ? 'COMPLET pour ' . $nbPers . ' voyageur(s)'
            : 'DISPONIBLE';

        $depart  = Html::encode($trajet->depart);
        $arrivee = Html::encode($trajet->arrivee);
    ?>

    <div class="trip-card <?= $completPourNb ? 'is-full' : 'is-open' ?>">
        <div class="trip-card__header">
            <div>
                <h5 class="trip-title"><?= $depart ?> &rarr; <?= $arrivee ?></h5>
                <p class="meta">
                    Trajet #<?= $trajet->id ?> · Voyage #<?= $v->id ?>
                </p>
            </div>
            <span class="status-badge <?= $badgeClass ?>"><?= $badgeText ?></span>
        </div>

        <div class="trip-card__body">
            <p class="detail"><strong>distance :</strong> <?= $trajet->distance ?> km</p>
            <p class="detail"><strong>Heure de départ :</strong> <?= $v->heuredepart ?> h</p>
            <p class="detail"><strong>Heure d’arrivée estimée :</strong> <?= Html::encode($leg['heureArrivee'] ?? '') ?></p>

            <p class="detail">
                <strong>Capacité véhicule :</strong> <?= $v->nbplacedispo ?> place
                · <strong>Places déjà réservées :</strong> <?= $placesReservees ?>
                · <strong>Places restantes :</strong> <?= $placesRestantes ?>
            </p>

            <p class="detail">
                <strong>Coût par personne :</strong>
                <?= number_format($coutParPersonne, 2, ',', ' ') ?> €
            </p>

            <p class="detail">
                <strong>Coût total pour <?= $nbPers ?> personne(s) :</strong>
                <?= number_format($coutTotal, 2, ',', ' ') ?> €
            </p>
            <?php if (!empty($v->contraintes)): ?>
                <p class="detail">
                    <strong>Contraintes :</strong> <?= Html::encode($v->contraintes) ?>
                </p>
            <?php endif; ?>
        </div>
        <div class="trip-card__footer">
            <?php if ($completPourNb): ?>
                <span class="muted">Plus assez de places pour <?= $nbPers ?> voyageur(s).</span>
            <?php else: ?>
                <div class="reservation-inline">
                    <label>Réserver
                        <input type="number"
                               class="input-control input-inline"
                               name="nbPlaces"
                               min="1"
                               max="<?= $placesRestantes ?>"
                               value="<?= min($nbPers, $placesRestantes) ?>"
                               data-voyage="<?= $v->id ?>">
                        place(s)
                    </label>
                    <button type="button"
                            class="button btn-reserver"
                            data-voyage="<?= $v->id ?>">
                        Réserver ce voyage
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php if (!empty($correspItems)): ?>
    <h4 class="section-subtitle" style="margin-top:16px;">Correspondances (disponibles)</h4>
<?php endif; ?>

<?php foreach ($correspItems as $item): ?>
    <?php
        $legs              = $item['legs'];
        $stops             = (int)$item['stops'];
        $label             = 'Correspondance (' . $stops . ' arrêt(s))';
        $badgeClass        = 'status-warning';
        $firstTrajet       = $legs[0]['trajet'];
        $lastTrajet        = $legs[count($legs) - 1]['trajet'];
        $departGlobal      = Html::encode($firstTrajet->depart);
        $arriveeGlobal     = Html::encode($lastTrajet->arrivee);
        $totalParPers      = $item['totalCoutParPersonne'];
        $totalGlobal       = $item['totalCout'];
        $voyageIds         = implode(',', array_map(function ($leg) {
            return $leg['voyage']->id;
        }, $legs));
    ?>

    <div class="trip-card">
        <div class="trip-card__header">
            <div>
                <h5 class="trip-title"><?= $departGlobal ?> &rarr; <?= $arriveeGlobal ?></h5>
                <p class="meta"><?= $label ?></p>
            </div>
            <span class="status-badge <?= $badgeClass ?>"><?= $label ?></span>
        </div>

        <div class="trip-card__body">
            <?php foreach ($legs as $idx => $leg): ?>
                <?php
                    /** @var app\models\Voyage $v */
                    $v               = $leg['voyage'];
                    $trajet          = $leg['trajet'];
                    $placesReservees = $leg['placesReservees'];
                    $placesRestantes = $leg['placesRestantes'];
                    $coutParPersonne = $leg['coutParPersonne'];
                    $coutTotal       = $leg['coutTotal'];
                ?>
                <div class="leg-block">
                    <div class="leg-head">
                        <div>
                            <strong>Segment <?= $idx + 1 ?> :</strong>
                            <?= Html::encode($trajet->depart) ?> &rarr; <?= Html::encode($trajet->arrivee) ?>
                            (voyage #<?= $v->id ?>)
                        </div>
                        <span class="status-badge status-success">DISPONIBLE</span>
                    </div>
                    <div class="leg-details">
                        <p class="detail"><strong>Distance :</strong> <?= $trajet->distance ?> km</p>
                        <p class="detail"><strong>Heure de départ :</strong> <?= $v->heuredepart ?> h</p>
                        <p class="detail"><strong>Heure d’arrivée estimée :</strong> <?= Html::encode($leg['heureArrivee'] ?? '') ?></p>
                        <p class="detail">
                            <strong>Capacité :</strong> <?= $v->nbplacedispo ?> ·
                            <strong>Réservées :</strong> <?= $placesReservees ?> ·
                            <strong>Restantes :</strong> <?= $placesRestantes ?>
                        </p>
                        <p class="detail">
                            <strong>Coût par personne :</strong>
                            <?= number_format($coutParPersonne, 2, ',', ' ') ?> €
                        </p>
                        <p class="detail">
                            <strong>Coût total pour <?= $nbPers ?> personne(s) :</strong>
                            <?= number_format($coutTotal, 2, ',', ' ') ?> €
                        </p>
                        <?php if (!empty($v->contraintes)): ?>
                            <p class="detail">
                                <strong>Contraintes :</strong> <?= Html::encode($v->contraintes) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="trip-card__footer">
                        <span class="muted">Ce segment fait partie d’une correspondance.</span>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (count($legs) > 1): ?>
                <div class="total-block">
                    <strong>Total pour l’ensemble (<?= count($legs) ?> segments) :</strong>
                    <?= number_format($totalGlobal, 2, ',', ' ') ?> €
                    (<?= number_format($totalParPers, 2, ',', ' ') ?> € / personne)
                </div>
                <div class="reservation-inline" style="margin-top:10px;">
                    <label>Réserver le trajet complet
                        <input type="number"
                               class="input-control input-inline input-nb-places-trajet"
                               name="nbPlacesTrajet"
                               min="1"
                               value="<?= $nbPers ?>">
                        place(s)
                    </label>
                    <button type="button"
                            class="button btn-reserver-trajet"
                            data-voyages="<?= Html::encode($voyageIds) ?>">
                        Réserver ce trajet
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
