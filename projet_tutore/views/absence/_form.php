<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Etudiant;
use app\models\Matiere;

$form = ActiveForm::begin(); ?>

<?php if (Yii::$app->user->identity->role !== 'etudiant'): ?>
    <?= $form->field($model, 'etudiant_id')->dropDownList(
        ArrayHelper::map(Etudiant::find()->all(), 'id', 'nomComplet'),
        ['prompt' => 'Sélectionner un étudiant']
    ) ?>
<?php else: ?>
    <?= $form->field($model, 'etudiant_id')->hiddenInput()->label(false) ?>
<?php endif; ?>

<?= $form->field($model, 'matiere_id')->dropDownList(
    ArrayHelper::map(Matiere::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une matière']
) ?>

<?= $form->field($model, 'date_debut')->textInput(['type' => 'date']) ?>

<?= $form->field($model, 'date_fin')->textInput(['type' => 'date']) ?>

<?= $form->field($model, 'motif')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'justificatif')->textarea(['rows' => 4]) ?>

<?php if (in_array(Yii::$app->user->identity->role, ['admin', 'enseignant'])): ?>
    <?= $form->field($model, 'statut_justificatif')->dropDownList(
        \app\models\Absence::getStatutJustificatifLabels(),
        ['prompt' => 'Sélectionner un statut']
    ) ?>
<?php endif; ?>

<?= $form->field($model, 'remarque')->textarea(['rows' => 3]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
