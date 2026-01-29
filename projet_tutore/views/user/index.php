<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Utilisateurs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nouvel utilisateur', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'username',
            'email',
            [
                'attribute' => 'role',
                'value' => function($model) {
                    $roles = [
                        'admin' => 'Administrateur',
                        'enseignant' => 'Enseignant',
                        'etudiant' => 'Étudiant',
                    ];
                    return $roles[$model->role] ?? $model->role;
                },
                'filter' => [
                    'admin' => 'Administrateur',
                    'enseignant' => 'Enseignant',
                    'etudiant' => 'Étudiant',
                ],
            ],
            [
                'label' => 'Profil',
                'value' => function($model) {
                    if ($model->enseignant) {
                        return 'Enseignant: ' . $model->enseignant->nomComplet;
                    } elseif ($model->etudiant) {
                        return 'Étudiant: ' . $model->etudiant->nomComplet;
                    }
                    return 'Aucun profil';
                },
            ],
            'created_at:datetime',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

