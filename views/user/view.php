<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'User Profile: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Gestión de Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->username;
\yii\web\YiiAsset::register($this);

// Procesar el binario BLOB de la base de datos y convertirlo a Base64 para visualizarlo
$avatarHtml = '';
if ($model->foto) {
    // Si es un recurso stream (depende del driver PDO), extraemos su contenido
    $rawImage = is_resource($model->foto) ? stream_get_contents($model->foto) : $model->foto;
    $base64Image = 'data:image/jpeg;base64,' . base64_encode($rawImage);
    $avatarHtml = Html::img($base64Image, [
        'class' => 'rounded-circle img-thumbnail bg-transparent border-secondary-custom shadow-sm object-fit-cover',
        'style' => 'width: 110px; height: 110px; border-width: 2px !important;',
        'alt' => 'Avatar de ' . Html::encode($model->username)
    ]);
} else {
    // Avatar alternativo si la base de datos tiene la columna foto en NULL
    $avatarHtml = '<div class="rounded-circle d-flex align-items-center justify-content-center border border-secondary-custom shadow-sm font-monospace text-uppercase fw-bold text-info" style="width: 110px; height: 110px; background-color: #0d1117; font-size: 2rem; border-width: 2px !important;">' . 
                  substr($model->username, 0, 2) . 
                  '</div>';
}
?>

