<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Réservation d'un voyage par un internaute (nb de places).
 */
class Reservation extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.reservation';
    }

    public function getVoyage0()
    {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    public function getVoyage()
    {
        return $this->getVoyage0();
    }

    public function getInternaute()
    {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }

    // 🔹 Récupère toutes les réservations d’un voyage
    public static function getReservationsByVoyageId($voyageId)
    {
        return self::findAll(['voyage' => $voyageId]);
    }
}
