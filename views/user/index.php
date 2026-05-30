<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Usuarios del Sistema';
?>

<div class="user-index text-white pt-5 mt-5 animate__animated animate__fadeIn">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
        <div>
            <div class="text-uppercase small tracking-wider text-info mb-1" style="letter-spacing: 1px;">
                <?= Html::a('Inicio', ['/site/admin-panel'], ['class' => 'text-info text-decoration-none opacity-75', 'style' => 'transition: opacity 0.2s;']) ?> 
                <span class="text-muted mx-1">/</span> 
                <span class="text-white opacity-50">Gestión de Usuarios</span>
            </div>
            <h1 class="display-6 fw-bold m-0" style="letter-spacing: -0.5px;">
                <?= Html::encode($this->title) ?>
            </h1>
        </div>
        <div>
            <?= Html::a('
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-person-plus-fill me-2" viewBox="0 0 16 16">
                    <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                    <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5"/>
                </svg> Crear Usuario', 
                ['create'], 
                [
                    'class' => 'btn fw-bold px-4 py-2 d-inline-flex align-items-center justify-content-center',
                    'style' => 'background-color: #00f2fe; color: #0b0f19; border: none; box-shadow: 0 4px 15px rgba(0, 242, 254, 0.3); border-radius: 8px;'
                ]
            ) ?>
        </div>
    </div>

    <?php Pjax::begin(); ?>

    <div class="card border-0 shadow-lg" style="background: rgba(30, 41, 59, 0.25); border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.05) !important; backdrop-filter: blur(8px);">
        <div class="card-body p-0">
            
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => [
                    'class' => 'table table-hover align-middle mb-0 text-white custom-cyber-table',
                ],
                'filterRowOptions' => ['class' => 'cyber-filter-row'],
                'dataColumnClass' => 'yii\grid\DataColumn',
                
                'layout' => "{summary}\n<div class='table-responsive'>{items}</div>\n<div class='d-flex justify-content-center py-4'>{pager}</div>",
                
                'summary' => "<div class='p-3 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center' style='color: rgba(255, 255, 255, 0.65); font-size: 0.875rem;'>
                                <span>Mostrando <b style='color: #00f2fe;'>{begin}-{end}</b> de <b style='color: #00f2fe;'>{totalCount}</b> resultados</span>
                                <button type='button' class='btn btn-sm btn-link p-0 text-info text-opacity-70' style='transition: color 0.2s;' onmouseover='this.style.color=\"#00f2fe\"' onmouseout='this.style.color=\"rgba(0, 242, 254, 0.7)\"' onclick='$.pjax.reload({container:\"#p0\"});'>
                                    <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-arrow-clockwise' viewBox='0 0 16 16'><path fill-rule='evenodd' d='M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z'/><path d='M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466'/></svg>
                                </button>
                             </div>",
                
                'pager' => [
                    'class' => \yii\bootstrap5\LinkPager::class,
                    'options' => ['class' => 'pagination pagination-sm m-0 gap-1'],
                    'listOptions' => ['class' => 'pagination pagination-sm m-0 gap-1'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => [
                        'class' => 'page-link rounded text-white bg-transparent border-secondary border-opacity-25',
                        'style' => 'transition: all 0.2s;'
                    ],
                    'disabledPageCssClass' => 'disabled opacity-25',
                    'activePageCssClass' => 'active-cyber-page',
                ],
                
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'header' => '#',
                        'headerOptions' => ['class' => 'text-cyan fw-bold border-secondary border-opacity-25 small text-uppercase', 'style' => 'color: #00f2fe; width: 60px;'],
                        'contentOptions' => ['class' => 'text-muted small border-secondary border-opacity-25'],
                    ],
                    [
                        'attribute' => 'id',
                        'headerOptions' => ['class' => 'text-cyan fw-bold border-secondary border-opacity-25 small text-uppercase', 'style' => 'color: #00f2fe; width: 80px;'],
                        'contentOptions' => ['class' => 'fw-semibold text-white border-secondary border-opacity-25'],
                    ],
                    [
                        'attribute' => 'username',
                        'label' => 'Nombre de Usuario',
                        'headerOptions' => ['class' => 'text-cyan fw-bold border-secondary border-opacity-25 small text-uppercase', 'style' => 'color: #00f2fe;'],
                        'contentOptions' => ['class' => 'border-secondary border-opacity-25'],
                        'value' => function ($model) {
                            // Cambiamos la lógica aquí para renderizar la foto o las iniciales
                            if ($model->foto) {
                                // Si viene de la base de datos como resource, extraemos su contenido
                                $rawImage = is_resource($model->foto) ? stream_get_contents($model->foto) : $model->foto;
                                $base64Image = 'data:image/jpeg;base64,' . base64_encode($rawImage);
                                
                                $avatarElement = Html::img($base64Image, [
                                    'class' => 'rounded-circle object-fit-cover border border-secondary-custom shadow-sm',
                                    'style' => 'width: 35px; height: 35px; border-color: rgba(0, 242, 254, 0.4) !important;',
                                    'alt' => 'Avatar de ' . Html::encode($model->username)
                                ]);
                            } else {
                                // Si no tiene foto, extraemos e inyectamos las iniciales
                                $initials = strtoupper(substr($model->username, 0, 2));
                                $avatarElement = '<div class="d-flex align-items-center justify-content-center rounded-circle fw-bold small text-white" style="width: 35px; height: 35px; background: linear-gradient(135deg, #0072ff 0%, #00f2fe 100%); font-size: 0.75rem; box-shadow: 0 0 10px rgba(0, 242, 254, 0.2);">' . $initials . '</div>';
                            }

                            return '<div class="d-flex align-items-center gap-3">' . 
                                        $avatarElement . 
                                        '<span class="fw-medium text-white">' . Html::encode($model->username) . '</span>' . 
                                   '</div>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'email',
                        'format' => 'email',
                        'headerOptions' => ['class' => 'text-cyan fw-bold border-secondary border-opacity-25 small text-uppercase', 'style' => 'color: #00f2fe;'],
                        'contentOptions' => ['class' => 'text-white border-secondary border-opacity-25 small'],
                    ],
                    [
                        'attribute' => 'password_hash',
                        'headerOptions' => ['class' => 'text-cyan fw-bold border-secondary border-opacity-25 small text-uppercase', 'style' => 'color: #00f2fe;'],
                        'contentOptions' => ['class' => 'text-muted border-secondary border-opacity-25 small font-monospace', 'style' => 'max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;'],
                    ],
                    [
                        'attribute' => 'auth_key',
                        'headerOptions' => ['class' => 'text-cyan fw-bold border-secondary border-opacity-25 small text-uppercase', 'style' => 'color: #00f2fe;'],
                        'contentOptions' => ['class' => 'text-muted border-secondary border-opacity-25 small font-monospace', 'style' => 'max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;'],
                    ],
                    [
                        'class' => ActionColumn::className(),
                        'header' => 'Acciones',
                        'headerOptions' => ['class' => 'text-cyan fw-bold border-secondary border-opacity-25 small text-uppercase text-center', 'style' => 'color: #00f2fe; width: 130px;'],
                        'contentOptions' => ['class' => 'text-center border-secondary border-opacity-25'],
                        'urlCreator' => function ($action, User $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        'buttons' => [
                            'view' => function ($url, $model, $key) {
                                return Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#00f2fe" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/></svg>', $url, [
                                    'title' => 'Ver Detalles',
                                    'class' => 'btn btn-sm btn-transparent p-1 mx-1 cyber-action-btn'
                                ]);
                            },
                            'update' => function ($url, $model, $key) {
                                return Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#adb5bd" class="bi bi-pencil" viewBox="0 0 16 16"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/></svg>', $url, [
                                    'title' => 'Modificar',
                                    'class' => 'btn btn-sm btn-transparent p-1 mx-1 cyber-action-btn'
                                ]);
                            },
                            'delete' => function ($url, $model, $key) {
                                return Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ea868f" class="bi bi-trash3" viewBox="0 0 16 16"><path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/></svg>', $url, [
                                    'title' => 'Eliminar',
                                    'class' => 'btn btn-sm btn-transparent p-1 mx-1 cyber-action-btn',
                                    'data' => [
                                        'confirm' => '¿Estás completamente seguro de revocar el acceso a este usuario?',
                                        'method' => 'post',
                                        'params' => [Yii::$app->request->csrfParam => Yii::$app->request->csrfToken],
                                    ],
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>

        </div>
    </div>

    <?php Pjax::end(); ?>

</div>

<style>
    .custom-cyber-table,
    .custom-cyber-table > thead,
    .custom-cyber-table > tbody,
    .custom-cyber-table th,
    .custom-cyber-table td,
    .custom-cyber-table tr {
        background-color: transparent !important;
        background: transparent !important;
    }

    .custom-cyber-table tbody td, 
    .custom-cyber-table tbody td a,
    .custom-cyber-table tbody th {
        color: rgba(255, 255, 255, 0.85) !important;
    }

    .cyber-filter-row input {
        background: rgba(15, 23, 42, 0.6) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
        border-radius: 6px;
        font-size: 0.85rem;
        padding: 5px 10px;
        transition: all 0.2s ease;
    }
    
    .cyber-filter-row input:focus {
        border-color: #00f2fe !important;
        box-shadow: 0 0 10px rgba(0, 242, 254, 0.2) !important;
        outline: none;
    }
    
    .custom-cyber-table tbody tr {
        transition: background-color 0.2s ease;
    }
    .custom-cyber-table tbody tr:hover {
        background-color: rgba(0, 242, 254, 0.05) !important;
    }

    .custom-cyber-table thead th a {
        color: #00f2fe !important;
        text-decoration: none;
    }

    .cyber-action-btn {
        transition: transform 0.2s, opacity 0.2s;
        opacity: 0.7;
    }
    .cyber-action-btn:hover {
        transform: scale(1.15);
        opacity: 1;
    }

    .pagination .active-cyber-page .page-link {
        background: #00f2fe !important;
        color: #0b0f19 !important;
        border-color: #00f2fe !important;
        font-weight: bold;
        box-shadow: 0 0 12px rgba(0, 242, 254, 0.3);
    }
    .pagination .page-link:hover:not(.active-cyber-page .page-link) {
        background: rgba(255, 255, 255, 0.05) !important;
        color: #00f2fe !important;
        border-color: rgba(0, 242, 254, 0.4) !important;
    }
    
    /* Clase adicional para compatibilidad con bordes de avatares */
    .border-secondary-custom {
        border-color: rgba(255, 255, 255, 0.15) !important;
    }
</style>