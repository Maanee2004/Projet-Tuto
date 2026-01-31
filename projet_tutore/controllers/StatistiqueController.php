<?php

namespace app\controllers;

use Yii;
use app\models\Presence;
use app\models\Absence;
use app\models\Etudiant;
use app\models\Classe;
use app\models\Matiere;
use yii\web\Controller;
use yii\filters\AccessControl;

/**
 * StatistiqueController génère les statistiques de présences et absences
 */
class StatistiqueController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Affiche les statistiques générales
     */
    public function actionIndex()
    {
        $stats = [];

        // Statistiques par classe
        $classes = Classe::find()->all();
        foreach ($classes as $classe) {
            $etudiants = Etudiant::find()->where(['classe_id' => $classe->id])->all();
            $totalPresences = 0;
            $totalAbsences = 0;

            foreach ($etudiants as $etudiant) {
                $presences = Presence::find()
                    ->where(['etudiant_id' => $etudiant->id])
                    ->andWhere(['statut' => Presence::STATUT_PRESENT])
                    ->count();
                $absences = Presence::find()
                    ->where(['etudiant_id' => $etudiant->id])
                    ->andWhere(['statut' => Presence::STATUT_ABSENT])
                    ->count();

                $totalPresences += $presences;
                $totalAbsences += $absences;
            }

            $stats['classes'][] = [
                'classe' => $classe,
                'total_presences' => $totalPresences,
                'total_absences' => $totalAbsences,
                'taux_presence' => ($totalPresences + $totalAbsences) > 0 
                    ? round(($totalPresences / ($totalPresences + $totalAbsences)) * 100, 2) 
                    : 0,
            ];
        }

        // Statistiques par matière
        $matieres = Matiere::find()->all();
        foreach ($matieres as $matiere) {
            $presences = Presence::find()
                ->where(['matiere_id' => $matiere->id])
                ->andWhere(['statut' => Presence::STATUT_PRESENT])
                ->count();
            $absences = Presence::find()
                ->where(['matiere_id' => $matiere->id])
                ->andWhere(['statut' => Presence::STATUT_ABSENT])
                ->count();

            $stats['matieres'][] = [
                'matiere' => $matiere,
                'total_presences' => $presences,
                'total_absences' => $absences,
                'taux_presence' => ($presences + $absences) > 0 
                    ? round(($presences / ($presences + $absences)) * 100, 2) 
                    : 0,
            ];
        }

        // Statistiques par étudiant
        if (Yii::$app->user->identity->role === 'etudiant') {
            $etudiant = Etudiant::findOne(['user_id' => Yii::$app->user->id]);
            if ($etudiant) {
                $presences = Presence::find()
                    ->where(['etudiant_id' => $etudiant->id])
                    ->andWhere(['statut' => Presence::STATUT_PRESENT])
                    ->count();
                $absences = Presence::find()
                    ->where(['etudiant_id' => $etudiant->id])
                    ->andWhere(['statut' => Presence::STATUT_ABSENT])
                    ->count();
                $retards = Presence::find()
                    ->where(['etudiant_id' => $etudiant->id])
                    ->andWhere(['statut' => Presence::STATUT_RETARD])
                    ->count();

                $stats['etudiant'] = [
                    'etudiant' => $etudiant,
                    'total_presences' => $presences,
                    'total_absences' => $absences,
                    'total_retards' => $retards,
                    'taux_presence' => ($presences + $absences) > 0 
                        ? round(($presences / ($presences + $absences)) * 100, 2) 
                        : 0,
                ];
            }
        }

        return $this->render('index', [
            'stats' => $stats,
        ]);
    }

    /**
     * Génère un rapport détaillé pour un étudiant
     */
    public function actionRapportEtudiant($id)
    {
        $etudiant = Etudiant::findOne($id);
        if (!$etudiant) {
            throw new \yii\web\NotFoundHttpException('Étudiant non trouvé.');
        }

        $presences = Presence::find()
            ->where(['etudiant_id' => $id])
            ->orderBy(['date' => SORT_DESC])
            ->all();

        $absences = Absence::find()
            ->where(['etudiant_id' => $id])
            ->orderBy(['date_debut' => SORT_DESC])
            ->all();

        return $this->render('rapport-etudiant', [
            'etudiant' => $etudiant,
            'presences' => $presences,
            'absences' => $absences,
        ]);
    }

    /**
     * Génère un rapport pour une classe
     */
    public function actionRapportClasse($id)
    {
        $classe = Classe::findOne($id);
        if (!$classe) {
            throw new \yii\web\NotFoundHttpException('Classe non trouvée.');
        }

        $etudiants = Etudiant::find()->where(['classe_id' => $id])->all();
        $rapports = [];

        foreach ($etudiants as $etudiant) {
            $presences = Presence::find()
                ->where(['etudiant_id' => $etudiant->id])
                ->andWhere(['statut' => Presence::STATUT_PRESENT])
                ->count();
            $absences = Presence::find()
                ->where(['etudiant_id' => $etudiant->id])
                ->andWhere(['statut' => Presence::STATUT_ABSENT])
                ->count();

            $rapports[] = [
                'etudiant' => $etudiant,
                'presences' => $presences,
                'absences' => $absences,
                'taux_presence' => ($presences + $absences) > 0 
                    ? round(($presences / ($presences + $absences)) * 100, 2) 
                    : 0,
            ];
        }

        return $this->render('rapport-classe', [
            'classe' => $classe,
            'rapports' => $rapports,
        ]);
    }
}
