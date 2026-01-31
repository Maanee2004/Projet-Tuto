<?php

use yii\helpers\Html;

$this->title = 'Rapport - ' . $etudiant->nomComplet;
$this->params['breadcrumbs'][] = ['label' => 'Statistiques', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="statistique-rapport-etudiant">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card mb-4">
        <div class="card-header">
            <h3>Informations de l'étudiant</h3>
        </div>
        <div class="card-body">
            <p><strong>Nom complet :</strong> <?= Html::encode($etudiant->nomComplet) ?></p>
            <p><strong>Numéro étudiant :</strong> <?= Html::encode($etudiant->numero_etudiant) ?></p>
            <p><strong>Classe :</strong> <?= Html::encode($etudiant->classe->nom) ?></p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3>Présences</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Matière</th>
                        <th>Enseignant</th>
                        <th>Heure début</th>
                        <th>Heure fin</th>
                        <th>Statut</th>
                        <th>Remarque</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($presences as $presence): ?>
                        <tr>
                            <td><?= Html::encode($presence->date) ?></td>
                            <td><?= Html::encode($presence->matiere->nom) ?></td>
                            <td><?= Html::encode($presence->enseignant->nomComplet) ?></td>
                            <td><?= Html::encode($presence->heure_debut) ?></td>
                            <td><?= Html::encode($presence->heure_fin) ?></td>
                            <td><?= Html::encode($presence->getStatutLabel()) ?></td>
                            <td><?= Html::encode($presence->remarque) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3>Absences</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Matière</th>
                        <th>Motif</th>
                        <th>Justificatif</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absences as $absence): ?>
                        <tr>
                            <td><?= Html::encode($absence->date_debut) ?></td>
                            <td><?= Html::encode($absence->date_fin) ?></td>
                            <td><?= Html::encode($absence->matiere->nom) ?></td>
                            <td><?= Html::encode($absence->motif) ?></td>
                            <td><?= Html::encode($absence->justificatif) ?></td>
                            <td><?= Html::encode($absence->getStatutJustificatifLabel()) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
