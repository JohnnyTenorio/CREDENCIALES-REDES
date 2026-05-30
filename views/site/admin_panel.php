<?php
/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = 'Bienvenido al Sistema - SecureConnect';
?>

<div class="site-admin-panel d-flex flex-column align-items-center justify-content-center text-center text-white my-auto animate-fade-in" style="min-height: calc(100vh - 120px); padding-top: 100px; padding-bottom: 60px;">
    
    <div class="mb-4 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: rgba(0, 242, 254, 0.05); border: 1px solid rgba(0, 242, 254, 0.2); border-radius: 16px; box-shadow: 0 0 20px rgba(0, 242, 254, 0.15);">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#00f2fe" class="bi bi-shield-lock-fill" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m0 5a1.5 1.5 0 0 1 .5 2.915V9.5a.5.5 0 0 1-1 0V7.915A1.5 1.5 0 0 1 8 5"/>
        </svg>
    </div>

    <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.5px; line-height: 1.2;">
        Bienvenido al Sistema, <br>
        <span style="color: #00f2fe; text-shadow: 0 0 25px rgba(0, 242, 254, 0.4);">
            <?= Html::encode(Yii::$app->user->identity->username) ?>
        </span>
    </h1>

    <p class="mx-auto mb-5 opacity-75 text-light-custom" style="max-width: 600px; font-size: 0.95rem; line-height: 1.6;">
        Tu sesión está protegida bajo cifrado activo de extremo a extremo. Acceso autorizado como 
        <span class="text-info fw-semibold">Administrador Principal</span>. Monitorea y gestiona los nodos críticos con total integridad.
    </p>

    <div class="d-flex flex-column flex-sm-row gap-3 mb-5 justify-content-center w-100" style="max-width: 500px;">
        <?= Html::a('
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-grid-1x2-fill me-2" viewBox="0 0 16 16">
                <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M2 1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h3V1zm4 0v14h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
            </svg> Panel de Control', 
            ['/site/admin-panel'], 
            [
                'class' => 'btn fw-bold px-4 py-2 d-inline-flex align-items-center justify-content-center btn-submit-gradient',
                'style' => 'color: #ffffff; border: none; box-shadow: 0 4px 15px rgba(0, 242, 254, 0.25); border-radius: 8px; width: 100%;'
            ]
        ) ?>

        <?= Html::a('
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-journal-text me-2" viewBox="0 0 16 16">
                <path d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
                <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2m0 1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
            </svg> Ver Auditoría', 
            ['/user/index'], 
            [
                'class' => 'btn fw-bold px-4 py-2 d-inline-flex align-items-center justify-content-center bg-transparent',
                'style' => 'color: #00f2fe; border: 1px solid rgba(0, 242, 254, 0.4); border-radius: 8px; width: 100%;'
            ]
        ) ?>
    </div>

    <div class="d-flex flex-wrap gap-4 justify-content-center border-top border-secondary pt-4 w-100 opacity-75" style="font-size: 0.75rem; letter-spacing: 1px;">
        <div class="d-flex align-items-center text-uppercase">
            <span class="text-info me-2">✓</span> CIFRADO AES-256
        </div>
        <div class="d-flex align-items-center text-uppercase">
            <span class="text-info me-2">❖</span> NODO CENTRAL: ACTIVO
        </div>
        <div class="d-flex align-items-center text-uppercase">
            <span class="text-info me-2">✓</span> SINCRONIZACIÓN HÍBRIDA
        </div>
    </div>

</div>