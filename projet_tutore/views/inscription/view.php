<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Inscription #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Inscriptions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inscription-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cette inscription ?',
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
                'attribute' => 'preinscription_id',
                'value' => $model->preinscription ? 'Préinscription #' . $model->preinscription->id : 'Aucune',
            ],
            [
                'attribute' => 'classe_id',
                'value' => $model->classe ? $model->classe->nom : '',
            ],
            'date_inscription',
            'annee_scolaire',
            [
                'attribute' => 'statut',
                'value' => $model->getStatutLabel(),
            ],
        ],
    ]) ?>

</div>

