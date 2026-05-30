<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\bootstrap5\ActiveForm $form */

// Definimos dinámicamente las configuraciones de la contraseña según el escenario
$passwordPlaceholder = $model->isNewRecord 
    ? 'Ingrese la nueva contraseña de acceso (ej: ••••••••)' 
    : 'Dejar en blanco para mantener la contraseña actual o escribir una nueva...';

$buttonText = $model->isNewRecord 
    ? '<i class="bi bi-person-plus me-2"></i> Crear Usuario' 
    : '<i class="bi bi-save me-2"></i> Modificar Usuario';
?>

<div class="user-form p-4 bg-card-dark rounded-4 border border-secondary-custom text-white shadow-lg m-0 w-100">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'], // REQUERIDO para permitir subir archivos/imágenes
        'fieldConfig' => [
            'labelOptions' => ['class' => 'form-label text-light-custom fw-semibold small mb-2'],
            'errorOptions' => ['class' => 'invalid-feedback text-danger small mt-1'],
        ],
    ]); ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'username')->textInput([
                'maxlength' => true, 
                'placeholder' => 'Ej: jsmith',
                'class' => 'form-control form-control-custom text-white'
            ])->label('Nombre de Usuario') ?>
        </div>
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'email')->textInput([
                'maxlength' => true, 
                'placeholder' => 'Ej: admin@secureconnect.local',
                'class' => 'form-control form-control-custom text-white'
            ])->label('Correo Electrónico') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4 position-relative">
            <?= $form->field($model, 'password_hash')->passwordInput([
                'maxlength' => true, 
                'value' => '', 
                'placeholder' => $passwordPlaceholder,
                'class' => 'form-control form-control-custom text-white'
            ])->label('Contraseña') ?>
        </div>
        
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'imageFile')->fileInput([
                'class' => 'form-control form-control-custom text-white'
            ])->label('Foto de Perfil') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'role')->dropDownList([
                'Usuario' => 'Usuario',
                'Admin' => 'Administrador del Sistema'
            ], ['class' => 'form-select form-select-custom text-white border-secondary-custom']) ?>
        </div>
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'status')->dropDownList([
                10 => 'Activo',
                0 => 'Inactivo / Suspendido'
            ], ['class' => 'form-select form-select-custom text-white border-secondary-custom']) ?>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 flex-wrap gap-3">
        <div class="text-emerald small d-flex align-items-center gap-2">
            <span class="dot-emerald"></span> Cifrado de extremo a extremo activo
        </div>
        
        <?= Html::submitButton($buttonText, [
            'class' => 'btn btn-submit-gradient text-white px-4 py-2 fw-semibold rounded-3 border-0 shadow'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>