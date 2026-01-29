<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Sélectionner la classe et la matière';
$this->params['breadcrumbs'][] = ['label' => 'Présences', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="presence-selectionner">

    <h1><?= Html::encode($this->title) ?></h1>

    <p class="alert alert-info">
        Sélectionnez la classe, la matière et la date pour enregistrer les présences.
    </p>

    <?php $form = ActiveForm::begin(); ?>

    <div class="form-group">
        <?= Html::label('Matière', 'matiere_id', ['class' => 'control-label']) ?>
        <?= Html::dropDownList(
            'matiere_id',
            null,
            ArrayHelper::map($matieres, 'id', 'nom'),
            ['class' => 'form-control', 'prompt' => 'Sélectionner une matière', 'required' => true]
        ) ?>
    </div>

    <div class="form-group">
        <?= Html::label('Classe', 'classe_id', ['class' => 'control-label']) ?>
        <?= Html::dropDownList(
            'classe_id',
            null,
            ArrayHelper::map($classes, 'id', 'nom'),
            ['class' => 'form-control', 'prompt' => 'Sélectionner une classe', 'required' => true]
        ) ?>
    </div>

    <div class="form-group">
        <?= Html::label('Date', 'date', ['class' => 'control-label']) ?>
        <?= Html::input('date', 'date', $date, ['class' => 'form-control', 'required' => true]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Continuer', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Annuler', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

