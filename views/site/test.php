<?php
/** 
 * @var app\models\Internaute[] $users  Tableau des utilisateurs récupérés
 * @var int|null $trajetId             ID du trajet si la recherche est faite par trajet
 */
?>

<?php if ($trajetId): ?>
    <!-- Affichage spécifique si on cherche par ID de trajet -->
    <h2>Voyages pour le trajet ID <?= $trajetId ?></h2>
    
    <?php if (empty($users)): ?>
        <!-- Aucun utilisateur ne correspond au trajet -->
        <p><em>Aucun voyage trouvé pour ce trajet.</em></p>
    <?php else: ?>
        <ul>
            <?php foreach ($users as $user): ?>
                <?php foreach ($user->voyages as $v): ?>
                    <li>
                        <!-- Informations détaillées pour chaque voyage du trajet -->
                        <strong>Voyage #<?= $v->id ?></strong><br>
                        Conducteur: <?= $v->conducteur ?><br>
                        Trajet: <?= $v->trajet0 ? htmlspecialchars($v->trajet0->depart) . ' → ' . htmlspecialchars($v->trajet0->arrivee) : 'Trajet manquant' ?> 
                        (ID trajet: <?= $v->trajet ?>)<br>
                        Type véhicule: <?= $v->idtypev ?> | Marque véhicule: <?= $v->idmarquev ?><br>
                        Tarif: <?= $v->tarif ?> | Places dispo: <?= $v->nbplacedispo ?> | Bagages: <?= $v->nbbagage ?><br>
                        Heure départ: <?= $v->heuredepart ?> | Contraintes: <?= htmlspecialchars($v->contraintes) ?>
                    </li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

<?php else: ?>
    <!-- Affichage standard si on cherche par pseudo -->
    <?php if (empty($users)): ?>
        <p><em>Aucun utilisateur trouvé.</em></p>
    <?php else: ?>
        <?php foreach ($users as $user): ?>
            <!-- Informations personnelles de l'utilisateur -->
            <h2><?= htmlspecialchars($user->pseudo) ?> - <?= htmlspecialchars($user->nom) ?> <?= htmlspecialchars($user->prenom) ?></h2>
            <p>
                ID: <?= htmlspecialchars($user->id) ?><br>
                Pseudo: <?= htmlspecialchars($user->pseudo) ?><br>
                Nom: <?= htmlspecialchars($user->nom) ?><br>
                Prénom: <?= htmlspecialchars($user->prenom) ?><br>
                Email: <?= htmlspecialchars($user->mail ?? '-') ?><br>
                Permis: <?= htmlspecialchars($user->permis ?? '-') ?><br>
                Photo: <?= $user->photo ? '<img src="' . htmlspecialchars($user->photo) . '" alt="Photo" width="100">' : '-' ?>
            </p>

            <!-- Voyages proposés par l'utilisateur -->
            <h3>Voyages proposés :</h3>
            <?php if (empty($user->voyages)): ?>
                <p><em>Aucun voyage trouvé pour ce conducteur.</em></p>
            <?php else: ?>
                <ul>
                    <?php foreach ($user->voyages as $v): ?>
                        <li>
                            <strong>cond #<?= $v->id ?></strong><br>
                            <strong>Voyage #<?= $v->id ?></strong><br>
                            Trajet: <?= $v->trajet0 ? htmlspecialchars($v->trajet0->depart) . ' → ' . htmlspecialchars($v->trajet0->arrivee) : 'Trajet manquant' ?><br>
                            Type véhicule: <?= $v->idtypev ?> | Marque véhicule: <?= $v->idmarquev ?><br>
                            Tarif: <?= $v->tarif ?> | Places dispo: <?= $v->nbplacedispo ?> | Bagages: <?= $v->nbbagage ?><br>
                            Heure départ: <?= $v->heuredepart ?> | Contraintes: <?= htmlspecialchars($v->contraintes) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Réservations effectuées par l'utilisateur -->
            <h3>Mes réservations :</h3>
            <?php if (empty($user->reservations)): ?>
                <p><em>Aucune réservation trouvée.</em></p>
            <?php else: ?>
                <ul>
                    <?php foreach ($user->reservations as $r): ?>
                        <li>
                            Réservation pour voyage #<?= $r->voyage ?> :
                            <?= $r->voyage0 && $r->voyage0->trajet0 ? htmlspecialchars($r->voyage0->trajet0->depart) . ' → ' . htmlspecialchars($r->voyage0->trajet0->arrivee) : 'Trajet manquant' ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>
