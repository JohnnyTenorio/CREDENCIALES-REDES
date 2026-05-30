<?php $this->title = 'SecureConnect - Sovereignty'; ?>
<?php
use yii\helpers\Html; // Asegúrate de que esta línea esté al inicio del archivo si no está
?>
<div class="site-index pt-5">
    <div class="text-center mt-5 mb-5 pb-5">
        <span class="badge hero-badge rounded-pill mb-4 text-uppercase">Seguridad de grado militar</span>
        <h1 class="display-3 text-white fw-bold mb-3">Soberanía de Datos<br><span class="text-cyan-glow">Garantizada</span></h1>
        <p class="lead mb-5 mx-auto text-secondary" style="max-width: 650px;">
            Proteja sus activos digitales con cifrado AES-256 de extremo a extremo (E2E). Una arquitectura Zero-Knowledge donde usted es el único dueño de sus llaves.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <?= Html::a('Comenzar', ['site/register'], ['class' => 'btn btn-info btn-lg px-5 py-3 fw-bold shadow-sm']) ?>
            <a href="#" class="btn btn-outline-secondary btn-lg px-5 py-3">Ver Demo</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="feature-card h-100">
                <div class="icon-wrapper mb-3">🛡️</div>
                <h5 class="text-white">Bóveda Cifrada</h5>
                <p class="small text-light opacity-75">Almacenamiento ultra-seguro para sus credenciales más sensibles con particiones aisladas de hardware.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card h-100">
                <div class="icon-wrapper mb-3">🔄</div>
                <h5 class="text-white">Sincronización</h5>
                <p class="small text-light opacity-75">Acceso inmediato en todos sus dispositivos con replicación cifrada en tiempo real.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card h-100">
                <div class="icon-wrapper mb-3">🔍</div>
                <h5 class="text-white">Autocompletado</h5>
                <p class="small text-light opacity-75">Inicie sesión de forma segura en aplicaciones sin exponer sus contraseñas reales.</p>
            </div>
        </div>
    </div>
</div>