<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use app\models\Presence;

$this->title = 'Enregistrer les présences';
$this->params['breadcrumbs'][] = ['label' => 'Présences', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="presence-enregistrer">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-info">
        <strong>Classe :</strong> <?= Html::encode($classe->nom) ?><br>
        <strong>Matière :</strong> <?= Html::encode($matiere->nom) ?><br>
        <strong>Date :</strong> <?= Html::encode($date) ?>
    </div>

    <?php $form = ActiveForm::begin(); ?>

    <div class="form-group">
        <?= Html::label('Heure de début', 'heure_debut', ['class' => 'control-label']) ?>
        <?= Html::input('time', 'heure_debut', '', ['class' => 'form-control']) ?>
    </div>

    <div class="form-group">
        <?= Html::label('Heure de fin', 'heure_fin', ['class' => 'control-label']) ?>
        <?= Html::input('time', 'heure_fin', '', ['class' => 'form-control']) ?>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Statut</th>
                <th>Remarque</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($etudiants as $etudiant): ?>
                <tr>
                    <td><?= Html::encode($etudiant->nomComplet) ?></td>
                    <td>
                        <?= Html::dropDownList(
                            "presences[{$etudiant->id}][statut]",
                            Presence::STATUT_PRESENT,
                            Presence::getStatutLabels(),
                            ['class' => 'form-control']
                        ) ?>
                    </td>
                    <td>
                        <?= Html::textInput(
                            "presences[{$etudiant->id}][remarque]",
                            '',
                            ['class' => 'form-control']
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="form-group">
        <?= Html::submitButton('Enregistrer les présences', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
