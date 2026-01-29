<?php

namespace app\controllers;

use Yii;
use app\models\Evaluation;
use app\models\EvaluationSearch;
use app\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * EvaluationController implémente les actions CRUD pour le modèle Evaluation.
 */
class EvaluationController extends Controller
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
                        'actions' => ['index', 'view'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            $user = Yii::$app->user->identity;
                            // Les admins peuvent tout faire, les enseignants peuvent créer/modifier leurs propres évaluations
                            if ($user->role === User::ROLE_ADMIN) {
                                return true;
                            }
                            if ($user->role === User::ROLE_ENSEIGNANT && in_array($action->id, ['create', 'update'])) {
                                // Pour update, vérifier que l'évaluation appartient à l'enseignant
                                if ($action->id === 'update') {
                                    $id = Yii::$app->request->get('id');
                                    if ($id) {
                                        $evaluation = Evaluation::findOne($id);
                                        if ($evaluation && $evaluation->matiere && $evaluation->matiere->enseignant) {
                                            $enseignant = \app\models\Enseignant::find()->where(['user_id' => $user->id])->one();
                                            return $enseignant && $evaluation->matiere->enseignant_id === $enseignant->id;
                                        }
                                    }
                                }
                                return true;
                            }
                            return false;
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new EvaluationSearch();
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
        $model = new Evaluation();
        $model->date_evaluation = date('Y-m-d');
        $model->note_sur = 20;
        $model->coefficient = 1;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Évaluation enregistrée avec succès.');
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
            Yii::$app->session->setFlash('success', 'Évaluation mise à jour avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Évaluation supprimée avec succès.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Evaluation::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}

