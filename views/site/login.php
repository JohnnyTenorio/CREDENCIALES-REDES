<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Iniciar Sesion';

// Registramos el archivo CSS exclusivo para el Login
$this->registerCssFile('@web/css/login.css', ['depends' => [\app\assets\AppAsset::class]]);
?>

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="login-brand-icon"></div>

        <h3 class="text-center text-white fw-bold mb-1">SecureConnect Access</h3>
        <p class="text-center text-muted-custom mb-4">Acceso seguro para personal autorizado</p>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'invalid-feedback d-block'],
            ],
        ]); ?>

        <?= $form->field($model, 'username')->textInput([
            'autofocus' => true, 
            'placeholder' => 'e.g. j.doe@enterprise.com'
        ])->label('Username') ?>

        <div class="position-relative">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0" for="loginform-password">Contraseña</label>
                <a href="#" class="forgot-password-link">¿Olvidaste tu contraseña?</a>
            </div>
            <?= $form->field($model, 'password', [
                'template' => "{input}\n{error}" // Quitamos el label por defecto de Yii2 ya que lo renderizamos arriba
            ])->passwordInput(['placeholder' => '••••••••']) ?>
        </div>

        <?= $form->field($model, 'rememberMe')->checkbox([
            'template' => "<div class=\"form-check text-start my-3\">{input} {label}</div>\n{error}",
            'labelOptions' => ['class' => 'form-check-label text-light opacity-75 small']
        ])->label('Acuérdate de mí') ?>

        <div class="form-group mb-4">
            <?= Html::submitButton('Login', ['class' => 'btn btn-login-submit w-100', 'name' => 'login-button']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="text-center my-3">
                    <p class="mb-0 text-light opacity-75 small">
                        ¿No tienes cuenta? <?= Html::a('Regístrate aquí', ['site/register'], ['class' => 'text-info text-decoration-none fw-bold']) ?>
                    </p>
        </div>
        <div class="text-center border-top border-secondary pt-3 mt-2">
            <p class="mb-0 text-muted-custom small" style="letter-spacing: 0.3px;">
                Sistema interno. El uso de este recurso está sujeto a monitorización.
            </p>
        </div>

    </div>
</div>