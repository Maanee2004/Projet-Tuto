<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Enseignant;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'nom')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'coefficient')->textInput(['type' => 'number', 'min' => 1]) ?>

<?= $form->field($model, 'enseignant_id')->dropDownList(
    ArrayHelper::map(Enseignant::find()->all(), 'id', 'nomComplet'),
    ['prompt' => 'Sélectionner un enseignant (optionnel)']
) ?>

<?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

