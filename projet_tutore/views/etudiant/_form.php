<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Classe;
use app\models\User;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'nom')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'prenom')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'numero_etudiant')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'matricule')->textInput(['maxlength' => true])->hint('Si vide, sera automatiquement rempli avec le numéro étudiant') ?>

<?= $form->field($model, 'classe_id')->dropDownList(
    ArrayHelper::map(Classe::find()->all(), 'id', 'nom'),
    ['prompt' => 'Sélectionner une classe']
) ?>

<?= $form->field($model, 'date_naissance')->textInput(['type' => 'date']) ?>

<?= $form->field($model, 'email')->textInput(['maxlength' => true, 'type' => 'email']) ?>

<?= $form->field($model, 'telephone')->textInput(['maxlength' => true]) ?>

<?php if ($model->isNewRecord): ?>
    <div class="alert alert-info">
        <strong>Note :</strong> Un compte utilisateur sera créé automatiquement avec :
        <ul>
            <li>Username : Le numéro étudiant</li>
            <li>Mot de passe par défaut : etudiant123</li>
            <li>Rôle : Étudiant</li>
        </ul>
    </div>
<?php else: ?>
    <?= $form->field($model, 'user_id')->dropDownList(
        ArrayHelper::map(User::find()->where(['role' => User::ROLE_ETUDIANT])->all(), 'id', 'username'),
        ['prompt' => 'Sélectionner un utilisateur (optionnel)']
    )->hint('Laissez vide pour créer automatiquement un compte') ?>
<?php endif; ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

