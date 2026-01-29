<?php

use yii\helpers\Html;

$this->title = 'Modifier la matière #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Matières', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Modifier';
?>
<div class="matiere-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

