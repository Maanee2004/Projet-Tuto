<?php

use yii\helpers\Html;

$this->title = 'Accueil';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-index">
    <div class="jumbotron">
        <h1>Bienvenue dans le système de gestion des présences</h1>
        <p class="lead">Gérez facilement les présences et absences des étudiants.</p>
    </div>

    <div class="body-content">
        <div class="row">
            <div class="col-lg-4">
                <h2>Présences</h2>
                <p>Consultez et enregistrez les présences des étudiants pour chaque cours.</p>
                <p><?= Html::a('Gérer les présences &raquo;', ['presence/index'], ['class' => 'btn btn-primary']) ?></p>
            </div>
            <div class="col-lg-4">
                <h2>Absences</h2>
                <p>Gérez les absences et validez les justificatifs des étudiants.</p>
                <p><?= Html::a('Gérer les absences &raquo;', ['absence/index'], ['class' => 'btn btn-primary']) ?></p>
            </div>
            <div class="col-lg-4">
                <h2>Statistiques</h2>
                <p>Consultez les statistiques de présence par classe, matière ou étudiant.</p>
                <p><?= Html::a('Voir les statistiques &raquo;', ['statistique/index'], ['class' => 'btn btn-primary']) ?></p>
            </div>
        </div>
    </div>
</div>
