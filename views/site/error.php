<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $name;
?>

<div class="site-error container d-flex align-items-center justify-content-center min-vh-100 pt-5 mt-5 animate__animated animate__fadeIn">
    
    <div class="card border-0 shadow-lg text-white w-100" style="max-width: 650px; background: rgba(30, 41, 59, 0.25); border-radius: 16px; border: 1px solid rgba(234, 134, 143, 0.2) !important; backdrop-filter: blur(8px);">
        
        <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(234, 134, 143, 0.15) !important;">
            <div class="d-flex align-items-center text-danger">
                <span class="cyber-flash-dot me-2"></span>
                <span class="fw-bold small text-uppercase font-monospace" style="letter-spacing: 1px;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> CRITICAL_SERVER_ERROR // CODE: <?= Html::encode($exception->getCode() ?: '500') ?>
                </span>
            </div>
            <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-2 py-1 font-monospace" style="font-size: 0.65rem; background-color: rgba(234, 134, 143, 0.05);">
                HALT_CORE_v1.0
            </span>
        </div>

        <div class="card-body p-4">
            
            <h1 class="display-6 fw-bold mb-3 font-monospace text-white-50" style="letter-spacing: -1px; font-size: 1.75rem;">
                <?= Html::encode($this->title) ?>
            </h1>

            <div class="p-3 mb-4 font-monospace rounded-3 custom-error-box" style="background-color: #0d1117; border: 1px solid rgba(255, 255, 255, 0.03); line-height: 1.6;">
                <span class="text-danger-custom d-block small mb-1">>>> STACK_EXCEPTION_MSG:</span>
                <span style="color: #ea868f; font-size: 0.9rem;"><?= nl2br(Html::encode($message)) ?></span>
            </div>

            <div class="small text-muted mb-4 font-monospace" style="line-height: 1.5; color: #94a3b8 !important;">
                <p class="m-0 mb-2">
                    <span class="text-info">//</span> El error detallado anteriormente ocurrió mientras el servidor web procesaba tu solicitud.
                </p>
                <p class="m-0">
                    <span class="text-info">//</span> Si consideras que se trata de un problema del Core de la infraestructura, por favor contacta al administrador del sistema.
                </p>
            </div>

            <hr class="border-secondary border-opacity-25 my-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="text-muted small font-monospace" style="font-size: 0.75rem;">
                    SYSTEM_STATUS: <span class="text-warning">RESTRICTED_MODE</span>
                </div>
                
                <?= Html::a('<i class="bi bi-arrow-left me-2"></i> Regresar al Inicio', Url::home(), [
                    'class' => 'btn fw-bold px-4 py-2 d-inline-flex align-items-center justify-content-center cyber-return-btn',
                    'style' => 'background-color: #00f2fe; color: #0b0f19; border: none; box-shadow: 0 4px 15px rgba(0, 242, 254, 0.2); border-radius: 8px; transition: all 0.2s;'
                ]) ?>
            </div>

        </div>
    </div>

</div>

<style>
    /* Punto parpadeante de alerta */
    .cyber-flash-dot {
        width: 8px;
        height: 8px;
        background-color: #ea868f;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 8px #ea868f;
        animation: cyber-pulse 1.5s infinite;
    }

    @keyframes cyber-pulse {
        0% { opacity: 0.3; }
        50% { opacity: 1; box-shadow: 0 0 12px #ea868f; }
        100% { opacity: 0.3; }
    }

    /* Caja contenedora del mensaje interno de error */
    .custom-error-box {
        position: relative;
        overflow-x: auto;
    }
    
    .text-danger-custom {
        color: rgba(234, 134, 143, 0.6) !important;
    }

    /* Efectos hover en el botón de retorno */
    .cyber-return-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 242, 254, 0.4) !important;
        background-color: #ffffff !important;
        color: #0b0f19 !important;
    }
</style>