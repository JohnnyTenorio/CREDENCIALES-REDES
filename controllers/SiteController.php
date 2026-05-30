<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\RegisterForm; 

class SiteController extends Controller
{
public function actionRegister()
    {
        $model = new RegisterForm();

        // Cargar los datos del formulario POST y validar
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Ejecutar el método de registro seguro
            if ($model->register()) {
                Yii::$app->session->setFlash('success', 'Registro completado de manera exitosa. Ahora puedes iniciar sesión.');
                return $this->redirect(['site/login']);
            } else {
                Yii::$app->session->setFlash('error', 'Ocurrió un error interno al guardar los datos en el servidor.');
            }
        }

        return $this->render('register', [
            'model' => $model,
        ]);
    }
    
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            // Si ya está logueado, redirigir según su rol
            if (Yii::$app->user->identity->role === 'Admin') {
                return $this->redirect(['site/admin-panel']);
            }
            return $this->redirect(['site/panel']);
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            // REDIRECCIÓN DINÁMICA POR ROL TRAS INICIAR SESIÓN
            if (Yii::$app->user->identity->role === 'Admin') {
                return $this->redirect(['site/admin-panel']);
            }
            return $this->redirect(['site/panel']);
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Dashboard exclusivo para el Administrador
     */
    public function actionAdminPanel()
    {
        // Control de seguridad manual
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        // Si no es Admin, denegar acceso y mandarlo al panel común
        if (Yii::$app->user->identity->role !== 'Admin') {
            return $this->redirect(['site/panel']);
        }

        return $this->render('admin_panel');
    }

    // 2. Crea esta nueva acción al final del controlador para renderizar la página vacía temporal
    public function actionPanel()
    {
        // Control de rutas manual: Si es un invitado anónimo, rebota al login
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        return $this->render('panel');
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
