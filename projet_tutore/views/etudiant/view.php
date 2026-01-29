<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Étudiant #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Étudiants', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="etudiant-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cet étudiant ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'value' => $model->user ? $model->user->username : 'Aucun compte utilisateur',
            ],
            'nom',
            'prenom',
            'numero_etudiant',
            'matricule',
            [
                'attribute' => 'classe_id',
                'value' => $model->classe ? $model->classe->nom : '',
            ],
            'date_naissance',
            'email',
            'telephone',
        ],
    ]) ?>

</div>

