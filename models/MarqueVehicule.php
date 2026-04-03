<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Marque de véhicule (table fredouil.marquevehicule).
 */
class MarqueVehicule extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.marquevehicule';
    }
}