<div class="user-view container px-4 mt-5 pt-4 mb-5 pb-5 text-white">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <span class="text-uppercase tracking-wider text-info small fw-bold d-block mb-1" style="letter-spacing: 1px;">
                <i class="bi bi-shield-lock me-1"></i> ADMIN CONTROL CENTER
            </span>
            <h2 class="h4 text-white m-0 font-weight-normal">User Profile: <span class="text-white-50"><?= Html::encode($model->username) ?></span></h2>
        </div>
        
        <div>
            <?= Html::a('<i class="bi bi-pencil-square me-2"></i>Modificar Usuario', ['update', 'id' => $model->id], [
                'class' => 'btn text-info border border-info px-4 py-2 me-3 rounded-1 bg-transparent btn-border-info',
                'style' => 'transition: all 0.3s ease;'
            ]) ?>
            <?= Html::a('<i class="bi bi-trash3 me-2"></i>Eliminar Usuario', ['delete', 'id' => $model->id], [
                'class' => 'btn text-danger border border-danger px-4 py-2 rounded-1 bg-transparent btn-border-danger',
                'data' => [
                    'confirm' => '¿Estás seguro de que deseas eliminar este usuario?',
                    'method' => 'post',
                    'params' => [
                        Yii::$app->request->csrfParam => Yii::$app->request->csrfToken,
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <div class="card bg-dark text-light border-0 shadow-lg rounded-3 mb-4" style="background-color: #161d26 !important;">
        
        <div class="card-header bg-transparent border-secondary py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.08) !important;">
            <div class="d-flex align-items-center text-light-subtle" style="color: #cbd5e1 !important;">
                <i class="bi bi-fingerprint me-2 text-info fs-5"></i>
                <span class="fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">Security Identification Data</span>
            </div>
            <span class="badge bg-secondary-subtle text-light border border-secondary px-2 py-1 small rounded-1" style="font-size: 0.65rem; background-color: rgba(255,255,255,0.05); color: #94a3b8 !important;">
                VERIFIED_OBJECT_v2.4
            </span>
        </div>

        <div class="px-4 py-4 d-flex align-items-center gap-4 border-bottom border-secondary-custom style-profile-banner" style="background-color: rgba(255,255,255,0.01);">
            <?= $avatarHtml ?>
            <div>
                <h4 class="h5 text-white fw-bold m-0 mb-1"><?= Html::encode($model->username) ?></h4>
                <p class="text-white-50 m-0 small font-monospace mb-2"><?= Html::encode($model->email) ?></p>
                <span class="badge bg-opacity-20 text-info px-2 py-1 rounded font-monospace" style="background-color: rgba(13, 202, 240, 0.1); font-size: 0.75rem;">
                    ROL: <?= Html::encode($model->role ? $model->role : 'Sin Rol Asignado') ?>
                </span>
            </div>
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
                        'label' => '<i class="bi bi-hash text-info me-3 width-20"></i> Id',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'text-white border-0 py-3 fw-semibold', 'style' => 'font-size: 0.95rem;'],
                        'value' => function($model) {
                            return $model->id;
                        }
                    ],
                    [
                        'attribute' => 'username',
                        'label' => '<i class="bi bi-person text-info me-3 width-20"></i> Username',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'text-white border-0 py-3 fw-bold'],
                    ],
                    [
                        'attribute' => 'email',
                        'label' => '<i class="bi bi-envelope text-info me-3 width-20"></i> Email',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            return Html::a($model->email, 'mailto:' . $model->email, ['class' => 'text-info text-decoration-none fw-semibold']);
                        }
                    ],
                    [
                        'attribute' => 'password_hash',
                        'label' => '<i class="bi bi-lock text-info me-3 width-20"></i> Password Hash',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            return Html::tag('span', Html::encode($model->password_hash), [
                                'class' => 'd-inline-block px-3 py-2 rounded font-monospace small w-100 text-truncate',
                                'style' => 'background-color: #0d1117; color: #cbd5e1; max-width: 550px; border: 1px solid rgba(255,255,255,0.03);'
                            ]);
                        }
                    ],
                    [
                        'attribute' => 'auth_key',
                        'label' => '<i class="bi bi-key text-info me-3 width-20"></i> Auth Key',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            return Html::tag('span', Html::encode($model->auth_key), [
                                'class' => 'd-inline-block px-3 py-2 rounded font-monospace small text-truncate',
                                'style' => 'background-color: #0d1117; color: #94a3b8; max-width: 550px; font-style: italic; border: 1px solid rgba(255,255,255,0.03);'
                            ]);
                        }
                    ],
                    [
                        'attribute' => 'password_reset_token',
                        'label' => '<i class="bi bi-arrow-counterclockwise text-info me-3 width-20"></i> Reset Token',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            return $model->password_reset_token ? Html::encode($model->password_reset_token) : Html::tag('span', '(not set)', ['class' => 'text-warning-subtle text-opacity-75 fst-italic']);
                        }
                    ],
                    [
                        'attribute' => 'role',
                        'label' => '<i class="bi bi-shield-check text-info me-3 width-20"></i> Role',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            return Html::tag('span', Html::encode($model->role), [
                                'class' => 'badge px-3 py-2 rounded-1 fw-semibold',
                                'style' => 'background-color: #1a233a; color: #7da0fa; border: 1px solid rgba(125,160,250,0.15); font-size: 0.85rem;'
                            ]);
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'label' => '<i class="bi bi-broadcast text-info me-3 width-20"></i> Status',
                        'format' => 'raw',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'border-0 py-3'],
                        'value' => function($model) {
                            if ($model->status == 10) {
                                return Html::tag('span', '<span class="d-inline-block bg-success rounded-circle me-2" style="width: 8px; height: 8px; box-shadow: 0 0 8px #198754;"></span> Activo (10)', [
                                    'class' => 'badge px-3 py-2 rounded-5 fw-semibold align-middle text-success',
                                    'style' => 'background-color: rgba(25, 135, 84, 0.12); border: 1px solid rgba(25, 135, 84, 0.25); font-size: 0.85rem;'
                                ]);
                            }
                            return Html::tag('span', $model->status, ['class' => 'badge bg-warning text-dark px-3 py-2']);
                        }
                    ],
                    [
                        'attribute' => 'created_at',
                        'label' => '<i class="bi bi-calendar-plus text-info me-3 width-20"></i> Created At',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style'],
                        'contentOptions' => ['class' => 'text-white-50 border-0 py-3', 'style' => 'font-size: 0.95rem;'],
                    ],
                    [
                        'attribute' => 'updated_at',
                        'label' => '<i class="bi bi-calendar-event text-info me-3 width-20"></i> Updated At',
                        'captionOptions' => ['class' => 'border-0 ps-4 py-3 font-weight-normal text-capitalize custom-label-style', 'style' => 'border-bottom-left-radius: 8px;'],
                        'contentOptions' => ['class' => 'text-white-50 border-0 py-3', 'style' => 'font-size: 0.95rem; border-bottom-right-radius: 8px;'],
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>

<style>
    .custom-label-style {
        color: #a0aec0 !important;
        font-size: 0.95rem;
        width: 25%;
    }
    
    .table> :not(caption)>*>* {
        border-bottom-width: 1px !important;
        border-color: rgba(255, 255, 255, 0.04) !important;
    }
    
    .border-secondary-custom {
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    .style-profile-banner {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    
    .width-20 {
        display: inline-block;
        width: 20px;
        text-align: center;
    }
    
    .btn-border-info:hover {
        background-color: rgba(13, 202, 240, 0.15) !important;
        color: #fff !important;
    }
    .btn-border-danger:hover {
        background-color: rgba(220, 53, 69, 0.15) !important;
        color: #fff !important;
    }
</style>