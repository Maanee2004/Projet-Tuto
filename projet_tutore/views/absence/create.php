<?php

use yii\helpers\Html;

$this->title = 'Créer une absence';
$this->params['breadcrumbs'][] = ['label' => 'Absences', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="absence-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
