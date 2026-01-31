<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Présences';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="presence-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Créer une présence', ['create'], ['class' => 'btn btn-success']) ?>
        <?php if (Yii::$app->user->identity->role === 'enseignant'): ?>
            <?= Html::a('Enregistrer les présences', ['enregistrer'], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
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
            [
                'attribute' => 'enseignant_id',
                'value' => function($model) {
                    return $model->enseignant ? $model->enseignant->nomComplet : '';
                },
            ],
            'date',
            'heure_debut',
            'heure_fin',
            [
                'attribute' => 'statut',
                'value' => function($model) {
                    return $model->getStatutLabel();
                },
                'filter' => \app\models\Presence::getStatutLabels(),
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
