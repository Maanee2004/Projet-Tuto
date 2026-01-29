<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Classe #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Classes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="classe-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cette classe ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nom',
            'niveau',
            'annee_scolaire',
            'description',
            [
                'label' => 'Nombre d\'étudiants',
                'value' => $model->getEtudiants()->count(),
            ],
        ],
    ]) ?>

</div>

