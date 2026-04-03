<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Modèle représentant un utilisateur (conducteur ou voyageur) stocké en base.
 */
class Internaute extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    public function rules()
    {
        return [
            [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'required'],
            [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'string', 'max' => 45],
            [['photo'], 'string', 'max' => 200],
            [['mail'], 'email'],
            [['permis'], 'integer'],
            [['pseudo'], 'unique'],
        ];
    }

    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }

    //  Récupère un internaute par pseudo
    public static function getUserByIdentifiant($pseudo)
    {
        return self::findOne(['pseudo' => $pseudo]);
    }

    //  IdentityInterface pour gestion de session
    public static function findIdentity($id)
    {
        return self::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByPseudo(string $pseudo)
    {
        return self::findOne(['pseudo' => $pseudo]);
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
        $hashedInput = self::hashPassword($password);

        // Supporte les mots de passe déjà stockés en clair (anciens comptes) ou hachés (nouveaux comptes)
        if ($this->pass === $hashedInput) {
            return true;
        }

        return $this->pass === $password;
    }

    public static function hashPassword(string $pass): string
    {
        return sha1($pass);
    }
}
