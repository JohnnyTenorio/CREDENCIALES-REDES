<?php
/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= Html::encode($this->title) ?></title>
    
    <?= Html::csrfMetaTags() ?>
    
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    // Identificación de estados de sesión y roles corporativos
    $isGuest = Yii::$app->user->isGuest;
    $isUserAdmin = (!$isGuest && Yii::$app->user->identity->role === 'Admin');
    $isNormalUser = (!$isGuest && Yii::$app->user->identity->role === 'Usuario');

    // CONFIGURACIÓN DINÁMICA DE LA URL DE LA MARCA (BRAND)
    if ($isUserAdmin) {
        $brandUrl = Url::to(['/site/admin-panel']); // El Admin va a su panel de administración
    } elseif ($isNormalUser) {
        $brandUrl = Url::to(['/site/panel']);       // El Usuario común va a su Bóveda (panel.php)
    } else {
        $brandUrl = Url::to(['/site/index']);       // Los invitados van a la Landing Page corporativa
    }

    NavBar::begin([
        'brandLabel' => 'SecureConnect',
        'brandUrl' => $brandUrl, 
        'options' => ['class' => 'navbar navbar-expand-md navbar-dark fixed-top px-3']
    ]);

    // Construcción del menú dinámico
    $menuItems = [];

    if ($isGuest) {
        // Menú para visitantes sin iniciar sesión
        $menuItems[] = ['label' => 'Inicio', 'url' => ['/site/index']];
    }

    if ($isNormalUser) {
        // Enlaces del menú operativo para Usuarios estándar
        $menuItems[] = ['label' => 'Inicio', 'url' => ['/site/panel']];
        
        // "Seguridad" pasa a ser el menú desplegable "Bóveda" con sublistas
        $menuItems[] = [
            'label' => 'Bóveda',
            'url' => '#',
            'items' => [
                ['label' => 'Facebook', 'url' => ['/facebookcredential/index']],
                ['label' => 'WhatsApp', 'url' => ['/whatsappcredential/index']],
                ['label' => 'Instagram', 'url' => ['/instagramcredential/index']],
            ],
        ];
    }

    if ($isUserAdmin) {
        // Enlaces del menú operativo para el Administrador
        $menuItems[] = ['label' => 'Inicio', 'url' => ['/site/admin-panel']]; 
        $menuItems[] = ['label' => 'Usuario', 'url' => ['/user/index']];
    }

    // Elemento común para todos los estados de sesión
    $menuItems[] = ['label' => 'Proximamente', 'url' => ['#']];

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav mx-auto'],
        'items' => $menuItems,
    ]);

    // Bloque derecho de autenticación
    echo '<div class="d-flex align-items-center gap-3">';
    if ($isGuest) {
        echo Html::a('Iniciar Sesión', ['/site/login'], ['class' => 'nav-link text-white small fw-semibold']);
        echo Html::a('Comenzar', ['/site/register'], ['class' => 'btn btn-light btn-sm fw-bold px-3']);
    } else {
        // Obtener el objeto del usuario logueado actualmente
        $currentUser = Yii::$app->user->identity;

        // LÓGICA DE AVATAR: Foto (Base64) u Iniciales por defecto
        if (!empty($currentUser->foto)) {
            // Manejar si el Driver PDO devuelve la columna como Recurso o como String
            $rawImage = is_resource($currentUser->foto) ? stream_get_contents($currentUser->foto) : $currentUser->foto;
            $base64Image = 'data:image/jpeg;base64,' . base64_encode($rawImage);
            
            $avatarOutput = Html::img($base64Image, [
                'class' => 'rounded-circle object-fit-cover shadow-sm',
                'style' => 'width: 34px; height: 34px; border: 1.5px solid rgba(0, 242, 254, 0.55);',
                'alt' => 'Perfil'
            ]);
        } else {
            // Extraer las iniciales del nombre de usuario en caso de estar vacío
            $initials = strtoupper(substr($currentUser->username, 0, 2));
            $avatarOutput = '<div class="d-flex align-items-center justify-content-center rounded-circle fw-bold small text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #0072ff 0%, #00f2fe 100%); font-size: 0.72rem; box-shadow: 0 0 8px rgba(0, 242, 254, 0.25); border: 1px solid rgba(255, 255, 255, 0.1);">' . $initials . '</div>';
        }

        // 1. Mostrar Foto o Círculo con Iniciales
        echo $avatarOutput;

        // 2. Mostrar Nombre de Usuario
        echo Html::tag('span', Html::encode($currentUser->username), [
            'style' => 'color: #ffffff;', 
            'class' => 'small fw-semibold'
        ]);

        // 3. Formulario y Botón de Salir
        echo Html::beginForm(['/site/logout'], 'post', ['class' => 'm-0'])
            . Html::submitButton(
                'Salir (' . Html::encode($currentUser->role) . ')',
                ['class' => 'btn btn-outline-light btn-sm fw-bold px-3', 'style' => 'border-radius: 6px; font-size: 0.78rem;']
            )
            . Html::endForm();
    }
    echo '</div>';
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="footer mt-auto py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <h5 class="text-white mb-3">SecureConnect</h5>
                <p class="small opacity-50">SaaS de nueva generación para la soberanía de datos y gestión de identidades corporativas.</p>
            </div>
            <div class="col-md-2 offset-md-1">
                <h6 class="text-uppercase text-white small fw-bold mb-3">Recursos</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Security Audit</a></li>
                    <li><a href="#" class="footer-link">API Documentation</a></li>
                    <li><a href="#" class="footer-link">Whitepaper</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="text-uppercase text-white small fw-bold mb-3">Legal</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Privacy Policy</a></li>
                    <li><a href="#" class="footer-link">Terms of Service</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-uppercase text-white small fw-bold mb-3">Sistema</h6>
                <div class="status-pill mb-3">
                    <span class="status-dot"></span> Server Status: Operational
                </div>
                <p class="small opacity-50">© <?= date('Y') ?> SecureConnect. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>