<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Etudiant;
use app\models\Classe;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'etudiant_id')->dropDownList(
    ArrayHelper::map(Etudiant::find()->all(), 'id', 'nomComplet'),
    ['prompt' => 'Sélectionner un étudiant']
) ?>

<?= $form->field($model, 'classe_id')->dropDownList(
    ArrayHelper::map(Classe::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une classe']
) ?>

<?= $form->field($model, 'date_preinscription')->textInput(['type' => 'date']) ?>

<?php if (Yii::$app->user->identity->role === 'admin'): ?>
    <?= $form->field($model, 'statut')->dropDownList(
        \app\models\Preinscription::getStatutLabels(),
        ['prompt' => 'Sélectionner un statut']
    ) ?>
<?php else: ?>
    <?= $form->field($model, 'statut')->hiddenInput()->label(false) ?>
<?php endif; ?>

<?= $form->field($model, 'remarque')->textarea(['rows' => 4]) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

