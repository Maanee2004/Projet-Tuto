<?php

use yii\helpers\Html;

$this->title = 'Nouvelle évaluation';
$this->params['breadcrumbs'][] = ['label' => 'Évaluations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="evaluation-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

