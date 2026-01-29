<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Emploi du Temps';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="emploi-du-temps-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Ajouter un cours', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'classe_id',
                'value' => function($model) {
                    return $model->classe ? $model->classe->nom : '';
                },
            ],
            [
                'attribute' => 'matiere_id',
                'value' => function($model) {
                    return $model->matiere ? $model->matiere->nom : '';
                },
            ],
            [
                'attribute' => 'enseignant_id',
                'value' => function($model) {
                    return $model->enseignant ? $model->enseignant->nomComplet : '';
                },
            ],
            [
                'attribute' => 'jour',
                'value' => function($model) {
                    return $model->getJourLabel();
                },
                'filter' => \app\models\EmploiDuTemps::getJourLabels(),
            ],
            'heure_debut',
            'heure_fin',
            'salle',
            'annee_scolaire',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>

