<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Exemple de table utilisateur personnalisée (my_users_2500203).
 */
class MyUsers extends ActiveRecord
{
    public static function tableName()
    {
        // ✅ ta table personnelle avec les bons droits
        return 'my_users_2500203';
    }

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            [['username', 'password'], 'string', 'max' => 255],
        ];
    }
}
