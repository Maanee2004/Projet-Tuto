<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Étudiants';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="etudiant-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nouvel étudiant', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'nom',
            'prenom',
            'numero_etudiant',
            'matricule',
            [
                'attribute' => 'classe_id',
                'value' => function($model) {
                    return $model->classe ? $model->classe->nom : '';
                },
                'filter' => \yii\helpers\ArrayHelper::map(\app\models\Classe::find()->all(), 'id', 'nom'),
            ],
            'email',
            'telephone',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

