<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Etudiant;
use app\models\Classe;
use app\models\Preinscription;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'etudiant_id')->dropDownList(
    ArrayHelper::map(Etudiant::find()->all(), 'id', 'nomComplet'),
    ['prompt' => 'Sélectionner un étudiant']
) ?>

<?= $form->field($model, 'preinscription_id')->dropDownList(
    ArrayHelper::map(Preinscription::find()->where(['statut' => Preinscription::STATUT_VALIDEE])->all(), 'id', 'id'),
    ['prompt' => 'Sélectionner une préinscription (optionnel)']
) ?>

<?= $form->field($model, 'classe_id')->dropDownList(
    ArrayHelper::map(Classe::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une classe']
) ?>

<?= $form->field($model, 'date_inscription')->textInput(['type' => 'date']) ?>

<?= $form->field($model, 'annee_scolaire')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'statut')->dropDownList(
    \app\models\Inscription::getStatutLabels(),
    ['prompt' => 'Sélectionner un statut']
) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

