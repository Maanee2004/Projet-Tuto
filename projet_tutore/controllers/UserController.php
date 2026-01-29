<?php

namespace app\controllers;

use Yii;
use app\models\User;
use app\models\UserSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * UserController implémente les actions CRUD pour le modèle User.
 */
class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->role === User::ROLE_ADMIN;
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new User();
        $model->scenario = 'create';
        $model->generateAuthKey();

        if ($model->load(Yii::$app->request->post())) {
            // Le mot de passe est dans password_hash mais doit être hashé
            $password = $model->password_hash;
            if (!empty($password)) {
                $model->setPassword($password);
            } else {
                // Si pas de mot de passe fourni, générer un mot de passe par défaut
                $model->setPassword('password123');
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Utilisateur créé avec succès.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldPasswordHash = $model->password_hash;

        if ($model->load(Yii::$app->request->post())) {
            // Si un nouveau mot de passe est fourni (et différent du hash actuel)
            $newPassword = $model->password_hash;
            if (!empty($newPassword)) {
                // Vérifier si c'est un nouveau mot de passe (pas le hash actuel)
                if ($newPassword !== $oldPasswordHash) {
                    $model->setPassword($newPassword);
                } else {
                    // C'est le hash actuel, le garder
                    $model->password_hash = $oldPasswordHash;
                }
            } else {
                // Pas de nouveau mot de passe, garder l'ancien
                $model->password_hash = $oldPasswordHash;
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Utilisateur mis à jour avec succès.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        
        // Ne pas afficher le hash dans le formulaire
        $model->password_hash = '';

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Utilisateur supprimé avec succès.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}

