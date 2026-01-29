<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Paiements';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="paiement-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nouveau paiement', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'inscription_id',
                'value' => function($model) {
                    return $model->inscription && $model->inscription->etudiant 
                        ? 'Inscription #' . $model->inscription_id . ' - ' . $model->inscription->etudiant->nomComplet
                        : 'Inscription #' . $model->inscription_id;
                },
            ],
            [
                'attribute' => 'montant',
                'value' => function($model) {
                    return number_format($model->montant, 2, ',', ' ') . ' FCFA';
                },
            ],
            'date_paiement',
            [
                'attribute' => 'type',
                'value' => function($model) {
                    return $model->getTypeLabel();
                },
                'filter' => \app\models\Paiement::getTypeLabels(),
            ],
            [
                'attribute' => 'mode_paiement',
                'value' => function($model) {
                    return $model->mode_paiement ? \app\models\Paiement::getModePaiementLabels()[$model->mode_paiement] ?? $model->mode_paiement : '';
                },
                'filter' => \app\models\Paiement::getModePaiementLabels(),
            ],
            [
                'attribute' => 'statut',
                'value' => function($model) {
                    return $model->getStatutLabel();
                },
                'filter' => \app\models\Paiement::getStatutLabels(),
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

