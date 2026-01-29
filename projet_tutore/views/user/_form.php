<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use app\models\User;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'email')->textInput(['maxlength' => true, 'type' => 'email']) ?>

<?php
// Créer un champ virtuel pour le mot de passe
$model->password_hash = ''; // Ne pas afficher le hash
?>
<?= $form->field($model, 'password_hash')->passwordInput(['maxlength' => true, 'value' => ''])->label('Mot de passe')->hint($model->isNewRecord ? 'Mot de passe requis' : 'Laissez vide pour conserver le mot de passe actuel') ?>

<?= $form->field($model, 'role')->dropDownList([
    User::ROLE_ADMIN => 'Administrateur',
    User::ROLE_ENSEIGNANT => 'Enseignant',
    User::ROLE_ETUDIANT => 'Étudiant',
], ['prompt' => 'Sélectionner un rôle']) ?>

<div class="form-group">
    <?= Html::submitButton('Enregistrer', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

