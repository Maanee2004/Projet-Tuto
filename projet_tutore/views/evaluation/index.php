<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Évaluations';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="evaluation-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nouvelle évaluation', ['create'], ['class' => 'btn btn-success']) ?>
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
                'label' => 'Classe',
                'attribute' => 'classe_id',
                'value' => function($model) {
                    return $model->etudiant && $model->etudiant->classe ? $model->etudiant->classe->nom : '';
                },
                'filter' => \yii\helpers\ArrayHelper::map(\app\models\Classe::find()->all(), 'id', 'nom'),
            ],
            [
                'attribute' => 'matiere_id',
                'value' => function($model) {
                    return $model->matiere ? $model->matiere->nom : '';
                },
            ],
            [
                'attribute' => 'type',
                'value' => function($model) {
                    return $model->getTypeLabel();
                },
                'filter' => \app\models\Evaluation::getTypeLabels(),
            ],
            [
                'attribute' => 'note',
                'value' => function($model) {
                    return $model->note . ' / ' . $model->note_sur;
                },
            ],
            'date_evaluation',
            'coefficient',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

