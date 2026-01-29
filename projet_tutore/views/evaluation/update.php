<?php

use yii\helpers\Html;

$this->title = 'Modifier l\'évaluation #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Évaluations', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Modifier';
?>
<div class="evaluation-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

