<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Instagramcredential $model */

$this->title = 'Update Instagramcredential: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Instagramcredentials', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="instagramcredential-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
