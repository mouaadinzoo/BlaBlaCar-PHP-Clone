<?php

namespace app\models;

use yii\base\Model;

/**
 * Formulaire d'inscription pour créer un nouvel internaute via AJAX.
 */
class SignupForm extends Model
{
    public $pseudo;
    public $pass;
    public $nom;
    public $prenom;
    public $mail;
    public $photo;
    public $permis;

    /**
     * Règles de validation (simples) pour les champs d'inscription.
     */
    public function rules()
    {
        return [
            [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'required'],
            [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'string', 'max' => 45],
            ['mail', 'email'],
            ['photo', 'string', 'max' => 200],
            ['permis', 'integer'],
        ];
    }

    /**
     * Crée l'utilisateur si les données sont valides et retourne l'instance persistée.
     */
    public function createInternaute(): ?Internaute
    {
        if (!$this->validate()) {
            return null;
        }

        $internaute = new Internaute();
        $internaute->pseudo = trim($this->pseudo);
        $internaute->pass   = Internaute::hashPassword((string) $this->pass);
        $internaute->nom    = trim($this->nom);
        $internaute->prenom = trim($this->prenom);
        $internaute->mail   = trim($this->mail);

        $defaultPhoto = 'https://www.europe-escapade.com/img/articles/13baf0dc6fd2e29bc5a46162403ee6812bbacf01.jpeg';
        $internaute->photo  = trim((string)$this->photo) !== '' ? trim($this->photo) : $defaultPhoto;

        if ($this->permis !== null && $this->permis !== '') {
            $internaute->permis = (int)$this->permis;
        }

        if ($internaute->save()) {
            return $internaute;
        }

        $this->addErrors($internaute->getErrors());
        return null;
    }
}
