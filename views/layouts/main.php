<?php
use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);
$this->registerCsrfMetaTags();
// Layout principal : la page charge les différentes sections en one-page avec navigation en haut
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title ?: 'CERICar') ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="#section-recherche">CERICar</a>
        <nav class="nav-links">
            <a class="nav-link nav-switch" data-section="section-recherche" href="#">Recherche</a>
            <a class="nav-link nav-switch" data-section="section-inscription" href="#">Inscription</a>
            <a class="nav-link nav-switch" data-section="section-connexion" href="#">Connexion</a>
            <a class="nav-link nav-switch" data-section="section-profil" href="#">Profil</a>
            <a class="nav-link nav-switch" data-section="section-proposer" href="#">Proposer</a>
        </nav>
    </div>
</header>

<main class="page-container">
    <div id="notification" class="notice hidden"></div>
    <?= $content ?>
</main>

<footer class="page-footer">
    &copy; CERICar <?= date('Y') ?>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
