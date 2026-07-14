<?php

declare(strict_types=1);

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;


$items = [

    [
        'label' => 'Dashboard',
        'url' => ['/penjual/dashboard'],
    ],

    [
        'label' => 'Produk Saya',
        'url' => ['/produk/index'],
    ],

    [
        'label' => 'Tambah Produk',
        'url' => ['/produk/create'],
    ],

    [
        'label' => 'Pesanan',
        'url' => ['/transaksi/index'],
    ],

    [
        'label' => 'Profil Toko',
        'url' => ['/penjual/profile'],
    ],

    [
        'label' => 'Logout (' .
            Html::encode(
                Yii::$app->user->identity?->username ?? ''
            )
            . ')',

        'url' => ['/site/logout'],

        'linkOptions' => [
            'data-method' => 'post',
        ],

        'visible' => !Yii::$app->user->isGuest,
    ],

];


?>


<header id="header">

<?php

NavBar::begin([

    'brandLabel' => '🛒 MarketKu Penjual',

    'brandUrl' => ['/penjual/dashboard'],

    'options' => [

        'class' => 
        'navbar-expand-md navbar-dark bg-primary fixed-top'

    ],

]);

?>


<?= Nav::widget([

    'options' => [
        'class' => 'navbar-nav me-auto'
    ],

    'items' => $items,

]);

?>


<?= Html::button(

    '&#127769;',

    [

        'id' => 'theme-toggle',

        'class' => 
        'btn btn-link nav-link fs-5',

        'aria-label' => 
        'Switch dark mode',

    ]

);

?>


<?php NavBar::end(); ?>


</header>