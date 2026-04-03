<?php
use yii\helpers\Html;

/** @var string $message */
/** @var array $options */

$this->title = 'Ma Page';
?>
<?php // Exemple de page perso affichant un message et une liste d'options ?>
<div class="site-mapage">
    <h1><?= Html::encode($message) ?></h1>

    <div>
        <label>Choisir une option :</label>
        <?= Html::dropDownList('liste', null, $options, ['prompt' => 'Sélectionnez...']) ?>
    </div>
</div>
