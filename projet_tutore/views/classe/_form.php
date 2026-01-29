<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'nom')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'niveau')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'annee_scolaire')->textInput(['maxlength' => true])->hint('Format: 2024-2025') ?>

<?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

