<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\Trajet;
use app\models\Voyage;
use app\models\Reservation;
use app\models\SignupForm;
use app\models\ConnexionForm;
use app\models\ReservationForm;
use app\models\VoyageForm;
use yii\web\BadRequestHttpException;

/**
 * Contrôleur principal de l'application CERICar.
 * Toutes les vues sont servies depuis une page unique et les formulaires dialoguent en AJAX.
 */
class SiteController extends Controller
{
    /**
     * Désactive la validation CSRF uniquement pour les actions AJAX listées
     */
    public function beforeAction($action)
    {
        $ajaxActions = [
            'recherche-ajax',
            'inscription-ajax',
            'connexion-ajax',
            'reservation-ajax',
            'proposer-voyage-ajax',
            'profil-ajax',
            'deconnexion-ajax',
        ];

        // On désactive le CSRF uniquement pour les endpoints AJAX explicitement listés
        // afin de simplifier les requêtes envoyées par le front jQuery.
        if (in_array($action->id, $ajaxActions, true)) {
            $this->enableCsrfValidation = false;
        }

        return parent::beforeAction($action);
    }

    /**
     * Page d’accueil -> redirection vers la recherche
     */
    public function actionIndex()
    {
        return $this->render('recherche');
    }

    /**
     * Étape 3 : page de recherche (layout complet)
     */
    public function actionRecherche()
    {
        return $this->render('recherche');
    }

    /**
     * Étape 4 : action AJAX pour la recherche
     * - Vérifie la saisie minimum
     * - Cherche des trajets directs ou avec correspondances
     * - Retourne un fragment HTML + un message récap
     */
    public function actionRechercheAjax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
      
        $request = Yii::$app->request;

        $depart  = trim($request->post('depart', ''));
        $arrivee = trim($request->post('arrivee', ''));
        $nbPers  = (int)$request->post('nbPers', 1);
        // Checkbox : présent => true, absent => false
        $withCorresp = in_array($request->post('withCorresp', '0'), ['1', 'on', 'true'], true);

        if ($nbPers <= 0) {
            $nbPers = 1;
        }

        if ($depart === '' || $arrivee === '') {
            return [
                'success' => false,
                'message' => 'Merci de saisir une ville de départ, une ville d’arrivée et un nombre de personnes.',
                'html'    => '',
            ];
        }

        $results = $this->findVoyagesWithCorrespondance($depart, $arrivee, $nbPers, $withCorresp);

        if (empty($results)) {
            return [
                'success' => false,
                'message' => "Aucun trajet (direct ou avec correspondances) trouvé entre {$depart} et {$arrivee} pour {$nbPers} personne(s).",
                'html'    => '',
            ];
        }

        $html = $this->renderPartial('_resultats', [
            'items'  => $results,
            'nbPers' => $nbPers,
        ]);

        $directCount   = count(array_filter($results, function ($r) {
            return $r['stops'] === 0;
        }));
        $correspCount  = count($results) - $directCount;
        $messageParts  = [];
        if ($directCount > 0) {
            $messageParts[] = "{$directCount} direct(s)";
        }
        if ($correspCount > 0) {
            $messageParts[] = "{$correspCount} avec correspondance(s)";
        }
        $message = "Trajets trouvés {$depart} → {$arrivee} ({$nbPers} pers) : " . implode(' · ', $messageParts);

