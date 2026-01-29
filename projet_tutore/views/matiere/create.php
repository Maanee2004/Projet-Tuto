<?php

use yii\helpers\Html;

$this->title = 'Nouvelle matière';
$this->params['breadcrumbs'][] = ['label' => 'Matières', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="matiere-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

