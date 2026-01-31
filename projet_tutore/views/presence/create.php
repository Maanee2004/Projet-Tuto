<?php

use yii\helpers\Html;

$this->title = 'Créer une présence';
$this->params['breadcrumbs'][] = ['label' => 'Présences', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="presence-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
