<?php
use yii\helpers\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="wrap">
    <?php
    NavBar::begin([
        'brandLabel' => 'Gestion des Présences',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-lg navbar-dark bg-dark',
        ],
    ]);
    
    $menuItems = [];
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Connexion', 'url' => ['/site/login']];
    } else {
        $menuItems[] = ['label' => 'Accueil', 'url' => ['/site/index']];
        
        // Menu pour les administrateurs
        if (Yii::$app->user->identity->role === 'admin') {
            $menuItems[] = ['label' => 'Utilisateurs', 'url' => ['/user/index']];
            $menuItems[] = ['label' => 'Étudiants', 'url' => ['/etudiant/index']];
            $menuItems[] = ['label' => 'Enseignants', 'url' => ['/enseignant/index']];
            $menuItems[] = ['label' => 'Classes', 'url' => ['/classe/index']];
            $menuItems[] = ['label' => 'Matières', 'url' => ['/matiere/index']];
            $menuItems[] = ['label' => 'Emploi du Temps', 'url' => ['/emploi-du-temps/index']];
            $menuItems[] = ['label' => 'Préinscriptions', 'url' => ['/preinscription/index']];
            $menuItems[] = ['label' => 'Inscriptions', 'url' => ['/inscription/index']];
            $menuItems[] = ['label' => 'Paiements', 'url' => ['/paiement/index']];
            $menuItems[] = ['label' => 'Évaluations', 'url' => ['/evaluation/index']];
        }
        
        // Menu pour les enseignants
        if (Yii::$app->user->identity->role === 'enseignant') {
            $menuItems[] = ['label' => 'Enregistrer Présences', 'url' => ['/presence/enregistrer']];
            $menuItems[] = ['label' => 'Emploi du Temps', 'url' => ['/emploi-du-temps/index']];
            $menuItems[] = ['label' => 'Évaluations', 'url' => ['/evaluation/index']];
        }
        
        // Menu commun
        $menuItems[] = ['label' => 'Présences', 'url' => ['/presence/index']];
        $menuItems[] = ['label' => 'Absences', 'url' => ['/absence/index']];
        $menuItems[] = ['label' => 'Statistiques', 'url' => ['/statistique/index']];
        
        // Menu pour étudiants
        if (Yii::$app->user->identity->role === 'etudiant') {
            $menuItems[] = ['label' => 'Mon Emploi du Temps', 'url' => ['/emploi-du-temps/index']];
            $menuItems[] = ['label' => 'Mes Notes', 'url' => ['/evaluation/index']];
        }
        
        $menuItems[] = '<li class="nav-item">'
            . Html::beginForm(['/site/logout'], 'post')
            . Html::submitButton(
                'Déconnexion (' . Yii::$app->user->identity->username . ')',
                ['class' => 'btn btn-link logout']
            )
            . Html::endForm()
            . '</li>';
    }
    
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ml-auto'],
        'items' => $menuItems,
    ]);
    NavBar::end();
    ?>

    <div class="container">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Yii::$app->session->getFlash('success') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= Yii::$app->session->getFlash('error') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p class="pull-left">&copy; Gestion Universitaire <?= date('Y') ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
