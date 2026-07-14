<?php

use app\models\Penjual;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PenjualSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
 
$this->title = 'Data Penjual';


?>


<div class="penjual-index">

    <h1><?= Html::encode($this->title) ?></h1>
 
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,

    'columns' => [

        ['class' => 'yii\grid\SerialColumn'],

        'id',
        'id_user',
        'username',
        'nama_toko',

        [
    'class' => 'yii\grid\ActionColumn',

    // Menampilkan tombol lihat dan hapus
    'template' => '{view} {delete}',

    'urlCreator' => function ($action, Penjual $model, $key, $index, $column) {

        return Url::toRoute([
            $action,
            'id' => $model->id
        ]);

    },

    'buttons' => [

        'view' => function ($url, $model) {

            return Html::a(
                '👁',
                $url,
                [
                    'title' => 'Lihat Data Penjual',
                    'class' => 'btn btn-sm btn-primary'
                ]
            );

        },


        'delete' => function ($url, $model) {

            return Html::a(
                '🗑',
                $url,
                [
                    'title' => 'Hapus Penjual',
                    'class' => 'btn btn-sm btn-danger',

                    'data' => [
                        'confirm' => 'Apakah Anda yakin ingin menghapus data penjual ini?',
                        'method' => 'post',
                    ],
                ]
            );

        },

    ],
],

    ],
]); ?>


</div>
