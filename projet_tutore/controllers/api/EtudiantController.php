<?php

namespace app\controllers\api;

use Yii;
use app\models\Etudiant;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use yii\web\Response;

/**
 * API Controller pour les étudiants
 */
class EtudiantController extends ActiveController
{
    public $modelClass = 'app\models\Etudiant';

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
     * Prépare le data provider avec filtres
     */
    public function prepareDataProvider()
    {
        $query = Etudiant::find();

        // Appliquer les filtres de requête
        $params = Yii::$app->request->queryParams;
        if (isset($params['classe_id'])) {
            $query->andWhere(['classe_id' => $params['classe_id']]);
        }
        if (isset($params['numero_etudiant'])) {
            $query->andWhere(['numero_etudiant' => $params['numero_etudiant']]);
        }
        if (isset($params['search'])) {
            $search = $params['search'];
            $query->andWhere(['or',
                ['like', 'nom', $search],
                ['like', 'prenom', $search],
                ['like', 'numero_etudiant', $search],
            ]);
        }

        return new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => isset($params['pageSize']) ? $params['pageSize'] : 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'nom' => SORT_ASC,
                    'prenom' => SORT_ASC,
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
        
        // Seuls les admins peuvent créer, modifier ou supprimer
        if (in_array($action, ['create', 'update', 'delete']) && $user->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Vous n\'avez pas la permission d\'effectuer cette action.');
        }
    }
}

