<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\Reservation;
use app\models\Internaute;

/**
 * Voyage publié par un conducteur (segment d'un trajet, horaire, capacité, tarif).
 */
class Voyage extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.voyage';
    }

    public static function getDb()
    {
        return Yii::$app->db;
    }

    public function getConducteur0()
    {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    // Alias sans suffixe pour correspondre aux appels "conducteur"
    public function getConducteur()
    {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    // Relation vers Trajet
    public function getTrajet0()
    {
        return $this->hasOne(Trajet::class, ['id' => 'trajet'])
                    ->from(['trajet' => 'fredouil.trajet']);
    }

    // Relation vers les réservations
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    public function getPlacesReservees(): int
    {
        $total = 0;

        foreach ($this->reservations as $reservation) {
            $total += (int)$reservation->nbplaceresa;
        }

        return $total;
    }

    public function getPlacesRestantes(): int
    {
        return max(0, (int)$this->nbplacedispo - $this->getPlacesReservees());
    }

    /**
     *  Récupère toutes les réservations pour un voyage donné par son id
     */
    public static function getReservationsByVoyageId($voyageId)
    {
        return Reservation::findAll(['voyage' => $voyageId]);
    }
}
