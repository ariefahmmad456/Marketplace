<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="mb-3">

<?= Html::a(
    'Dashboard Admin',
    ['/admin/index'],
    [
        'class'=>'btn btn-dark'
    ]
) ?>

</div>

<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [

        ['class' => 'yii\grid\SerialColumn'],

        'id_user',
        'username',
        'role',
        'foto',
        //'status',
        //'created_at',
        //'updated_at',

        [
            'class' => ActionColumn::className(),

            // hanya menampilkan tombol delete
            'template' => '{delete}',

            'buttons' => [

                'delete' => function ($url, $model, $key) {

                    return Html::a(
                        '<span class="glyphicon glyphicon-trash"></span>',
                        $url,
                        [
                            'title' => 'Delete',
                            'data-confirm' => 'Apakah Anda yakin ingin menghapus user ini?',
                            'data-method' => 'post',
                        ]
                    );

                },

            ],

            'urlCreator' => function ($action, User $model, $key, $index, $column) {

                return Url::toRoute([
                    $action,
                    'id_user' => $model->id_user
                ]);

            }

        ],
    ],
]); ?>


</div>
