<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\Voyage;

/**
 * Représente un trajet (ville de départ/arrivée, distance) dans la base.
 */
class Trajet extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.trajet';
    }

    public static function getDb()
    {
        return Yii::$app->db;
    }

    public function attributes()
    {
        return [
            'id',
            'depart',
            'arrivee',
            'distance',
        ];
    }

    /**
     * Retourne tous les voyages correspondant à ce trajet
     */
    public function getVoyagesByTrajetId($trajetId)
    {
        return Voyage::find()
            ->where(['trajet' => $trajetId])
            ->with(['reservations'])
            ->all();
    }

    /**
     * Récupère un trajet à partir des villes de départ et d’arrivée
     */
    public static function getTrajet(string $depart, string $arrivee)
    {
        return self::findOne([
            'depart'  => $depart,
            'arrivee' => $arrivee,
        ]);
    }

    /**
     * Relation vers les voyages (ActiveRecord)
     */
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['trajet' => 'id']);
    }
}
