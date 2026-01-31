<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Absence #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Absences', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="absence-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Modifier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php if (in_array(Yii::$app->user->identity->role, ['admin', 'enseignant'])): ?>
            <?php if ($model->statut_justificatif === \app\models\Absence::STATUT_EN_ATTENTE): ?>
                <?= Html::a('Valider', ['valider-justificatif', 'id' => $model->id, 'statut' => \app\models\Absence::STATUT_VALIDE], [
                    'class' => 'btn btn-success',
                    'data' => [
                        'confirm' => 'Valider ce justificatif ?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a('Refuser', ['valider-justificatif', 'id' => $model->id, 'statut' => \app\models\Absence::STATUT_REFUSE], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Refuser ce justificatif ?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
        <?php endif; ?>
        <?= Html::a('Supprimer', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Êtes-vous sûr de vouloir supprimer cette absence ?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'etudiant_id',
                'value' => $model->etudiant ? $model->etudiant->nomComplet : '',
            ],
            [
                'attribute' => 'matiere_id',
                'value' => $model->matiere ? $model->matiere->nom : '',
            ],
            'date_debut',
            'date_fin',
            'motif',
            'justificatif',
            [
                'attribute' => 'statut_justificatif',
                'value' => $model->getStatutJustificatifLabel(),
            ],
            'date_justificatif',
            'remarque',
        ],
    ]) ?>

</div>
