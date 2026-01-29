<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Cours #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Emploi du Temps', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="emploi-du-temps-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer ce cours ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'classe_id',
                'value' => $model->classe ? $model->classe->nom : '',
            ],
            [
                'attribute' => 'matiere_id',
                'value' => $model->matiere ? $model->matiere->nom : '',
            ],
            [
                'attribute' => 'enseignant_id',
                'value' => $model->enseignant ? $model->enseignant->nomComplet : '',
            ],
            [
                'attribute' => 'jour',
                'value' => $model->getJourLabel(),
            ],
            'heure_debut',
            'heure_fin',
            'salle',
            'annee_scolaire',
        ],
    ]) ?>

</div>

