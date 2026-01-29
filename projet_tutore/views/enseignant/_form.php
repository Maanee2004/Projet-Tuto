<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\User;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'nom')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'prenom')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'numero_enseignant')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'specialite')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'email')->textInput(['maxlength' => true, 'type' => 'email']) ?>

<?= $form->field($model, 'telephone')->textInput(['maxlength' => true]) ?>

<?php if ($model->isNewRecord): ?>
    <div class="alert alert-info">
        <strong>Note :</strong> Un compte utilisateur sera créé automatiquement avec :
        <ul>
            <li>Username : Le numéro enseignant</li>
            <li>Mot de passe par défaut : enseignant123</li>
            <li>Rôle : Enseignant</li>
        </ul>
    </div>
<?php else: ?>
    <?= $form->field($model, 'user_id')->dropDownList(
        ArrayHelper::map(User::find()->where(['role' => User::ROLE_ENSEIGNANT])->all(), 'id', 'username'),
        ['prompt' => 'Sélectionner un utilisateur (optionnel)']
    )->hint('Laissez vide pour créer automatiquement un compte') ?>
<?php endif; ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

