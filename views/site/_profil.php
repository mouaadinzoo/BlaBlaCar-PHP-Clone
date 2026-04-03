<?php
use yii\helpers\Html;
use app\models\Reservation;
use app\models\Voyage;

/**
 * @var app\models\Internaute|null $user
 * @var app\models\Reservation[]   $reservationsDirect
 * @var app\models\Reservation[][] $reservationsCorresp
 * @var app\models\Voyage[]        $voyages
 */
?>

<div class="profil-box">
    <?php if ($user === null): ?>
        <p class="muted">Connectez-vous pour voir vos réservations et voyages proposés.</p>
    <?php else: ?>
        <div class="profil-header">
            <div>
                <h3 class="section-title">Profil de <?= Html::encode($user->pseudo) ?></h3>
                <p class="detail">
                    <?= Html::encode($user->prenom . ' ' . $user->nom) ?> — <?= Html::encode($user->mail) ?>
                </p>
            </div>
            <div class="profil-actions">
                <span class="status-badge status-success">Connecté</span>
                <button type="button" class="button btn-logout" id="btn-deconnexion">Se déconnecter</button>
            </div>
        </div>

        <!-- Réservations simples sans correspondance -->
        <div class="profil-section">
            <h4 class="section-subtitle">Réservations directes</h4>
            <?php if (empty($reservationsDirect)): ?>
                <p class="muted">Aucune réservation directe.</p>
            <?php else: ?>
                <?php foreach ($reservationsDirect as $reservation): ?>
                    <?php
                        $voyage = $reservation->voyage0;
                        $trajet = $voyage ? $voyage->trajet0 : null;
                        $conducteur = $voyage ? $voyage->getConducteur()->one() : null;
                    ?>
                    <?php if ($voyage && $trajet): ?>
                        <div class="profil-item">
                            <div>
                                <strong>Voyage #<?= Html::encode($voyage->id) ?></strong>
                                — <?= Html::encode($trajet->depart) ?> → <?= Html::encode($trajet->arrivee) ?>
                                (départ <?= Html::encode($voyage->heuredepart) ?> h)
                            </div>
                            <div class="muted">
                                Conducteur : <?= $conducteur ? Html::encode($conducteur->pseudo) : 'N/A' ?> ·
                                Places réservées : <?= Html::encode($reservation->nbplaceresa) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Chaînes de réservations (trajets avec correspondances) -->
        <div class="profil-section">
            <h4 class="section-subtitle">Réservations avec correspondances</h4>
            <?php if (empty($reservationsCorresp)): ?>
                <p class="muted">Aucune correspondance réservée.</p>
            <?php else: ?>
                <?php foreach ($reservationsCorresp as $group): ?>
                    <?php if (empty($group)) continue; ?>
                    <?php
                        $first = $group[0];
                        $last  = $group[count($group) - 1];
                        $firstVoy = $first->voyage0;
                        $lastVoy  = $last->voyage0;
                        $trajetFirst = $firstVoy ? $firstVoy->trajet0 : null;
                        $trajetLast  = $lastVoy ? $lastVoy->trajet0 : null;
                        if (!$trajetFirst || !$trajetLast) {
                            continue;
                        }
                    ?>
                    <div class="profil-item">
                        <div>
                            <strong>Trajet complet :</strong>
                            <?= Html::encode($trajetFirst->depart) ?> → <?= Html::encode($trajetLast->arrivee) ?>
                            (<?= count($group) ?> segment(s))
                        </div>
                        <div class="muted">Détail des segments :</div>
                        <ul class="profil-corresp-list">
                            <?php foreach ($group as $reservation): ?>
                                <?php
                                    $voyage = $reservation->voyage0;
                                    $trajet = $voyage ? $voyage->trajet0 : null;
                                    $conducteur = $voyage ? $voyage->getConducteur()->one() : null;
                                ?>
                                <?php if ($voyage && $trajet): ?>
                                    <li>
                                        Voyage #<?= Html::encode($voyage->id) ?> —
                                        <?= Html::encode($trajet->depart) ?> → <?= Html::encode($trajet->arrivee) ?>
                                        (<?= Html::encode($voyage->heuredepart) ?> h)
                                        · Conducteur : <?= $conducteur ? Html::encode($conducteur->pseudo) : 'N/A' ?>
                                        · Places : <?= Html::encode($reservation->nbplaceresa) ?>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Voyages mis en ligne par l'utilisateur -->
        <div class="profil-section">
            <h4 class="section-subtitle">Mes voyages proposés</h4>
            <?php if (empty($voyages)): ?>
                <p class="muted">Vous n’avez pas encore proposé de voyage.</p>
            <?php else: ?>
                <?php foreach ($voyages as $voyage): ?>
                    <?php $trajet = $voyage->trajet0; ?>
                    <?php if ($trajet): ?>
                        <div class="profil-item">
                            <div>
                                <strong>Voyage #<?= Html::encode($voyage->id) ?></strong>
                                — <?= Html::encode($trajet->depart) ?> → <?= Html::encode($trajet->arrivee) ?>
                                (<?= Html::encode($voyage->heuredepart) ?> h)
                            </div>
                            <div class="muted">
                                Tarif : <?= Html::encode($voyage->tarif) ?> €/km ·
                                Places : <?= Html::encode($voyage->nbplacedispo) ?> ·
                                Déjà réservées : <?= Html::encode($voyage->getPlacesReservees()) ?> ·
                                Restantes : <?= Html::encode($voyage->getPlacesRestantes()) ?>
                            </div>
                            <?php if ($voyage->contraintes): ?>
                                <div class="detail">Contraintes : <?= Html::encode($voyage->contraintes) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
