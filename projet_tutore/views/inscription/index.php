<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Inscriptions';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inscription-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nouvelle inscription', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'etudiant_id',
                'value' => function($model) {
                    return $model->etudiant ? $model->etudiant->nomComplet : '';
                },
            ],
            [
                'attribute' => 'classe_id',
                'value' => function($model) {
                    return $model->classe ? $model->classe->nom : '';
                },
            ],
            'date_inscription',
            'annee_scolaire',
            [
                'attribute' => 'statut',
                'value' => function($model) {
                    return $model->getStatutLabel();
                },
                'filter' => \app\models\Inscription::getStatutLabels(),
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

