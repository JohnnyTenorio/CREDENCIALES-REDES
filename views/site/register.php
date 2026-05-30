<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\RegisterForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Crear Cuenta';

// Reutilizamos los estilos del login si son compartidos
$this->registerCssFile('@web/css/login.css', ['depends' => [\app\assets\AppAsset::class]]);
?>

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="login-brand-icon"></div>

        <h3 class="text-center text-white fw-bold mb-1">Registro SecureConnect</h3>
        <p class="text-center text-muted-custom mb-4">Crea una credencial de acceso autorizada</p>

        <?php $form = ActiveForm::begin([
            'id' => 'register-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'invalid-feedback d-block'],
            ],
        ]); ?>

        <?= $form->field($model, 'username')->textInput([
            'autofocus' => true, 
            'placeholder' => 'Usuario o correo electrónico'
        ])->label('Usuario o Correo') ?>

        <div class="mb-3 position-relative">
            <?= $form->field($model, 'password')->passwordInput([
                'id' => 'reg-password',
                'placeholder' => 'Contraseña'
            ])->label('Contraseña') ?>
            
            <div class="progress mt-2" style="height: 6px; background-color: rgba(255,255,255,0.1);">
                <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
            </div>
            <small id="password-strength-text" class="text-muted small mt-1 d-block"></small>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'password_repeat')->passwordInput([
                'id' => 'reg-password-repeat',
                'placeholder' => 'Confirmar contraseña'
            ])->label('Confirmar Contraseña') ?>
            <small id="password-match-text" class="small mt-1 d-block"></small>
        </div>

        <?= $form->field($model, 'agreeTerms')->checkbox([
            'template' => "<div class=\"form-check text-start my-3\">{input} {label}</div>\n{error}",
            'labelOptions' => ['class' => 'form-check-label text-light opacity-75 small'],
            'required' => true
        ])->label('Acepto los términos y condiciones de uso.') ?>

        <div class="form-group mb-4">
            <?= Html::submitButton('Registrarse', ['class' => 'btn btn-login-submit w-100', 'name' => 'register-button']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="text-center border-top border-secondary pt-3 mt-2">
            <p class="mb-0 text-muted-custom small">
                ¿Ya tienes una cuenta? <?= Html::a('Inicia sesión aquí', ['site/login'], ['class' => 'text-info text-decoration-none fw-bold']) ?>
            </p>
        </div>

    </div>
</div>

<?php
// Script JavaScript para calcular la robustez de la contraseña dinámicamente
$js = <<<JS
document.getElementById('reg-password').addEventListener('input', function() {
    let val = this.value;
    let score = 0;
    if(!val) score = 0;
    else {
        if(val.length >= 6) score++;
        if(val.length >= 10) score++;
        if(/[A-Z]/.test(val)) score++;
        if(/[0-9]/.test(val)) score++;
        if(/[^A-Za-z0-9]/.test(val)) score++;
    }

    let bar = document.getElementById('password-strength-bar');
    let text = document.getElementById('password-strength-text');
    
    if(score === 0) {
        bar.style.width = '0%';
        text.innerText = '';
    } else if(score <= 2) {
        bar.style.width = '33%';
        bar.className = 'progress-bar bg-danger';
        text.innerText = 'Seguridad: Baja';
        text.className = 'text-danger small mt-1 d-block';
    } else if(score <= 4) {
        bar.style.width = '66%';
        bar.className = 'progress-bar bg-warning';
        text.innerText = 'Seguridad: Media';
        text.className = 'text-warning small mt-1 d-block';
    } else {
        bar.style.width = '100%';
        bar.className = 'progress-bar bg-success';
        text.innerText = 'Seguridad: Alta ¡Excelente!';
        text.className = 'text-success small mt-1 d-block';
    }
});

// Validación en tiempo real para verificar que ambas coincidan
function verificarCoincidencia() {
    let p1 = document.getElementById('reg-password').value;
    let p2 = document.getElementById('reg-password-repeat').value;
    let matchText = document.getElementById('password-match-text');
    
    if(!p2) {
        matchText.innerText = '';
        return;
    }
    if(p1 === p2) {
        matchText.innerText = 'Las contraseñas coinciden';
        matchText.className = 'text-success small mt-1 d-block';
    } else {
        matchText.innerText = 'Las contraseñas no coinciden';
        matchText.className = 'text-danger small mt-1 d-block';
    }
}

document.getElementById('reg-password').addEventListener('input', verificarCoincidencia);
document.getElementById('reg-password-repeat').addEventListener('input', verificarCoincidencia);
JS;
$this->registerJs($js);
?>