<?php

namespace app\controllers;

use Yii;
use app\models\Enseignant;
use app\models\EnseignantSearch;
use app\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * EnseignantController implémente les actions CRUD pour le modèle Enseignant.
 */
class EnseignantController extends Controller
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
        $searchModel = new EnseignantSearch();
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
        $model = new Enseignant();

        if ($model->load(Yii::$app->request->post())) {
            // Créer automatiquement un utilisateur si nécessaire
            if (empty($model->user_id)) {
                $user = new User();
                $user->username = $model->numero_enseignant;
                $user->email = $model->email ?: $model->numero_enseignant . '@example.com';
                $user->setPassword('enseignant123'); // Mot de passe par défaut
                $user->generateAuthKey();
                $user->role = User::ROLE_ENSEIGNANT;
                
                if ($user->save()) {
                    $model->user_id = $user->id;
                }
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Enseignant créé avec succès.');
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

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Enseignant mis à jour avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        // Supprimer aussi l'utilisateur associé si existe
        if ($model->user_id && $model->user) {
            $model->user->delete();
        }
        $model->delete();
        Yii::$app->session->setFlash('success', 'Enseignant supprimé avec succès.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Enseignant::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}

