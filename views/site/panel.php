<?php
/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = 'Mis Credenciales - SecureConnect';
?>

<div class="site-panel container d-flex flex-column align-items-center justify-content-center text-center text-white" style="min-height: calc(100vh - 160px); padding-top: 9rem; padding-bottom: 5rem;">

    <div class="w-100" style="max-width: 800px;">
        
        <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-4" style="width: 80px; height: 80px; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(0, 242, 254, 0.2); box-shadow: 0 0 30px rgba(0, 242, 254, 0.1);">
            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#00f2fe" class="bi bi-shield-lock-fill" viewBox="0 0 16 16" style="filter: drop-shadow(0 0 10px rgba(0, 242, 254, 0.6));">
                <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.794 2.463 9.99 1.616 2.11 3.738 3.512 4.105 3.75a1.23 1.23 0 0 0 1.382 0c.367-.238 2.489-1.64 4.106-3.75 1.676-2.196 3.059-5.513 2.463-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0zm0 5a1.5 1.5 0 0 1 .5 2.915V9.5a.5.5 0 0 1-1 0V7.915A1.5 1.5 0 0 1 8 5z"/>
            </svg>
        </div>

        <h1 class="display-5 fw-bold mb-3 text-white" style="letter-spacing: -0.5px;">
            Bienvenido a tu Bóveda,<br>
            <span style="color: #00f2fe; text-shadow: 0 0 25px rgba(0, 242, 254, 0.3);">
                <?= Html::encode(Yii::$app->user->identity->username) ?>
            </span>
        </h1>

        <p class="fs-5 text-light mb-5 mx-auto opacity-75" style="max-width: 680px; line-height: 1.6; font-weight: 300;">
            Tu espacio privado está activo y protegido bajo cifrado de grado militar AES-256. Tus credenciales y contraseñas sociales están completamente seguras y aisladas.
        </p>

        <div class="d-flex gap-3 justify-content-center align-items-center mb-5 flex-wrap">
            <button class="btn btn-info px-4 py-2.5 fw-bold d-flex align-items-center gap-2" style="background-color: #00f2fe; border: none; color: #0b0f19; font-size: 1.05rem; border-radius: 10px; box-shadow: 0 4px 20px rgba(0, 242, 254, 0.25);">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg> 
                Ver mis Credenciales
            </button>
            
            <button class="btn px-4 py-2.5 fw-bold d-flex align-items-center gap-2 disabled" style="background-color: rgba(30, 41, 59, 0.4); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.08); font-size: 1.05rem; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2z"/></svg>
                Añadir Credencial
            </button>
        </div>

        <hr class="my-5" style="border-color: rgba(255, 255, 255, 0.05); max-width: 600px; margin-left: auto; margin-right: auto;">

        <div class="d-flex flex-wrap gap-4 justify-content-center align-items-center w-100 style-labels" style="font-size: 0.78rem; letter-spacing: 1px; font-weight: 700; color: #00f2fe;">
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/></svg>
                CIFRADO AES-256-GCM
            </div>
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M14 4.577v6.846L8 15l-6-3.577V4.577L8 1l6 3.577zM8.5.134a1 1 0 0 0-1 0l-6 3.577a1 1 0 0 0-.5.866v6.846a1 1 0 0 0 .5.866l6 3.577a1 1 0 0 0 1 0l6-3.577a1 1 0 0 0 .5-.866V4.577a1 1 0 0 0-.5-.866L8.5.134z"/></svg>
                ESTADO DE BÓVEDA: ASEGURADA
            </div>
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.251.068a.5.5 0 0 1 .227.58L9.677 6.5H13a.5.5 0 0 1 .364.843l-8 8.5a.5.5 0 0 1-.842-.49L6.323 9.5H3a.5.5 0 0 1-.364-.843l8-8.5a.5.5 0 0 1 .615-.09z"/></svg>
                SINCRONIZACIÓN ACTIVA
            </div>
        </div>

    </div>

</div>