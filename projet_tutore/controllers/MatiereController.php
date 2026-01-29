<?php

namespace app\controllers;

use Yii;
use app\models\Matiere;
use app\models\MatiereSearch;
use app\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * MatiereController implémente les actions CRUD pour le modèle Matiere.
 */
class MatiereController extends Controller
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
        $searchModel = new MatiereSearch();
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
        $model = new Matiere();
        $model->coefficient = 1;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Matière créée avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Matière mise à jour avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Vérifier s'il y a des présences ou évaluations pour cette matière
        $presencesCount = $model->getPresences()->count();
        $evaluationsCount = $model->getEvaluations()->count();
        
        if ($presencesCount > 0 || $evaluationsCount > 0) {
            $message = "Impossible de supprimer cette matière car elle est utilisée dans ";
            $parts = [];
            if ($presencesCount > 0) $parts[] = "$presencesCount présence(s)";
            if ($evaluationsCount > 0) $parts[] = "$evaluationsCount évaluation(s)";
            $message .= implode(' et ', $parts) . ".";
            Yii::$app->session->setFlash('error', $message);
            return $this->redirect(['view', 'id' => $model->id]);
        }
        
        $model->delete();
        Yii::$app->session->setFlash('success', 'Matière supprimée avec succès.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Matiere::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}

