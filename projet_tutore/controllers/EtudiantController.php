<?php

namespace app\controllers;

use Yii;
use app\models\Etudiant;
use app\models\EtudiantSearch;
use app\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * EtudiantController implémente les actions CRUD pour le modèle Etudiant.
 */
class EtudiantController extends Controller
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
        $searchModel = new EtudiantSearch();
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
        $model = new Etudiant();
        
        // Si pas de matricule fourni, utiliser numero_etudiant
        if (empty($model->matricule) && !empty($model->numero_etudiant)) {
            $model->matricule = $model->numero_etudiant;
        }

        if ($model->load(Yii::$app->request->post())) {
            // Créer automatiquement un utilisateur si nécessaire
            if (empty($model->user_id)) {
                $user = new User();
                $user->username = $model->numero_etudiant;
                $user->email = $model->email ?: $model->numero_etudiant . '@example.com';
                $user->setPassword('etudiant123'); // Mot de passe par défaut
                $user->generateAuthKey();
                $user->role = User::ROLE_ETUDIANT;
                
                if ($user->save()) {
                    $model->user_id = $user->id;
                }
            }
            
            if (empty($model->matricule) && !empty($model->numero_etudiant)) {
                $model->matricule = $model->numero_etudiant;
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Étudiant créé avec succès.');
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
            Yii::$app->session->setFlash('success', 'Étudiant mis à jour avec succès.');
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
        Yii::$app->session->setFlash('success', 'Étudiant supprimé avec succès.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Etudiant::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}

