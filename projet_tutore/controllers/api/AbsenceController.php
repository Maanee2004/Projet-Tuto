<?php

namespace app\controllers\api;

use Yii;
use app\models\Absence;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use yii\web\Response;

/**
 * API Controller pour les absences
 */
class AbsenceController extends ActiveController
{
    public $modelClass = 'app\models\Absence';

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
     * Actions disponibles
     */
    public function actions()
    {
        $actions = parent::actions();
        
        // Personnaliser l'action index
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];
        
        return $actions;
    }

    /**
     * Prépare le data provider avec filtres selon le rôle
     */
    public function prepareDataProvider()
    {
        $user = Yii::$app->user->identity;
        $query = Absence::find();

        // Si c'est un étudiant, filtrer ses propres absences
        if ($user->role === 'etudiant') {
            $etudiant = \app\models\Etudiant::findOne(['user_id' => $user->id]);
            if ($etudiant) {
                $query->andWhere(['etudiant_id' => $etudiant->id]);
            }
        }

        // Appliquer les filtres de requête
        $params = Yii::$app->request->queryParams;
        if (isset($params['etudiant_id'])) {
            $query->andWhere(['etudiant_id' => $params['etudiant_id']]);
        }
        if (isset($params['matiere_id'])) {
            $query->andWhere(['matiere_id' => $params['matiere_id']]);
        }
        if (isset($params['statut_justificatif'])) {
            $query->andWhere(['statut_justificatif' => $params['statut_justificatif']]);
        }
        if (isset($params['date_debut'])) {
            $query->andWhere(['>=', 'date_debut', $params['date_debut']]);
        }
        if (isset($params['date_fin'])) {
            $query->andWhere(['<=', 'date_fin', $params['date_fin']]);
        }

        return new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => isset($params['pageSize']) ? $params['pageSize'] : 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'date_debut' => SORT_DESC,
                ]
            ],
        ]);
    }

    /**
     * Action personnalisée pour valider un justificatif
     */
    public function actionValiderJustificatif($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
        
        // Seuls les admins et enseignants peuvent valider
        if (!in_array($user->role, ['admin', 'enseignant'])) {
            throw new \yii\web\ForbiddenHttpException('Vous n\'avez pas la permission de valider les justificatifs.');
        }

        $params = Yii::$app->request->post();
        $statut = isset($params['statut']) ? $params['statut'] : Absence::STATUT_VALIDE;
        
        if (!in_array($statut, [Absence::STATUT_VALIDE, Absence::STATUT_REFUSE])) {
            throw new \yii\web\BadRequestHttpException('Statut invalide.');
        }

        $model->statut_justificatif = $statut;
        $model->date_justificatif = date('Y-m-d');
        if (isset($params['remarque'])) {
            $model->remarque = $params['remarque'];
        }

        if ($model->save()) {
            return ['success' => true, 'message' => 'Justificatif validé avec succès.', 'data' => $model];
        } else {
            return ['success' => false, 'errors' => $model->errors];
        }
    }

    /**
     * Vérifie l'accès
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        $user = Yii::$app->user->identity;
        
        // Seuls les admins peuvent supprimer
        if ($action === 'delete' && $user->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Vous n\'avez pas la permission de supprimer.');
        }
        
        // Les étudiants ne peuvent modifier que leurs propres absences
        if ($action === 'update' && $user->role === 'etudiant' && $model) {
            $etudiant = \app\models\Etudiant::findOne(['user_id' => $user->id]);
            if ($etudiant && $model->etudiant_id !== $etudiant->id) {
                throw new \yii\web\ForbiddenHttpException('Vous ne pouvez modifier que vos propres absences.');
            }
        }
    }
}

