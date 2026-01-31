<?php

use yii\helpers\Html;

$this->title = 'Rapport - ' . $classe->nom;
$this->params['breadcrumbs'][] = ['label' => 'Statistiques', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="statistique-rapport-classe">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card mb-4">
        <div class="card-header">
            <h3>Informations de la classe</h3>
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> <?= Html::encode($classe->nom) ?></p>
            <p><strong>Niveau :</strong> <?= Html::encode($classe->niveau) ?></p>
            <p><strong>Année scolaire :</strong> <?= Html::encode($classe->annee_scolaire) ?></p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3>Statistiques par étudiant</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Numéro étudiant</th>
                        <th>Présences</th>
                        <th>Absences</th>
                        <th>Taux de présence</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rapports as $rapport): ?>
                        <tr>
                            <td><?= Html::encode($rapport['etudiant']->nomComplet) ?></td>
                            <td><?= Html::encode($rapport['etudiant']->numero_etudiant) ?></td>
                            <td><?= $rapport['presences'] ?></td>
                            <td><?= $rapport['absences'] ?></td>
                            <td><?= $rapport['taux_presence'] ?>%</td>
                            <td>
                                <?= Html::a('Voir le rapport', ['rapport-etudiant', 'id' => $rapport['etudiant']->id], ['class' => 'btn btn-sm btn-primary']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
