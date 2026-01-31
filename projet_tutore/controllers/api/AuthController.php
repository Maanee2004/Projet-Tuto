<?php

namespace app\controllers\api;

use Yii;
use app\models\User;
use app\models\LoginForm;
use yii\rest\Controller;
use yii\filters\Cors;
use yii\web\Response;
use yii\web\UnauthorizedHttpException;

/**
 * API Controller pour l'authentification
 */
class AuthController extends Controller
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

        // Pas d'authentification requise pour login
        $behaviors['authenticator'] = [
            'class' => \yii\filters\auth\HttpBearerAuth::class,
            'except' => ['login', 'options'],
        ];

        // Format de réponse JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        return $behaviors;
    }

    /**
     * Action de connexion
     * POST /api/auth/login
     * Body: {"username": "admin", "password": "admin123"}
     */
    public function actionLogin()
    {
        $model = new LoginForm();
        
        if ($model->load(Yii::$app->request->post(), '') && $model->login()) {
            $user = Yii::$app->user->identity;
            
            // Générer un token d'accès (utilisant auth_key comme token)
            $token = $user->auth_key;
            if (empty($token)) {
                $user->generateAuthKey();
                $user->save(false);
                $token = $user->auth_key;
            }

            return [
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ];
        } else {
            Yii::$app->response->statusCode = 401;
            return [
                'success' => false,
                'message' => 'Identifiants invalides',
                'errors' => $model->errors,
            ];
        }
    }

    /**
     * Action de déconnexion
     * POST /api/auth/logout
     * Headers: Authorization: Bearer {token}
     */
    public function actionLogout()
    {
        if (Yii::$app->user->isGuest) {
            throw new UnauthorizedHttpException('Vous n\'êtes pas connecté.');
        }

        // Régénérer la clé d'authentification pour invalider le token
        $user = Yii::$app->user->identity;
        $user->generateAuthKey();
        $user->save(false);

        Yii::$app->user->logout();

        return [
            'success' => true,
            'message' => 'Déconnexion réussie',
        ];
    }

    /**
     * Action pour obtenir les informations de l'utilisateur connecté
     * GET /api/auth/me
     * Headers: Authorization: Bearer {token}
     */
    public function actionMe()
    {
        if (Yii::$app->user->isGuest) {
            throw new UnauthorizedHttpException('Vous n\'êtes pas connecté.');
        }

        $user = Yii::$app->user->identity;
        
        $data = [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ];

        // Ajouter les informations spécifiques selon le rôle
        if ($user->role === 'etudiant' && $user->etudiant) {
            $data['etudiant'] = [
                'id' => $user->etudiant->id,
                'nom' => $user->etudiant->nom,
                'prenom' => $user->etudiant->prenom,
                'numero_etudiant' => $user->etudiant->numero_etudiant,
                'classe_id' => $user->etudiant->classe_id,
            ];
        } elseif ($user->role === 'enseignant' && $user->enseignant) {
            $data['enseignant'] = [
                'id' => $user->enseignant->id,
                'nom' => $user->enseignant->nom,
                'prenom' => $user->enseignant->prenom,
            ];
        }

        return [
            'success' => true,
            'data' => $data,
        ];
    }
}

