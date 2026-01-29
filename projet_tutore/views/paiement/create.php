<?php

use yii\helpers\Html;

$this->title = 'Nouveau paiement';
$this->params['breadcrumbs'][] = ['label' => 'Paiements', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="paiement-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

