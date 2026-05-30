<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Modificar Usuario: ' . $model->username;
?>
<div class="user-update container d-flex flex-column align-items-center justify-content-center my-auto" style="min-height: calc(100vh - 160px); padding-top: 4rem; padding-bottom: 2rem;">

    <div class="w-100" style="max-width: 850px;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 ps-1">
            <div class="text-start">
                <div class="text-uppercase small tracking-wider text-info mb-1" style="letter-spacing: 1px;">
                    <?= Html::a('Gestión de Usuarios', ['index'], ['class' => 'text-info text-decoration-none opacity-75']) ?> 
                    <span class="text-muted mx-1">/</span> 
                    <span class="text-white opacity-50">Actualizar</span>
                </div>
                <h1 class="text-white fw-bold h3 mb-1"><?= Html::encode($this->title) ?></h1>
                <p class="text-light-custom small opacity-75 m-0">Edite los campos requeridos. Dejar la contraseña en blanco no alterará la clave actual.</p>
            </div>
            <div>
                <?= Html::a('
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-2" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg> Cancelar y Volver', 
                    ['index'], 
                    [
                        'class' => 'btn btn-outline-secondary btn-sm text-white px-3 py-2 fw-semibold border-secondary border-opacity-50',
                        'style' => 'border-radius: 8px; background: rgba(255,255,255,0.02); backdrop-filter: blur(4px);'
                    ]
                ) ?>
            </div>
        </div>

        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>