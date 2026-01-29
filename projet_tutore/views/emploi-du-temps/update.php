<?php

use yii\helpers\Html;

$this->title = 'Modifier le cours #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Emploi du Temps', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Modifier';
?>
<div class="emploi-du-temps-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

