<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Formulaire léger pour la connexion AJAX (pseudo + mot de passe).
 */
class ConnexionForm extends Model
{
    public $pseudo;
    public $pass;

    private ?Internaute $_user = null;

    /**
     * Validation des champs fournis par le client.
     */
    public function rules()
    {
        return [
            [['pseudo', 'pass'], 'required'],
            [['pseudo', 'pass'], 'string'],
            ['pass', 'validatePassword'],
        ];
    }

    /**
     * Vérifie le mot de passe en base pour l'utilisateur saisi.
     */
    public function validatePassword($attribute)
    {
        if ($this->hasErrors()) {
            return;
        }

        $user = $this->getInternaute();

        if (!$user || !$user->validatePassword($this->pass)) {
            $this->addError($attribute, 'Identifiants incorrects.');
        }
    }

    /**
     * Récupère (et met en cache) l'internaute correspondant au pseudo fourni.
     */
    public function getInternaute(): ?Internaute
    {
        if ($this->_user === null) {
            $this->_user = Internaute::findByPseudo((string)$this->pseudo);
        }

        return $this->_user;
    }

    /**
     * Connecte l'utilisateur si les identifiants sont valides.
     */
    public function login(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $user = $this->getInternaute();
        if ($user === null) {
            return false;
        }

        return Yii::$app->user->login($user, 0);
    }
}
