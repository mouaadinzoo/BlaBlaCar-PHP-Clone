<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Type de véhicule (berline, utilitaire, etc.) stocké dans fredouil.typevehicule.
 */
class TypeVehicule extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.typevehicule';
    }

    public static function getDb()
    {
        return Yii::$app->db;
    }
}
#additional code can be added here if needed
