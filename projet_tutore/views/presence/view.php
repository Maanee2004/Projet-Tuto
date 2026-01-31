<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Présences', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="presence-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cette présence ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'etudiant_id',
                'value' => $model->etudiant ? $model->etudiant->nomComplet : '',
            ],
            [
                'attribute' => 'matiere_id',
                'value' => $model->matiere ? $model->matiere->nom : '',
            ],
            [
                'attribute' => 'enseignant_id',
                'value' => $model->enseignant ? $model->enseignant->nomComplet : '',
            ],
            'date',
            'heure_debut',
            'heure_fin',
            [
                'attribute' => 'statut',
                'value' => $model->getStatutLabel(),
            ],
            'remarque',
        ],
    ]) ?>

</div>
