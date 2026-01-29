<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Etudiant;
use app\models\Matiere;
use app\models\Classe;

$form = ActiveForm::begin(); ?>

<?php
// Filtrer les étudiants par classe si une classe est sélectionnée
$etudiants = Etudiant::find()->all();
if ($model->etudiant_id && $model->etudiant && $model->etudiant->classe_id) {
    $etudiants = Etudiant::find()->where(['classe_id' => $model->etudiant->classe_id])->all();
}
?>

<?= $form->field($model, 'etudiant_id')->dropDownList(
    ArrayHelper::map($etudiants, 'id', function($etudiant) {
        return $etudiant->nomComplet . ' (' . ($etudiant->classe ? $etudiant->classe->nom : '') . ')';
    }),
    ['prompt' => 'Sélectionner un étudiant']
) ?>

<?= $form->field($model, 'matiere_id')->dropDownList(
    ArrayHelper::map(Matiere::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une matière']
) ?>

<?= $form->field($model, 'type')->dropDownList(
    \app\models\Evaluation::getTypeLabels(),
    ['prompt' => 'Sélectionner un type']
) ?>

<?= $form->field($model, 'note')->textInput(['type' => 'number', 'step' => '0.01']) ?>

<?= $form->field($model, 'note_sur')->textInput(['type' => 'number', 'step' => '0.01']) ?>

<?= $form->field($model, 'date_evaluation')->textInput(['type' => 'date']) ?>

<?= $form->field($model, 'coefficient')->textInput(['type' => 'number', 'min' => 1]) ?>

<?= $form->field($model, 'appreciation')->textarea(['rows' => 4]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

