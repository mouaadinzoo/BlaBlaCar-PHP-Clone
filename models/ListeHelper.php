<?php
namespace app\models;

/**
 * Simple classe utilitaire pour fournir des options de liste statiques.
 */
class ListeHelper
{
    public $items = [];

    public function __construct()
    {
        $this->items = [
            ['id' => 1, 'label' => 'Option 1'],
            ['id' => 2, 'label' => 'Option 2'],
            ['id' => 3, 'label' => 'Option 3'],
            ['id' => 4, 'label' => 'Option 4'],
            ['id' => 5, 'label' => 'Option 5'],
        ];
    }
}
