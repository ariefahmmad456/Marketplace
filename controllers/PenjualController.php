<?php

namespace app\controllers;

use Yii;
use app\models\Penjual;
use app\models\PenjualSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PenjualController implements the CRUD actions for Penjual model.
 */
class PenjualController extends Controller
{
    /**
     * @inheritDoc
     */
    
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Penjual models.
     *
     * @return string
     */
    public function actionIndex()
{
    // Hanya admin yang boleh masuk
    if(
        Yii::$app->user->isGuest ||
        Yii::$app->user->identity->role != 'admin'
    ){

        throw new \yii\web\ForbiddenHttpException(
            'Halaman ini hanya dapat diakses oleh Admin'
        );

    }


    // Menggunakan header admin
    $this->layout = 'admin';


    $searchModel = new PenjualSearch();

    $dataProvider = $searchModel->search(
        $this->request->queryParams
    );


    return $this->render('index', [

        'searchModel' => $searchModel,

        'dataProvider' => $dataProvider,

    ]);

}


  public function actionTokoSaya()
{

    // Hanya penjual yang boleh masuk
    if(
        Yii::$app->user->isGuest ||
        Yii::$app->user->identity->role != 'penjual'
    ){

        throw new \yii\web\ForbiddenHttpException(
            'Halaman ini hanya untuk Penjual'
        );

    }



    // Menggunakan header penjual
    $this->layout = 'penjual';



    // Ambil data user yang sedang login
    $id_user = Yii::$app->user->id;



    $model = Penjual::find()
        ->where([
            'id_user'=>$id_user
        ])
        ->one();



    return $this->render('dashboard', [

        'model'=>$model,

    ]);

}

    /**
     * Displays a single Penjual model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Penjual model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
    
    throw new \yii\web\ForbiddenHttpException(
        'Admin tidak dapat menambahkan data penjual.'
    );
    
    }

    /**
     * Updates an existing Penjual model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Penjual model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Penjual model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Penjual the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Penjual::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
