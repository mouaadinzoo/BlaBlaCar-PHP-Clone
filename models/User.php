<?php
namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * Implémentation IdentityInterface basée sur la table my_users_2500203 (exemple).
 */
class User extends \yii\base\BaseObject implements IdentityInterface
{
    public $id;
    public $username;
    public $password;

    public static function findIdentity($id)
    {
        $record = MyUsers::findOne($id);
        return $record ? new static($record->attributes) : null;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        $record = MyUsers::findOne(['username' => $username]);
        return $record ? new static($record->attributes) : null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return true;
    }

    public function validatePassword($password)
    {
        return $this->password === $password;
    }
}
