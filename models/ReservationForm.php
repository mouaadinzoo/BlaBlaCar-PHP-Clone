<?php

namespace app\models;

use yii\base\Model;

/**
 * Formulaire de réservation (segment unique ou chaîne de correspondances).
 */
class ReservationForm extends Model
{
    public $voyageId;
    public $voyageIds = [];
    public $nbPlaces;

    /**
     * Règles pour contrôler les identifiants de voyage et le nombre de places.
     */
    public function rules()
    {
        return [
            [['nbPlaces'], 'required'],
            [['voyageId', 'nbPlaces'], 'integer', 'min' => 1],
            ['voyageIds', 'validateVoyageIds'],
        ];
    }

    /**
     * Vérifie que la liste des voyages correspondants est bien un tableau d'entiers.
     */
    public function validateVoyageIds($attribute)
    {
        if (empty($this->voyageIds)) {
            return;
        }
        if (!is_array($this->voyageIds)) {
            $this->addError($attribute, 'voyageIds doit être un tableau.');
            return;
        }
        foreach ($this->voyageIds as $id) {
            if (!is_numeric($id) || (int)$id <= 0) {
                $this->addError($attribute, 'voyageIds doit contenir des identifiants valides.');
                break;
            }
        }
    }
}
