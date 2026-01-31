<?php

use yii\helpers\Html;

$this->title = 'Statistiques';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="statistique-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (isset($stats['etudiant'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h3>Mes statistiques</h3>
            </div>
            <div class="card-body">
                <p><strong>Étudiant :</strong> <?= Html::encode($stats['etudiant']['etudiant']->nomComplet) ?></p>
                <p><strong>Présences :</strong> <?= $stats['etudiant']['total_presences'] ?></p>
                <p><strong>Absences :</strong> <?= $stats['etudiant']['total_absences'] ?></p>
                <p><strong>Retards :</strong> <?= $stats['etudiant']['total_retards'] ?></p>
                <p><strong>Taux de présence :</strong> <?= $stats['etudiant']['taux_presence'] ?>%</p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($stats['classes'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h3>Statistiques par classe</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Classe</th>
                            <th>Présences</th>
                            <th>Absences</th>
                            <th>Taux de présence</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['classes'] as $stat): ?>
                            <tr>
                                <td><?= Html::encode($stat['classe']->nom) ?></td>
                                <td><?= $stat['total_presences'] ?></td>
                                <td><?= $stat['total_absences'] ?></td>
                                <td><?= $stat['taux_presence'] ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($stats['matieres'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h3>Statistiques par matière</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Matière</th>
                            <th>Présences</th>
                            <th>Absences</th>
                            <th>Taux de présence</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['matieres'] as $stat): ?>
                            <tr>
                                <td><?= Html::encode($stat['matiere']->nom) ?></td>
                                <td><?= $stat['total_presences'] ?></td>
                                <td><?= $stat['total_absences'] ?></td>
                                <td><?= $stat['taux_presence'] ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>
