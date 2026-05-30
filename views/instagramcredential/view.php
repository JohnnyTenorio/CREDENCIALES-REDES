<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Instagramcredential $model */

$this->title = 'Credencial: ' . $model->account_name;
$this->params['breadcrumbs'][] = ['label' => 'Gestión de Credenciales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->account_name;
\yii\web\YiiAsset::register($this);
?>

<div class="instagramcredential-view container px-4 mt-5 pt-4 mb-5 pb-5 text-white animate__animated animate__fadeIn">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-uppercase tracking-wider text-info small fw-bold d-block mb-1" style="letter-spacing: 1px;">
                <i class="bi bi-shield-lock me-1"></i> CREDENTIAL SECURE VAULT
            </span>
            <h2 class="h4 text-white m-0 font-weight-normal">
                Detalles del Objeto: <span class="text-white-50"><?= Html::encode($model->account_name) ?></span>
            </h2>
        </div>
        
        <div>
            <?= Html::a('<i class="bi bi-pencil-square me-2"></i>Modificar Credencial', ['update', 'id' => $model->id], [
                'class' => 'btn text-info border border-info px-4 py-2 me-3 rounded-1 bg-transparent btn-border-info',
                'style' => 'transition: all 0.3s ease;'
            ]) ?>
            <?= Html::a('<i class="bi bi-trash3 me-2"></i>Eliminar Registro', ['delete', 'id' => $model->id], [
                'class' => 'btn text-danger border border-danger px-4 py-2 rounded-1 bg-transparent btn-border-danger',
                'data' => [
                    'confirm' => '¿Estás completamente seguro de que deseas eliminar de forma permanente esta credencial de Instagram?',
                    'method' => 'post',
                    'params' => [
                        Yii::$app->request->csrfParam => Yii::$app->request->csrfToken,
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <div class="card bg-dark text-light border-0 shadow-lg rounded-3" style="background-color: #161d26 !important;">
        
        <div class="card-header bg-transparent border-secondary py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.08) !important;">
            <div class="d-flex align-items-center text-light-subtle" style="color: #cbd5e1 !important;">
                <i class="bi bi-fingerprint me-2 text-info fs-5"></i>
                <span class="fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">Bóveda de Identificación Encriptada</span>
            </div>
            <span class="badge bg-secondary-subtle text-light border border-secondary px-2 py-1 small rounded-1" style="font-size: 0.65rem; background-color: rgba(255,255,255,0.05); color: #94a3b8 !important;">
                IG_CREDENTIAL_v1.0
            </span>
        </div>

        <div class="card-body p-0">
            <?= DetailView::widget([
                'model' => $model,
                'options' => [
                    'class' => 'table table-hover m-0 align-middle text-white',
                    'style' => '--bs-table-bg: transparent; --bs-table-hover-bg: rgba(255, 255, 255, 0.02);'
                ],
                'attributes' => [
                    [
                        'attribute' => 'id',
                        'label' => '<i class="bi bi-hash text-info me-3 width-20"></i> ID Registro',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'text-white border-0 py-3 fw-semibold', 'style' => 'font-size: 0.95rem;'],
                    ],
                    [
                        'attribute' => 'user_id',
                        'label' => '<i class="bi bi-person-badge text-info me-3 width-20"></i> ID Usuario Propietario',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'text-white border-0 py-3 font-monospace', 'style' => 'color: #94a3b8 !important;'],
                    ],
                    [
                        'attribute' => 'account_name',
                        'label' => '<i class="bi bi-bookmark-dash text-info me-3 width-20"></i> Nombre de la Cuenta',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'text-white border-0 py-3 fw-bold'],
                    ],
                    [
                        'attribute' => 'username',
                        'label' => '<i class="bi bi-envelope text-info me-3 width-20"></i> Correo o Usuario',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            return Html::encode($model->username);
                        }
                    ],
                    [
                        'attribute' => 'password',
                        'label' => '<i class="bi bi-lock text-info me-3 width-20"></i> Contraseña Almacenada',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            return Html::tag('span', Html::encode($model->password), [
                                'class' => 'd-inline-block px-3 py-2 rounded font-monospace small text-truncate align-middle',
                                'style' => 'background-color: #0d1117; color: #7da0fa; max-width: 550px; border: 1px solid rgba(255,255,255,0.03); letter-spacing: 0.5px;'
                            ]);
                        }
                    ],
                    [
                        'attribute' => 'created_at',
                        'label' => '<i class="bi bi-calendar-plus text-info me-3 width-20"></i> Fecha Creación',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'text-white-50 border-0 py-3', 'style' => 'font-size: 0.95rem;'],
                    ],
                    [
                        'attribute' => 'updated_at',
                        'label' => '<i class="bi bi-calendar-event text-info me-3 width-20"></i> Última Modificación',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style', 'style' => 'border-bottom-left-radius: 8px;'],
                        'contentOptions' => ['class' => 'text-white-50 border-0 py-3', 'style' => 'font-size: 0.95rem; border-bottom-right-radius: 8px;'],
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>

<style>
    /* Estilos personalizados para mantener uniformidad de UI */
    .custom-label-style {
        color: #a0aec0 !important;
        font-size: 0.95rem;
        width: 25%;
    }
    
    .table> :not(caption)>*>* {
        border-bottom-width: 1px !important;
        border-color: rgba(255, 255, 255, 0.04) !important;
    }
    
    .width-20 {
        display: inline-block;
        width: 20px;
        text-align: center;
    }
    
    /* Hovers interactivos para los botones del Vault */
    .btn-border-info:hover {
        background-color: rgba(13, 202, 240, 0.15) !important;
        color: #fff !important;
        box-shadow: 0 0 12px rgba(13, 202, 240, 0.2);
    }
    .btn-border-danger:hover {
        background-color: rgba(220, 53, 69, 0.15) !important;
        color: #fff !important;
        box-shadow: 0 0 12px rgba(220, 53, 69, 0.2);
    }
</style>