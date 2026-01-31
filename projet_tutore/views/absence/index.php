<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Absences';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="absence-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Créer une absence', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'matiere_id',
                'value' => function($model) {
                    return $model->matiere ? $model->matiere->nom : '';
                },
            ],
            'date_debut',
            'date_fin',
            'motif',
            [
                'attribute' => 'statut_justificatif',
                'value' => function($model) {
                    return $model->getStatutJustificatifLabel();
                },
                'filter' => \app\models\Absence::getStatutJustificatifLabels(),
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
