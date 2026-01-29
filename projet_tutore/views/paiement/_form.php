<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Inscription;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'inscription_id')->dropDownList(
    ArrayHelper::map(Inscription::find()->all(), 'id', function($inscription) {
        return 'Inscription #' . $inscription->id . ' - ' . ($inscription->etudiant ? $inscription->etudiant->nomComplet : '');
    }),
    ['prompt' => 'Sélectionner une inscription']
) ?>

<?= $form->field($model, 'montant')->textInput(['type' => 'number', 'step' => '0.01']) ?>

<?= $form->field($model, 'date_paiement')->textInput(['type' => 'date']) ?>

<?= $form->field($model, 'type')->dropDownList(
    \app\models\Paiement::getTypeLabels(),
    ['prompt' => 'Sélectionner un type']
) ?>

<?= $form->field($model, 'mode_paiement')->dropDownList(
    \app\models\Paiement::getModePaiementLabels(),
    ['prompt' => 'Sélectionner un mode de paiement']
) ?>

<?= $form->field($model, 'reference')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'statut')->dropDownList(
    \app\models\Paiement::getStatutLabels(),
    ['prompt' => 'Sélectionner un statut']
) ?>

<?= $form->field($model, 'remarque')->textarea(['rows' => 3]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

