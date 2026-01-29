<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Paiement #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Paiements', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="paiement-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer ce paiement ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'inscription_id',
                'value' => $model->inscription && $model->inscription->etudiant 
                    ? 'Inscription #' . $model->inscription_id . ' - ' . $model->inscription->etudiant->nomComplet
                    : 'Inscription #' . $model->inscription_id,
            ],
            [
                'attribute' => 'montant',
                'value' => number_format($model->montant, 2, ',', ' ') . ' FCFA',
            ],
            'date_paiement',
            [
                'attribute' => 'type',
                'value' => $model->getTypeLabel(),
            ],
            [
                'attribute' => 'mode_paiement',
                'value' => $model->mode_paiement ? (\app\models\Paiement::getModePaiementLabels()[$model->mode_paiement] ?? $model->mode_paiement) : '',
            ],
            'reference',
            [
                'attribute' => 'statut',
                'value' => $model->getStatutLabel(),
            ],
            'remarque',
        ],
    ]) ?>

</div>

