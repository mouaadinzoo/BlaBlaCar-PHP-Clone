<?php

namespace app\assets;

use yii\web\AssetBundle;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl  = '@web';

    public $css = [
        'css/site.css?v=6',
    ];

    public $js = [
        'js/app.js?v=1',
        'js/nav.js?v=1',
        'js/profil.js?v=1',
        'js/auth.js?v=1',
        'js/recherche.js?v=1',
        'js/reservation.js?v=1',
        'js/proposer.js?v=1',
    ];

    public $depends = [
        'yii\web\YiiAsset', // jQuery + yii.js
    ];
}
