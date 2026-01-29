<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Classe;
use app\models\Matiere;
use app\models\Enseignant;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'classe_id')->dropDownList(
    ArrayHelper::map(Classe::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une classe']
) ?>

<?= $form->field($model, 'matiere_id')->dropDownList(
    ArrayHelper::map(Matiere::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une matière']
) ?>

<?= $form->field($model, 'enseignant_id')->dropDownList(
    ArrayHelper::map(Enseignant::find()->all(), 'id', 'nomComplet'),
    ['prompt' => 'Sélectionner un enseignant']
) ?>

<?= $form->field($model, 'jour')->dropDownList(
    \app\models\EmploiDuTemps::getJourLabels(),
    ['prompt' => 'Sélectionner un jour']
) ?>

<?= $form->field($model, 'heure_debut')->textInput(['type' => 'time']) ?>

<?= $form->field($model, 'heure_fin')->textInput(['type' => 'time']) ?>

<?= $form->field($model, 'salle')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'annee_scolaire')->textInput(['maxlength' => true]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

