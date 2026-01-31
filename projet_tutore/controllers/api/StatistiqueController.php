<?php

namespace app\controllers\api;

use Yii;
use app\models\Presence;
use app\models\Absence;
use app\models\Etudiant;
use yii\rest\Controller;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use yii\web\Response;

/**
 * API Controller pour les statistiques
 */
class StatistiqueController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        // Configuration CORS
        $behaviors['cors'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => true,
                'Access-Control-Max-Age' => 86400,
            ],
        ];

        // Authentification par token Bearer
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['options'],
        ];

        // Format de réponse JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        return $behaviors;
    }

    /**
     * Statistiques générales
     * GET /api/statistique
     */
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        $params = Yii::$app->request->queryParams;
        
        $dateDebut = isset($params['date_debut']) ? $params['date_debut'] : date('Y-m-01');
        $dateFin = isset($params['date_fin']) ? $params['date_fin'] : date('Y-m-d');
        $classeId = isset($params['classe_id']) ? $params['classe_id'] : null;
        $matiereId = isset($params['matiere_id']) ? $params['matiere_id'] : null;

        $queryPresence = Presence::find()
            ->where(['between', 'date', $dateDebut, $dateFin]);
        
        $queryAbsence = Absence::find()
            ->where(['between', 'date_debut', $dateDebut, $dateFin]);

        // Filtrer selon le rôle
        if ($user->role === 'etudiant') {
            $etudiant = Etudiant::findOne(['user_id' => $user->id]);
            if ($etudiant) {
                $queryPresence->andWhere(['etudiant_id' => $etudiant->id]);
                $queryAbsence->andWhere(['etudiant_id' => $etudiant->id]);
            }
        } elseif ($user->role === 'enseignant') {
            $enseignant = \app\models\Enseignant::findOne(['user_id' => $user->id]);
            if ($enseignant) {
                $queryPresence->andWhere(['enseignant_id' => $enseignant->id]);
            }
        }

        if ($classeId) {
            $etudiantsIds = Etudiant::find()->select('id')->where(['classe_id' => $classeId])->column();
            $queryPresence->andWhere(['in', 'etudiant_id', $etudiantsIds]);
            $queryAbsence->andWhere(['in', 'etudiant_id', $etudiantsIds]);
        }

        if ($matiereId) {
            $queryPresence->andWhere(['matiere_id' => $matiereId]);
            $queryAbsence->andWhere(['matiere_id' => $matiereId]);
        }

        $totalPresences = $queryPresence->count();
        $presents = (clone $queryPresence)->andWhere(['statut' => Presence::STATUT_PRESENT])->count();
        $absents = (clone $queryPresence)->andWhere(['statut' => Presence::STATUT_ABSENT])->count();
        $retards = (clone $queryPresence)->andWhere(['statut' => Presence::STATUT_RETARD])->count();
        $excuses = (clone $queryPresence)->andWhere(['statut' => Presence::STATUT_EXCUSE])->count();

        $totalAbsences = $queryAbsence->count();
        $absencesValidees = (clone $queryAbsence)->andWhere(['statut_justificatif' => Absence::STATUT_VALIDE])->count();
        $absencesRefusees = (clone $queryAbsence)->andWhere(['statut_justificatif' => Absence::STATUT_REFUSE])->count();
        $absencesEnAttente = (clone $queryAbsence)->andWhere(['statut_justificatif' => Absence::STATUT_EN_ATTENTE])->count();

        return [
            'success' => true,
            'data' => [
                'periode' => [
                    'date_debut' => $dateDebut,
                    'date_fin' => $dateFin,
                ],
                'presences' => [
                    'total' => $totalPresences,
                    'presents' => $presents,
                    'absents' => $absents,
                    'retards' => $retards,
                    'excuses' => $excuses,
                    'taux_presence' => $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 0,
                ],
                'absences' => [
                    'total' => $totalAbsences,
                    'validees' => $absencesValidees,
                    'refusees' => $absencesRefusees,
                    'en_attente' => $absencesEnAttente,
                ],
            ],
        ];
    }

    /**
     * Statistiques par étudiant
     * GET /api/statistique/etudiant?id={etudiant_id}
     */
    public function actionEtudiant($id)
    {
        $etudiant = Etudiant::findOne($id);
        if (!$etudiant) {
            throw new \yii\web\NotFoundHttpException('Étudiant non trouvé.');
        }

        $user = Yii::$app->user->identity;
        
        // Vérifier les permissions
        if ($user->role === 'etudiant') {
            $etudiantUser = Etudiant::findOne(['user_id' => $user->id]);
            if (!$etudiantUser || $etudiantUser->id !== $etudiant->id) {
                throw new \yii\web\ForbiddenHttpException('Vous ne pouvez consulter que vos propres statistiques.');
            }
        }

        $params = Yii::$app->request->queryParams;
        $dateDebut = isset($params['date_debut']) ? $params['date_debut'] : date('Y-m-01');
        $dateFin = isset($params['date_fin']) ? $params['date_fin'] : date('Y-m-d');
        $matiereId = isset($params['matiere_id']) ? $params['matiere_id'] : null;

        $queryPresence = Presence::find()
            ->where(['etudiant_id' => $id])
            ->andWhere(['between', 'date', $dateDebut, $dateFin]);

        $queryAbsence = Absence::find()
            ->where(['etudiant_id' => $id])
            ->andWhere(['between', 'date_debut', $dateDebut, $dateFin]);

        if ($matiereId) {
            $queryPresence->andWhere(['matiere_id' => $matiereId]);
            $queryAbsence->andWhere(['matiere_id' => $matiereId]);
        }

        $totalPresences = $queryPresence->count();
        $presents = (clone $queryPresence)->andWhere(['statut' => Presence::STATUT_PRESENT])->count();
        $absents = (clone $queryPresence)->andWhere(['statut' => Presence::STATUT_ABSENT])->count();
        $retards = (clone $queryPresence)->andWhere(['statut' => Presence::STATUT_RETARD])->count();

        return [
            'success' => true,
            'data' => [
                'etudiant' => [
                    'id' => $etudiant->id,
                    'nom' => $etudiant->nom,
                    'prenom' => $etudiant->prenom,
                    'numero_etudiant' => $etudiant->numero_etudiant,
                ],
                'periode' => [
                    'date_debut' => $dateDebut,
                    'date_fin' => $dateFin,
                ],
                'statistiques' => [
                    'total_presences' => $totalPresences,
                    'presents' => $presents,
                    'absents' => $absents,
                    'retards' => $retards,
                    'taux_presence' => $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 0,
                ],
            ],
        ];
    }
}

