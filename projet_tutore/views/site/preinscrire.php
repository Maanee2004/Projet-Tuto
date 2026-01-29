<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Classe;

$this->title = 'Préinscription - ' . ($type === 'etudiant' ? 'Étudiant' : 'Enseignant');
$this->params['breadcrumbs'][] = ['label' => 'Connexion', 'url' => ['login']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-preinscrire">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($type === 'etudiant'): ?>
        <p class="alert alert-info">
            Remplissez ce formulaire pour faire une demande de préinscription. 
            Une fois votre demande validée par l'administration, vous pourrez vous connecter avec votre nom d'utilisateur et mot de passe.
        </p>
    <?php else: ?>
        <p class="alert alert-success">
            Remplissez ce formulaire pour créer votre compte enseignant. 
            Une fois le formulaire soumis, vous pourrez immédiatement vous connecter avec votre nom d'utilisateur et mot de passe.
        </p>
    <?php endif; ?>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'type')->hiddenInput()->label(false) ?>

    <h3>Informations de connexion</h3>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'type' => 'email']) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'password_confirm')->passwordInput(['maxlength' => true]) ?>
        </div>
    </div>

    <?php if ($type === 'etudiant'): ?>
        <h3>Informations personnelles</h3>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'nom')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'prenom')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'numero_etudiant')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'matricule')->textInput(['maxlength' => true])->hint('Si vide, sera automatiquement rempli avec le numéro étudiant') ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'date_naissance')->textInput(['type' => 'date']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'telephone')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
        <?= $form->field($model, 'classe_id')->dropDownList(
            ArrayHelper::map(Classe::find()->all(), 'id', 'nom'),
            ['prompt' => 'Sélectionner une classe']
        ) ?>
    <?php else: ?>
        <h3>Informations personnelles</h3>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'nom')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'prenom')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'numero_enseignant')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'specialite')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
        <?= $form->field($model, 'telephone')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'classe_id')->dropDownList(
            ArrayHelper::map(Classe::find()->all(), 'id', 'nom'),
            ['prompt' => 'Sélectionner une classe (optionnel)']
        )->hint('Pour les enseignants, la classe est optionnelle') ?>
    <?php endif; ?>

    <?= $form->field($model, 'remarque')->textarea(['rows' => 3])->label('Message (optionnel)') ?>

    <div class="form-group">
        <?= Html::submitButton($type === 'etudiant' ? 'Envoyer la demande de préinscription' : 'Créer mon compte enseignant', ['class' => 'btn btn-success btn-lg']) ?>
        <?= Html::a('Annuler', ['login'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>


