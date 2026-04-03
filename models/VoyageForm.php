<?php

namespace app\models;

use yii\base\Model;
use app\models\Trajet;
use app\models\Voyage;

/**
 * Formulaire métier pour publier un nouveau voyage (conducteur connecté).
 */
class VoyageForm extends Model
{
    public $depart;
    public $arrivee;
    public $distance;
    public $heuredepart;
    public $nbplacedispo;
    public $tarif;
    public $nbbagage;
    public $contraintes;
    public $idtypev;
    public $idmarquev;

    /**
     * Validation des informations saisies dans le formulaire proposer.
     */
    public function rules()
    {
        return [
            [['depart', 'arrivee', 'distance', 'heuredepart', 'nbplacedispo', 'tarif', 'nbbagage', 'idtypev', 'idmarquev'], 'required'],
            [['depart', 'arrivee'], 'string', 'max' => 25],
            [['contraintes'], 'string', 'max' => 500],
            [['distance'], 'integer', 'min' => 1],
            [['heuredepart'], 'integer', 'min' => 0, 'max' => 2359],
            [['nbplacedispo'], 'integer', 'min' => 1],
            [['nbbagage', 'idtypev', 'idmarquev'], 'integer', 'min' => 0],
            ['tarif', 'number', 'min' => 0.1, 'max' => 5],
        ];
    }

    /**
     * Valide les données, crée le trajet si nécessaire puis enregistre le voyage.
     */
    public function saveVoyage(int $conducteurId): ?Voyage
    {
        if (!$this->validate()) {
            return null;
        }

        $trajet = Trajet::getTrajet(trim($this->depart), trim($this->arrivee));

        if ($trajet === null) {
            $trajet = new Trajet();
            $trajet->depart   = trim($this->depart);
            $trajet->arrivee  = trim($this->arrivee);
            $trajet->distance = (int)$this->distance;

            if (!$trajet->save()) {
                $this->addErrors($trajet->getErrors());
                return null;
            }
        }

        $voyage = new Voyage();
        $voyage->conducteur   = $conducteurId;
        $voyage->trajet       = $trajet->id;
        $voyage->idtypev      = (int)$this->idtypev;
        $voyage->idmarquev    = (int)$this->idmarquev;
        $voyage->tarif        = (float)$this->tarif;
        $voyage->nbplacedispo = (int)$this->nbplacedispo;
        $voyage->nbbagage     = (int)$this->nbbagage;
        $voyage->heuredepart  = (int)$this->heuredepart;
        $voyage->contraintes  = trim((string)$this->contraintes);

        if ($voyage->save()) {
            return $voyage;
        }

        $this->addErrors($voyage->getErrors());
        return null;
    }
}
