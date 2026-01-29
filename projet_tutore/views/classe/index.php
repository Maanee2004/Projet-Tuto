<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Classes';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="classe-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nouvelle classe', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'nom',
            'niveau',
            'annee_scolaire',
            [
                'label' => 'Nombre d\'étudiants',
                'value' => function($model) {
                    return $model->getEtudiants()->count();
                },
            ],
            'description',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

