<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Whatsappcredential $model */

$this->title = 'Agregar Credencial WhatsApp';
?>

<div class="whatsappcredential-create text-white pt-5 mt-5 animate__animated animate__fadeIn">

    <div class="mb-5">
        <div class="text-uppercase small tracking-wider text-info mb-1" style="letter-spacing: 1px;">
            Inicio / Gestión de Credenciales
        </div>
        <h1 class="display-6 fw-bold m-0" style="letter-spacing: -0.5px;">
            <?= Html::encode($this->title) ?>
        </h1>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>