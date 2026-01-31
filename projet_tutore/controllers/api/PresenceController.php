<?php

namespace app\controllers\api;

use Yii;
use app\models\Presence;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\AccessControl;
use yii\filters\Cors;
use yii\web\Response;

/**
 * API Controller pour les présences
 */
class PresenceController extends ActiveController
{
    public $modelClass = 'app\models\Presence';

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
        
        // Personnaliser l'action index pour filtrer selon le rôle
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];
        
        return $actions;
    }

    /**
     * Prépare le data provider avec filtres selon le rôle
     */
    public function prepareDataProvider()
    {
        $user = Yii::$app->user->identity;
        $query = Presence::find();

        // Si c'est un étudiant, filtrer ses propres présences
        if ($user->role === 'etudiant') {
            $etudiant = \app\models\Etudiant::findOne(['user_id' => $user->id]);
            if ($etudiant) {
                $query->andWhere(['etudiant_id' => $etudiant->id]);
            }
        }
        // Si c'est un enseignant, filtrer ses propres enregistrements
        elseif ($user->role === 'enseignant') {
            $enseignant = \app\models\Enseignant::findOne(['user_id' => $user->id]);
            if ($enseignant) {
                $query->andWhere(['enseignant_id' => $enseignant->id]);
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
        if (isset($params['date'])) {
            $query->andWhere(['date' => $params['date']]);
        }
        if (isset($params['statut'])) {
            $query->andWhere(['statut' => $params['statut']]);
        }

        return new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => isset($params['pageSize']) ? $params['pageSize'] : 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'date' => SORT_DESC,
                ]
            ],
        ]);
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
        
        // Les étudiants ne peuvent que consulter leurs propres présences
        if ($action === 'update' && $user->role === 'etudiant') {
            throw new \yii\web\ForbiddenHttpException('Vous n\'avez pas la permission de modifier.');
        }
    }
}

