<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Préinscriptions';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="preinscription-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nouvelle préinscription', ['create'], ['class' => 'btn btn-success']) ?>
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
            'date_preinscription',
            [
                'attribute' => 'statut',
                'value' => function($model) {
                    return $model->getStatutLabel();
                },
                'filter' => \app\models\Preinscription::getStatutLabels(),
                'contentOptions' => function($model) {
                    $class = '';
                    if ($model->statut === \app\models\Preinscription::STATUT_VALIDEE) {
                        $class = 'success';
                    } elseif ($model->statut === \app\models\Preinscription::STATUT_REFUSEE) {
                        $class = 'danger';
                    } else {
                        $class = 'warning';
                    }
                    return ['class' => $class];
                },
            ],
            'date_validation',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

