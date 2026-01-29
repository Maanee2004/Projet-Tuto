<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Évaluation #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Évaluations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="evaluation-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cette évaluation ?',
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
                'label' => 'Classe',
                'value' => $model->etudiant && $model->etudiant->classe ? $model->etudiant->classe->nom : '',
            ],
            [
                'attribute' => 'matiere_id',
                'value' => $model->matiere ? $model->matiere->nom : '',
            ],
            [
                'attribute' => 'type',
                'value' => $model->getTypeLabel(),
            ],
            [
                'attribute' => 'note',
                'value' => $model->note . ' / ' . $model->note_sur . ' (soit ' . number_format($model->getNoteSur20(), 2) . ' / 20)',
            ],
            'date_evaluation',
            'coefficient',
            'appreciation',
        ],
    ]) ?>

</div>