        return [
            'success' => true,
            'message' => $message,
            'html'    => $html,
        ];
    }

    /**
     * Étape 5A : Inscription via AJAX
     * - Hydrate SignupForm avec les données POST
     * - Valide, crée l'utilisateur, connecte et renvoie le bloc profil HTML
     */
    public function actionInscriptionAjax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        // CSRF déjà neutralisé dans beforeAction pour les AJAX

        $form = new SignupForm();
        $form->load(Yii::$app->request->post(), '');

        if (!$form->validate()) {
            $message = implode(' ', $form->getFirstErrors());
            return [
                'success' => false,
                'message' => $message !== '' ? $message : 'Données invalides pour l’inscription.',
                'html'    => null,
            ];
        }

        $user = $form->createInternaute();
        if ($user === null) {
            $message = implode(' ', $form->getFirstErrors());
            return [
                'success' => false,
                'message' => $message !== '' ? $message : 'Inscription impossible.',
                'html'    => null,
            ];
        }

        Yii::$app->user->login($user, 0);

        return [
            'success' => true,
            'message' => "Inscription réussie. Bienvenue {$user->prenom} {$user->nom} !",
            'html'    => $this->renderProfilHtml(),
        ];
    }

    /**
     * Étape 5B : Connexion via AJAX
     * - Valide pseudo/mot de passe via ConnexionForm
     * - Connecte et renvoie la section profil
     */
    public function actionConnexionAjax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        // CSRF déjà neutralisé dans beforeAction pour les AJAX

        $form = new ConnexionForm();
        $form->load(Yii::$app->request->post(), '');

        if (!$form->login()) {
            return [
                'success' => false,
                'message' => implode(' ', $form->getFirstErrors()) ?: 'Connexion impossible.',
                'html'    => null,
            ];
        }

        $user = Yii::$app->user->identity;

        return [
            'success' => true,
            'message' => "Connexion réussie ({$user->pseudo}).",
            'html'    => $this->renderProfilHtml(),
        ];
    }

    /**
     * Étape 5C : Réservation via AJAX
     * - Deux modes : un voyage unique ou une correspondance (plusieurs voyages)
     * - Vérifie les places disponibles avant d'enregistrer
     * - Rafraîchit le profil pour afficher les réservations
     */
    public function actionReservationAjax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        // CSRF déjà neutralisé dans beforeAction pour les AJAX

        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Connectez-vous pour réserver un voyage.',
                'html'    => null,
            ];
        }

        $form = new ReservationForm();
        $form->load(Yii::$app->request->post(), '');

        if (!$form->validate()) {
            $message = implode(' ', $form->getFirstErrors());
            return [
                'success' => false,
                'message' => $message !== '' ? $message : 'Données invalides pour la réservation.',
                'html'    => null,
            ];
        }

        $voyageIds = array_filter(array_map('intval', (array)$form->voyageIds));
        $isMulti   = !empty($voyageIds);

        if ($isMulti) {
            $voyages = Voyage::find()
                ->with(['reservations', 'trajet0'])
                ->where(['id' => $voyageIds])
                ->indexBy('id')
                ->all();

            // On s'assure d'avoir récupéré tous les segments demandés
            if (count($voyages) !== count($voyageIds)) {
                return [
                    'success' => false,
                    'message' => 'Un des voyages de la correspondance est introuvable.',
                    'html'    => null,
                ];
            }

            // Réordonne les objets selon l'ordre sélectionné par l'utilisateur pour conserver le sens du trajet
            $orderedVoyages = [];
            foreach ($voyageIds as $vid) {
                if (isset($voyages[$vid])) {
                    $orderedVoyages[] = $voyages[$vid];
                }
            }

            foreach ($orderedVoyages as $voyage) {
                $placesRestantes = $voyage->getPlacesRestantes();
                if ($form->nbPlaces > $placesRestantes) {
                    return [
                        'success' => false,
                        'message' => "Pas assez de places sur le voyage #{$voyage->id} (il reste {$placesRestantes}).",
                        'html'    => null,
                    ];
                }
            }

            // Transaction pour inscrire l'ensemble de la chaîne ou rien
            $tx = Yii::$app->db->beginTransaction();
            $createdIds = [];
            try {
                foreach ($orderedVoyages as $voyage) {
                    $reservation = new Reservation();
                    $reservation->voyage      = $voyage->id;
                    $reservation->voyageur    = Yii::$app->user->id;
                    $reservation->nbplaceresa = $form->nbPlaces;
                    if (!$reservation->save()) {
                        throw new \RuntimeException(implode(' ', $reservation->getFirstErrors()) ?: 'Enregistrement impossible.');
                    }
                    $createdIds[] = (int)$reservation->id;
                }
                $tx->commit();
            } catch (\Throwable $e) {
                $tx->rollBack();
                return [
                    'success' => false,
                    'message' => $e->getMessage(),
                    'html'    => null,
                ];
            }

            // Mémorise la chaîne choisie dans la session pour un regroupement fiable à l'affichage
            if (!empty($createdIds)) {
                $session = Yii::$app->session;
                $chains  = $session->get('reservationChains', []);
                $userId  = (int)Yii::$app->user->id;
                if (!isset($chains[$userId])) {
                    $chains[$userId] = [];
                }
                $chains[$userId][] = $createdIds;
                $session->set('reservationChains', $chains);
            }

            return [
                'success' => true,
                'message' => "Réservation enregistrée pour {$form->nbPlaces} place(s) sur le trajet complet (" . count($voyageIds) . " segment(s)).",
                'html'    => $this->renderProfilHtml(),
            ];
        }

        $voyage = Voyage::find()
            ->with(['reservations', 'trajet0'])
            ->where(['id' => $form->voyageId])
            ->one();

        if ($voyage === null) {
            return [
                'success' => false,
                'message' => 'Voyage introuvable.',
                'html'    => null,
            ];
        }

        $placesRestantes = $voyage->getPlacesRestantes();

        if ($form->nbPlaces > $placesRestantes) {
            return [
                'success' => false,
                'message' => "Pas assez de places restantes (il reste {$placesRestantes} place(s)).",
                'html'    => null,
            ];
        }

        $reservation = new Reservation();
        $reservation->voyage      = $voyage->id;
        $reservation->voyageur    = Yii::$app->user->id;
        $reservation->nbplaceresa = $form->nbPlaces;

        if (!$reservation->save()) {
            $message = implode(' ', $reservation->getFirstErrors());
            return [
                'success' => false,
                'message' => $message !== '' ? $message : 'Enregistrement impossible.',
                'html'    => null,
            ];
        }

        return [
            'success' => true,
            'message' => "Réservation enregistrée pour {$form->nbPlaces} place(s) sur le voyage #{$voyage->id}.",
            'html'    => $this->renderProfilHtml(),
        ];
    }

    /**
     * Étape 5D : Proposer un voyage via AJAX
     * - Vérifie que l'utilisateur est connecté et possède un permis
     * - Valide/insère trajet et voyage puis renvoie le profil à jour
     */
    public function actionProposerVoyageAjax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        // CSRF déjà neutralisé dans beforeAction pour les AJAX

        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Connectez-vous pour proposer un voyage.',
                'html'    => null,
            ];
        }

        $user = Yii::$app->user->identity;
        if (empty($user->permis)) {
            return [
                'success' => false,
                'message' => 'Vous devez renseigner un numéro de permis pour proposer un voyage.',
                'html'    => null,
            ];
        }

        $form = new VoyageForm();
        $form->load(Yii::$app->request->post(), '');

        if (!$form->validate()) {
            return [
                'success' => false,
                'message' => implode(' ', $form->getFirstErrors()),
                'html'    => null,
            ];
        }

        $voyage = $form->saveVoyage((int)Yii::$app->user->id);

        if ($voyage === null) {
            return [
                'success' => false,
                'message' => implode(' ', $form->getFirstErrors()) ?: 'Création du voyage impossible.',
                'html'    => null,
            ];
        }

        return [
            'success' => true,
            'message' => "Voyage #{$voyage->id} créé entre {$voyage->trajet0->depart} et {$voyage->trajet0->arrivee}.",
            'html'    => $this->renderProfilHtml(),
        ];
    }

    /**
     * Recharge le profil en AJAX (section recap)
     */
    public function actionProfilAjax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        // CSRF déjà neutralisé dans beforeAction pour les AJAX

        // Indique si l'utilisateur est connecté et renvoie la vue profil correspondante
        $isConnected = !Yii::$app->user->isGuest;

        return [
            'success' => $isConnected,
            'message' => $isConnected ? 'Profil mis à jour.' : 'Non connecté.',
            'html'    => $this->renderProfilHtml(),
        ];
    }

    /**
     * Déconnexion via AJAX
     */
    public function actionDeconnexionAjax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        Yii::$app->user->logout(true); // détruit la session pour forcer la déconnexion

        return [
            'success' => true,
            'message' => 'Déconnexion effectuée.',
            'html'    => $this->renderProfilHtml(),
        ];
    }

    /**
     * Gestion des erreurs
     */
    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;

        if ($exception === null) {
            $exception = new \yii\web\NotFoundHttpException('Page introuvable.');
        }

        // On délègue à la vue error.php en lui passant l'exception courante
        return $this->render('error', [
            'exception' => $exception,
        ]);
    }

    /**
     * Reconstruit la section profil (HTML) selon l'état de connexion.
     */
    private function renderProfilHtml(): string
    {
        if (Yii::$app->user->isGuest) {
            // Visiteur anonyme : on renvoie un profil vide
            return $this->renderPartial('_profil', [
                'user'          => null,
                'reservations'  => [],
                'voyages'       => [],
            ]);
        }

        $user = Yii::$app->user->identity;

        $reservations = Reservation::find()
            ->where(['voyageur' => $user->id])
            ->with(['voyage.trajet0', 'voyage.conducteur'])
            ->orderBy(['id' => SORT_DESC]) // dernières réservations en premier
            ->all();

        [$reservationsDirect, $reservationsCorresp] = $this->splitReservations($reservations);

        $voyages = Voyage::find()
            ->where(['conducteur' => $user->id])
            ->with(['trajet0', 'reservations'])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        // Rendu partiel injecté en AJAX côté front (profil.js)
        return $this->renderPartial('_profil', [
            'user'                 => $user,
            'reservationsDirect'   => $reservationsDirect,
            'reservationsCorresp'  => $reservationsCorresp,
            'voyages'              => $voyages,
        ]);
    }

    /**
     * Sépare les réservations en directes et correspondances (chaîne de segments)
     * - Utilise la session pour reconstituer l'ordre choisi par l'utilisateur
     * - Sinon, essaie de chaîner les segments par ville et chronologie
     */
    private function splitReservations(array $reservations): array
    {
        $used = [];
        $direct = [];
        $corresp = [];

        // Index par id de réservation pour exploiter les chaînes mémorisées en session
        $byId = [];
        $idToIndex = [];
        foreach ($reservations as $index => $res) {
            if (!isset($res->id)) {
                continue;
            }
            $byId[(int)$res->id] = $res;
            $idToIndex[(int)$res->id] = $index;
        }

        // Regroupe d'abord selon ce que l'utilisateur a réellement réservé (chaînes stockées)
        $sessionChains = Yii::$app->session->get('reservationChains', []);
        $userId = Yii::$app->user->id ?? null;
        if ($userId !== null && isset($sessionChains[$userId])) {
            foreach ($sessionChains[$userId] as $chainIds) {
                $group = [];
                foreach ((array)$chainIds as $rid) {
                    $rid = (int)$rid;
                    if (isset($byId[$rid])) {
                        $group[] = $byId[$rid];
                        $used[$idToIndex[$rid]] = true;
                    }
                }
                if (count($group) > 1) {
                    $corresp[] = $group;
                } elseif (count($group) === 1) {
                    $direct[] = $group[0];
                }
            }
        }

        foreach ($reservations as $index => $res) {
            $voyageRes = $res->voyage0;
            if ($voyageRes === null || $voyageRes->trajet0 === null) {
                continue;
            }
            if (isset($used[$index])) {
                continue;
            }

            $chain = [$res];
            $used[$index] = true;

            $current = $res;
            while (true) {
                $nextIndex = null;
                foreach ($reservations as $j => $candidate) {
                    if (isset($used[$j])) {
                        continue;
                    }
                    $voyageCand = $candidate->voyage0;
                    if ($voyageCand === null || $voyageCand->trajet0 === null) {
                        continue;
                    }
                    $prevTrajet = $current->voyage0->trajet0;
                    $nextTrajet = $voyageCand->trajet0;
                    if ($prevTrajet->arrivee === $nextTrajet->depart &&
                        $this->toMinutes($voyageCand->heuredepart) > $this->toMinutes($current->voyage0->heuredepart)) {
                        $nextIndex = $j;
                        break;
                    }
                }
                if ($nextIndex === null) {
                    break;
                }
                $chain[] = $reservations[$nextIndex];
                $used[$nextIndex] = true;
                $current = $reservations[$nextIndex];
            }

            if (count($chain) > 1) {
                $corresp[] = $chain;
            } else {
                $direct[] = $chain[0];
            }
        }

        return [$direct, $corresp];
    }

    /**
     * Recherche des trajets (directs ou avec correspondances jusqu'à 2) pour nbPers voyageurs.
     * Construit toutes les combinaisons de voyages compatibles et les trie par nombre d'arrêts puis coût.
     */
    private function findVoyagesWithCorrespondance(string $depart, string $arrivee, int $nbPers, bool $allowCorresp = true): array
    {
        // On ignore les trajets bouclés (départ=arrivée) pour éviter des segments absurdes
        $trajets = Trajet::find()
            ->where(['<>', 'depart', 'arrivee'])
            ->all();

        // Index par ville de départ
        $fromIndex = [];
        foreach ($trajets as $t) {
            $fromIndex[$t->depart][] = $t;
        }

        $paths = [];

        // Direct (on garde même si plus de places restantes, tant que la capacité le permet)
        if (isset($fromIndex[$depart])) {
            foreach ($fromIndex[$depart] as $t1) {
                if ($t1->arrivee === $arrivee) {
                    $paths[] = [$t1];
                }
            }
        }

        // 1 correspondance (2 trajets) — uniquement si chaque segment est disponible pour nbPers
        if ($allowCorresp && isset($fromIndex[$depart])) {
            foreach ($fromIndex[$depart] as $t1) {
                $mid1 = $t1->arrivee;
                if ($mid1 === $depart || $mid1 === $arrivee) {
                    continue;
                }
                if (!isset($fromIndex[$mid1])) {
                    continue;
                }
                foreach ($fromIndex[$mid1] as $t2) {
                    if ($t2->arrivee === $arrivee && $mid1 !== $arrivee && $mid1 !== $depart) {
                        $paths[] = [$t1, $t2];
                    }
                }
            }
        }

        // 2 correspondances (3 trajets max)
        if ($allowCorresp && isset($fromIndex[$depart])) {
            foreach ($fromIndex[$depart] as $t1) {
                $mid1 = $t1->arrivee;
                if ($mid1 === $depart || $mid1 === $arrivee) {
                    continue;
                }
                if (!isset($fromIndex[$mid1])) {
                    continue;
                }
                foreach ($fromIndex[$mid1] as $t2) {
                    $mid2 = $t2->arrivee;
                    if ($mid2 === $depart || $mid2 === $mid1 || $mid2 === $arrivee) {
                        continue;
                    }
                    if (!isset($fromIndex[$mid2])) {
                        continue;
                    }
                    foreach ($fromIndex[$mid2] as $t3) {
                        if ($t3->arrivee === $arrivee && $mid2 !== $arrivee) {
                            $paths[] = [$t1, $t2, $t3];
                        }
                    }
                }
            }
        }

        $results = [];

        foreach ($paths as $trajetPath) {
            // Pour chaque chemin, on construit toutes les combinaisons de voyages disponibles
            $combinations = [[]];
            foreach ($trajetPath as $trajet) {
                $isDirectPath = count($trajetPath) === 1;
                $avail = $isDirectPath
                    ? $this->getVoyagesCapacitePourTrajet($trajet, $nbPers) // direct : on garde même sans places restantes
                    : $this->getVoyagesDisponiblesPourTrajet($trajet, $nbPers); // correspondances : dispo requise
                if (empty($avail)) {
                    $combinations = [];
                    break;
                }
                $next = [];
                foreach ($combinations as $combo) {
                    foreach ($avail as $voyage) {
                        if (!$this->isChronoCompatible($combo, $voyage)) {
                            continue;
                        }
                        $next[] = array_merge($combo, [[$trajet, $voyage]]);
                    }
                }
                $combinations = $next;
            }

            foreach ($combinations as $combo) {
                $legs = [];
                $totalCoutParPersonne = 0;
                $hasFull = false;

                foreach ($combo as [$trajet, $voyage]) {
                    $leg = $this->buildVoyageLeg($voyage, $trajet, $nbPers);
                    $legs[] = $leg;
                    $totalCoutParPersonne += $leg['coutParPersonne'];
                }

                $results[] = [
                    'type'                  => count($legs) === 1 ? 'direct' : 'correspondance',
                    'stops'                 => count($legs) - 1,
                    'legs'                  => $legs,
                    'totalCoutParPersonne'  => $totalCoutParPersonne,
                    'totalCout'             => $totalCoutParPersonne * $nbPers,
                    'completPourNb'         => $hasFull,
                ];
            }
        }

        // Tri : moins de correspondances puis coût
        usort($results, function ($a, $b) {
            if ($a['stops'] === $b['stops']) {
                return $a['totalCoutParPersonne'] <=> $b['totalCoutParPersonne'];
            }
            return $a['stops'] <=> $b['stops'];
        });

        return $results;
    }

    /**
     * Retourne les voyages réellement disponibles pour un trajet donné et nbPers (places restantes suffisantes).
     * Utilisé pour les correspondances : chaque segment doit être réellement réservable.
     */
    private function getVoyagesDisponiblesPourTrajet(Trajet $trajet, int $nbPers): array
    {
        $voyages = $trajet->getVoyagesByTrajetId($trajet->id);

        return array_values(array_filter($voyages, function (Voyage $voyage) use ($nbPers) {
            $placesRestantes = $voyage->getPlacesRestantes();
            $capacityMax     = (int)$voyage->nbplacedispo;
            // On conserve uniquement les trajets capables d'accueillir la demande
            return ($nbPers <= $capacityMax) && ($placesRestantes >= $nbPers);
        }));
    }

    /**
     * Retourne les voyages dont la capacité max suffit (pour afficher les directs même s'ils sont complets).
     * Utilisé pour les trajets directs : on affiche même les trajets complets à titre informatif.
     */
    private function getVoyagesCapacitePourTrajet(Trajet $trajet, int $nbPers): array
    {
        $voyages = $trajet->getVoyagesByTrajetId($trajet->id);

        return array_values(array_filter($voyages, function (Voyage $voyage) use ($nbPers) {
            $capacityMax = (int)$voyage->nbplacedispo;
            return $nbPers <= $capacityMax;
        }));
    }

    /**
     * Vérifie que l'heure de départ du voyage courant est compatible avec le précédent
     * (on impose un ordre croissant des heures de départ entre segments).
     */
    private function isChronoCompatible(array $combo, Voyage $voyage): bool
    {
        if (empty($combo)) {
            return true;
        }

        // Dernier segment sélectionné
        $lastLeg    = $combo[count($combo) - 1];
        /** @var Trajet|null $lastTrajet */
        $lastTrajet = $lastLeg[0] ?? null;
        /** @var Voyage|null $lastVoyage */
        $lastVoyage = $lastLeg[1] ?? null;

        if ($lastTrajet === null || $lastVoyage === null) {
            return false;
        }

        $departPrev   = $this->toMinutes($lastVoyage->heuredepart);
        $arriveePrev  = $departPrev + (int)$lastTrajet->distance; // durée = distance (km) en minutes
        $departNext   = $this->toMinutes($voyage->heuredepart);

        // On impose un départ strictement après l'arrivée du segment précédent (pas de wrap 24h)
        return $departNext > $arriveePrev;
    }

    /**
     * Convertit un horaire HHmm en minutes.
     */
    private function toMinutes($heure): int
    {
        if ($heure === null || $heure === '') {
            return 0;
        }
        $str = trim((string)$heure);
        // Si l'heure est fournie sur 1 ou 2 chiffres, on considère HH:00
        if (strlen($str) <= 2) {
            return ((int)$str) * 60;
        }
        // Sinon format HHMM : on prend les deux derniers pour les minutes
        $h = (int)substr($str, 0, -2);
        $m = (int)substr($str, -2);
        // On corrige si minutes >= 60 en les ajoutant aux heures
        if ($m >= 60) {
            $h += (int)floor($m / 60);
            $m = $m % 60;
        }
        return $h * 60 + $m;
    }

    /**
     * Construit les infos d'un segment de voyage pour l'affichage.
     */
    private function buildVoyageLeg(Voyage $voyage, Trajet $trajet, int $nbPers): array
    {
        $placesReservees = $voyage->getPlacesReservees();
        $placesRestantes = $voyage->getPlacesRestantes();
        $capacityMax     = (int)$voyage->nbplacedispo;
        $overCapacity    = ($nbPers > $capacityMax);
        $completPourNb   = ($placesRestantes < $nbPers) || $overCapacity;

        $coutParPersonne = $trajet->distance * $voyage->tarif;
        $coutTotal       = $coutParPersonne * $nbPers;

        $departMinutes  = $this->toMinutes($voyage->heuredepart);
        $arriveeMinutes = $departMinutes + (int)$trajet->distance; // durée = distance en minutes
        $heureArrivee   = $this->formatTimeFromMinutes($arriveeMinutes);

        return [
            'voyage'          => $voyage,
            'trajet'          => $trajet,
            'placesReservees' => $placesReservees,
            'placesRestantes' => $placesRestantes,
            'completPourNb'   => $completPourNb,
            'overCapacity'    => $overCapacity,
            'coutParPersonne' => $coutParPersonne,
            'coutTotal'       => $coutTotal,
            'arriveeMinutes'  => $arriveeMinutes,
            'heureArrivee'    => $heureArrivee,
        ];
    }

    /**
     * Formate un horaire en minutes en HHhMM, avec indication de jour si dépasse 24h.
     */
    private function formatTimeFromMinutes(int $minutes): string
    {
        $days = intdiv($minutes, 1440);
        $remain = $minutes % 1440;
        $h = (int)floor($remain / 60);
        $m = $remain % 60;
        $base = str_pad((string)$h, 2, '0', STR_PAD_LEFT) . 'h' . str_pad((string)$m, 2, '0', STR_PAD_LEFT);
        return $days > 0 ? $base . ' (+' . $days . 'j)' : $base;
    }

}
