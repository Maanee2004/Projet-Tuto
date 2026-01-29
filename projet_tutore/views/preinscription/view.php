<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Préinscription #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Préinscriptions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="preinscription-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php if (Yii::$app->user->identity->role === 'admin' && $model->statut === \app\models\Preinscription::STATUT_EN_ATTENTE): ?>
            <?= Html::a('Valider', ['valider', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => 'Valider cette préinscription ? Une inscription sera créée automatiquement.',
                    'method' => 'post',
                ],
            ]) ?>
            <?= Html::a('Refuser', ['refuser', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Refuser cette préinscription ?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cette préinscription ?',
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
                'attribute' => 'classe_id',
                'value' => $model->classe ? $model->classe->nom : '',
            ],
            'date_preinscription',
            [
                'attribute' => 'statut',
                'value' => $model->getStatutLabel(),
            ],
            [
                'attribute' => 'administrateur_id',
                'value' => $model->administrateur ? $model->administrateur->username : 'Non assigné',
            ],
            'date_validation',
            'remarque',
        ],
    ]) ?>

</div>

