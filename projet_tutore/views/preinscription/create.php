<?php

use yii\helpers\Html;

$this->title = 'Nouvelle préinscription';
$this->params['breadcrumbs'][] = ['label' => 'Préinscriptions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="preinscription-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

