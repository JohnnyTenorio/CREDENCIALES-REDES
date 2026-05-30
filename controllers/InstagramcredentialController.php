<?php

namespace app\controllers;

use Yii; // <--- Importación limpia de la clase global Yii
use app\models\Instagramcredential;
use app\models\InstagramcredentialSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl; // <--- Importación requerida para el control de accesos

/**
 * InstagramcredentialController implements the CRUD actions for Instagramcredential model.
 */
class InstagramcredentialController extends Controller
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
                // CONTROL DE ACCESO ESTRICTO: Bloquea a administradores e invitados de la bóveda
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'view', 'create', 'update', 'delete'],
                            'roles' => ['@'], // Obligatorio haber iniciado sesión en la plataforma
                            'matchCallback' => function ($rule, $action) {
                                // Comprueba que el rol del usuario autenticado sea estrictamente 'Usuario'
                                return !Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'Usuario';
                            }
                        ],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists only the Instagramcredential models belonging to the logged-in user.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new InstagramcredentialSearch();
        
        // CORRECCIÓN DE SEGURIDAD: Forzamos que los queryParams incluyan el user_id del usuario logueado
        $queryParams = $this->request->queryParams;
        $queryParams['InstagramcredentialSearch']['user_id'] = Yii::$app->user->id;

        $dataProvider = $searchModel->search($queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Instagramcredential model.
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
     * Creates a new Instagramcredential model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Instagramcredential();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // ASIGNA AUTOMÁTICAMENTE EL ID DEL USUARIO LOGUEADO DESDE EL BACKEND
                $model->user_id = Yii::$app->user->id; 
                
                if ($model->save()) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Instagramcredential model.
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
     * Deletes an existing Instagramcredential model.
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
     * Finds the Instagramcredential model based on its primary key value and logged-in user.
     * CORRECCIÓN DE SEGURIDAD: Añadido 'user_id' => Yii::$app->user->id para evitar robo de información por URL.
     * * @param int $id ID
     * @return Instagramcredential the loaded model
     * @throws NotFoundHttpException if the model cannot be found or doesn't belong to the active user
     */
    protected function findModel($id)
    {
        if (($model = Instagramcredential::findOne(['id' => $id, 'user_id' => Yii::$app->user->id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La página solicitada no existe o no tiene permisos para verla.');
    }
}