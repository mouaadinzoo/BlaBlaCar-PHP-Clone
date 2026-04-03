<?php
/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\models\TypeVehicule;
use app\models\MarqueVehicule;

$this->title = 'Recherche de voyage';

$baseUrl = Url::base(true);

$typeOptions   = ArrayHelper::map(TypeVehicule::find()->orderBy('id')->all(), 'id', 'typev');
$marqueOptions = ArrayHelper::map(MarqueVehicule::find()->orderBy('id')->all(), 'id', 'marquev');
?>

<?php // Vue principale : injecte chaque section de la page (SPA) et partage l'URL de base pour le JS ?>
<input type="hidden" id="app-base-url" value="<?= Html::encode($baseUrl) ?>">

<?= $this->render('_section_recherche', [
    'typeOptions'   => $typeOptions,
    'marqueOptions' => $marqueOptions,
]) ?>

<?= $this->render('_section_inscription') ?>

<?= $this->render('_section_connexion') ?>

<?= $this->render('_section_profil') ?>

<?= $this->render('_section_proposer', [
    'typeOptions'   => $typeOptions,
    'marqueOptions' => $marqueOptions,
]) ?>
