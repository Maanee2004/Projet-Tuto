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

    <?= Html::hiddenInput('date', $date) ?>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <?= Html::label('Heure de début', 'heure_debut', ['class' => 'control-label']) ?>
                <?= Html::input('time', 'heure_debut', '', ['class' => 'form-control']) ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <?= Html::label('Heure de fin', 'heure_fin', ['class' => 'control-label']) ?>
                <?= Html::input('time', 'heure_fin', '', ['class' => 'form-control']) ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <?= Html::label('Date', 'date_input', ['class' => 'control-label']) ?>
                <?= Html::input('date', 'date', $date, ['class' => 'form-control']) ?>
            </div>
        </div>
    </div>

    <?php if (empty($etudiants)): ?>
        <div class="alert alert-warning">
            Aucun étudiant trouvé dans cette classe.
        </div>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Statut</th>
                    <th>Remarque</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $etudiant): ?>
                    <?php
                    $presenceExistante = isset($presencesExistantes[$etudiant->id]) ? $presencesExistantes[$etudiant->id] : null;
                    $statutParDefaut = $presenceExistante ? $presenceExistante->statut : Presence::STATUT_PRESENT;
                    $remarqueParDefaut = $presenceExistante ? $presenceExistante->remarque : '';
                    ?>
                    <tr>
                        <td><?= Html::encode($etudiant->nomComplet) ?></td>
                        <td>
                            <?= Html::dropDownList(
                                "presences[{$etudiant->id}][statut]",
                                $statutParDefaut,
                                Presence::getStatutLabels(),
                                ['class' => 'form-control']
                            ) ?>
                        </td>
                        <td>
                            <?= Html::textInput(
                                "presences[{$etudiant->id}][remarque]",
                                $remarqueParDefaut,
                                ['class' => 'form-control', 'placeholder' => 'Remarque optionnelle']
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Enregistrer les présences', ['class' => 'btn btn-success btn-lg']) ?>
        <?= Html::a('Retour', ['enregistrer'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
