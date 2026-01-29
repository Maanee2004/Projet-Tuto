<?php

use yii\helpers\Html;

$this->title = 'Ajouter un cours';
$this->params['breadcrumbs'][] = ['label' => 'Emploi du Temps', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="emploi-du-temps-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

