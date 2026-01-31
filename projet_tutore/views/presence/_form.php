<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Etudiant;
use app\models\Matiere;
use app\models\Enseignant;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'etudiant_id')->dropDownList(
    ArrayHelper::map(Etudiant::find()->all(), 'id', 'nomComplet'),
    ['prompt' => 'Sélectionner un étudiant']
) ?>

<?= $form->field($model, 'matiere_id')->dropDownList(
    ArrayHelper::map(Matiere::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une matière']
) ?>

<?php if (Yii::$app->user->identity->role !== 'enseignant'): ?>
    <?= $form->field($model, 'enseignant_id')->dropDownList(
        ArrayHelper::map(Enseignant::find()->all(), 'id', 'nomComplet'),
        ['prompt' => 'Sélectionner un enseignant']
    ) ?>
<?php endif; ?>

<?= $form->field($model, 'date')->textInput(['type' => 'date']) ?>

<?= $form->field($model, 'heure_debut')->textInput(['type' => 'time']) ?>

<?= $form->field($model, 'heure_fin')->textInput(['type' => 'time']) ?>

<?= $form->field($model, 'statut')->dropDownList(
    \app\models\Presence::getStatutLabels(),
    ['prompt' => 'Sélectionner un statut']
) ?>

<?= $form->field($model, 'remarque')->textarea(['rows' => 3]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
