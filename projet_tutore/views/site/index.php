<?php

use yii\helpers\Html;

$this->title = 'Accueil';
$this->params['breadcrumbs'][] = $this->title;

$role = Yii::$app->user->identity->role;
?>
<div class="site-index">
    <div class="jumbotron bg-primary text-white">
        <h1>Bienvenue dans le Système de Gestion Universitaire</h1>
        <p class="lead">Plateforme complète de gestion des préinscriptions, inscriptions, présences, évaluations et comptabilité.</p>
    </div>

    <?php if ($role === 'admin'): ?>
        <!-- Tableau de bord Administrateur -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Préinscriptions en attente</h5>
                        <h2 class="card-text"><?= isset($stats['preinscriptions_en_attente']) ? $stats['preinscriptions_en_attente'] : 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Inscriptions</h5>
                        <h2 class="card-text"><?= isset($stats['inscriptions']) ? $stats['inscriptions'] : 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Paiements</h5>
                        <h2 class="card-text"><?= isset($stats['paiements']) ? $stats['paiements'] : 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-secondary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Étudiants</h5>
                        <h2 class="card-text"><?= isset($stats['etudiants']) ? $stats['etudiants'] : 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="body-content">
            <h2 class="mb-4">Modules de gestion</h2>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Utilisateurs</h3>
                            <p class="card-text">Gérez tous les comptes utilisateurs du système.</p>
                            <?= Html::a('Gérer les utilisateurs &raquo;', ['user/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Étudiants</h3>
                            <p class="card-text">Gérez les étudiants et leurs informations.</p>
                            <?= Html::a('Gérer les étudiants &raquo;', ['etudiant/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Enseignants</h3>
                            <p class="card-text">Gérez les enseignants et leurs informations.</p>
                            <?= Html::a('Gérer les enseignants &raquo;', ['enseignant/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Préinscriptions</h3>
                            <p class="card-text">Gérez les demandes de préinscription et validez les inscriptions des étudiants.</p>
                            <?= Html::a('Gérer les préinscriptions &raquo;', ['preinscription/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Inscriptions</h3>
                            <p class="card-text">Consultez et gérez toutes les inscriptions validées.</p>
                            <?= Html::a('Gérer les inscriptions &raquo;', ['inscription/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Paiements</h3>
                            <p class="card-text">Gérez la comptabilité et suivez les paiements des étudiants.</p>
                            <?= Html::a('Gérer les paiements &raquo;', ['paiement/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Présences</h3>
                            <p class="card-text">Consultez et enregistrez les présences des étudiants.</p>
                            <?= Html::a('Gérer les présences &raquo;', ['presence/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Absences</h3>
                            <p class="card-text">Gérez les absences et validez les justificatifs.</p>
                            <?= Html::a('Gérer les absences &raquo;', ['absence/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Statistiques</h3>
                            <p class="card-text">Consultez les statistiques détaillées du système.</p>
                            <?= Html::a('Voir les statistiques &raquo;', ['statistique/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif ($role === 'enseignant'): ?>
        <!-- Tableau de bord Enseignant -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Mes Matières</h5>
                        <h2 class="card-text"><?= isset($stats['matieres']) ? $stats['matieres'] : 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Évaluations enregistrées</h5>
                        <h2 class="card-text"><?= isset($stats['evaluations']) ? $stats['evaluations'] : 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="body-content">
            <h2 class="mb-4">Mes outils</h2>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Enregistrer Présences</h3>
                            <p class="card-text">Enregistrez rapidement les présences de vos étudiants.</p>
                            <?= Html::a('Enregistrer &raquo;', ['presence/enregistrer'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Emploi du Temps</h3>
                            <p class="card-text">Consultez et gérez votre emploi du temps.</p>
                            <?= Html::a('Voir l\'emploi du temps &raquo;', ['emploi-du-temps/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Évaluations</h3>
                            <p class="card-text">Enregistrez les notes et évaluations de vos étudiants.</p>
                            <?= Html::a('Gérer les évaluations &raquo;', ['evaluation/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Présences</h3>
                            <p class="card-text">Consultez l'historique des présences.</p>
                            <?= Html::a('Voir les présences &raquo;', ['presence/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Absences</h3>
                            <p class="card-text">Gérez les absences et justificatifs.</p>
                            <?= Html::a('Gérer les absences &raquo;', ['absence/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Statistiques</h3>
                            <p class="card-text">Consultez les statistiques de vos classes.</p>
                            <?= Html::a('Voir les statistiques &raquo;', ['statistique/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Tableau de bord Étudiant -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Mes Notes</h5>
                        <h2 class="card-text"><?= isset($stats['evaluations']) ? $stats['evaluations'] : 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Mes Absences</h5>
                        <h2 class="card-text"><?= isset($stats['absences']) ? $stats['absences'] : 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="body-content">
            <h2 class="mb-4">Mes services</h2>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">📅 Mon Emploi du Temps</h3>
                            <p class="card-text">Consultez votre emploi du temps hebdomadaire.</p>
                            <?= Html::a('Voir mon emploi du temps &raquo;', ['emploi-du-temps/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Mes Notes</h3>
                            <p class="card-text">Consultez toutes vos notes et évaluations.</p>
                            <?= Html::a('Voir mes notes &raquo;', ['evaluation/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Mes Présences</h3>
                            <p class="card-text">Consultez votre historique de présence.</p>
                            <?= Html::a('Voir mes présences &raquo;', ['presence/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Mes Absences</h3>
                            <p class="card-text">Consultez vos absences et justificatifs.</p>
                            <?= Html::a('Voir mes absences &raquo;', ['absence/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
