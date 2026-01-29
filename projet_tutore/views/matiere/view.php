<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Matière #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Matières', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="matiere-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cette matière ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nom',
            'code',
            'coefficient',
            [
                'attribute' => 'enseignant_id',
                'value' => $model->enseignant ? $model->enseignant->nomComplet : 'Non assigné',
            ],
            'description',
        ],
    ]) ?>

</div>

