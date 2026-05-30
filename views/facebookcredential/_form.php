<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Facebookcredential $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="facebookcredential-form p-4 bg-card-dark rounded-4 border border-secondary-custom text-white shadow">

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'labelOptions' => ['class' => 'form-label text-light-custom fw-semibold small mb-2'],
            'errorOptions' => ['class' => 'invalid-feedback text-danger small mt-1'],
        ],
    ]); ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'account_name')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej: Perfil Personal, Business, etc.',
                'class' => 'form-control form-control-custom text-white'
            ])->label('Nombre de la Cuenta') ?>
        </div>

        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'username')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej: lsmith@example.com o usuario_fb',
                'class' => 'form-control form-control-custom text-white'
            ])->label('Correo o Usuario') ?>
        </div>
    </div>

    <div class="mb-4 position-relative">
        <?= $form->field($model, 'password')->passwordInput([
            'maxlength' => true,
            'placeholder' => 'Ingrese la contraseña segura...',
            'class' => 'form-control form-control-custom text-white'
        ])->label('Contraseña') ?>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 flex-wrap gap-3">
        <div class="text-emerald small d-flex align-items-center gap-2">
            <span class="dot-emerald"></span> Bóveda segura (Cifrado AES-256 activo)
        </div>
        
        <?= Html::submitButton('<i class="bi bi-save me-2"></i> Guardar Credencial', [
            'class' => 'btn btn-submit-gradient text-white px-4 py-2 fw-semibold rounded-3 border-0 shadow'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>