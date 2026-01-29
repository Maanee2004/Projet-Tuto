<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Utilisateur #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Utilisateurs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cet utilisateur ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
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
            ],
            [
                'label' => 'Profil Enseignant',
                'value' => $model->enseignant ? $model->enseignant->nomComplet : 'Aucun',
            ],
            [
                'label' => 'Profil Étudiant',
                'value' => $model->etudiant ? $model->etudiant->nomComplet : 'Aucun',
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>

