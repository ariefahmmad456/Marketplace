<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
     [
        'label' => 'Home',
        'url' => ['/site/index'],
    ],

    [
        'label'=>'🏠 Dashboard',
        'url'=>['/admin/index']
    ],

    [
        'label'=>'👥 User',
        'items'=>[
            [
                'label'=>'Data User',
                'url'=>['/user/index']
            ],
            [
                'label'=>'Seller',
                'url'=>['/penjual/index']
            ],
        ]
    ],


    [
        'label'=>'📦 Produk',
        'url'=>['/produk/index']
    ],


    [
        'label'=>'🛒 Pesanan',
        'url'=>['/pesanan/index']
    ],


    [
        'label'=>'📊 Laporan',
        'url'=>['/laporan/index']
    ],


    [
        'label'=>'⚙️ Pengaturan',
        'url'=>['/setting/index']
    ],

];

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-link nav-link fs-5',
            'aria-label' => 'Switch to dark mode',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
