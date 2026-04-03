<?php
use yii\helpers\Html;
?>

<?php // Affiche simplement le message issu du gestionnaire d'erreurs ?>
<h1>Une erreur est survenue</h1>

<p>
    <?= Html::encode($exception->getMessage()) ?>
</p>
