<?php

namespace app\controllers;

use Yii;
use app\models\Absence;
use app\models\AbsenceSearch;
use app\models\Etudiant;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * AbsenceController gère la gestion des absences et la validation des justificatifs
 */
class AbsenceController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'valider-justificatif' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Liste toutes les absences
     */
    public function actionIndex()
    {
        $searchModel = new AbsenceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Si l'utilisateur est un étudiant, filtrer ses propres absences
        if (Yii::$app->user->identity->role === 'etudiant') {
            $etudiant = Etudiant::findOne(['user_id' => Yii::$app->user->id]);
            if ($etudiant) {
                $dataProvider->query->andWhere(['etudiant_id' => $etudiant->id]);
            }
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Affiche une absence spécifique
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Crée une nouvelle absence
     */
    public function actionCreate()
    {
        $model = new Absence();

        // Si l'utilisateur est un étudiant, définir automatiquement l'étudiant_id
        if (Yii::$app->user->identity->role === 'etudiant') {
            $etudiant = Etudiant::findOne(['user_id' => Yii::$app->user->id]);
            if ($etudiant) {
                $model->etudiant_id = $etudiant->id;
            }
        }

        if ($model->load(Yii::$app->request->post())) {
            if (empty($model->statut_justificatif)) {
                $model->statut_justificatif = Absence::STATUT_EN_ATTENTE;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Absence enregistrée avec succès.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Met à jour une absence existante
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Absence mise à jour avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Valide ou refuse un justificatif
     */
    public function actionValiderJustificatif($id, $statut)
    {
        $model = $this->findModel($id);
        
        // Seuls les administrateurs et enseignants peuvent valider les justificatifs
        if (!in_array(Yii::$app->user->identity->role, ['admin', 'enseignant'])) {
            throw new \yii\web\ForbiddenHttpException('Vous n\'avez pas la permission de valider les justificatifs.');
        }

        if (in_array($statut, [Absence::STATUT_VALIDE, Absence::STATUT_REFUSE])) {
            $model->statut_justificatif = $statut;
            $model->date_justificatif = date('Y-m-d H:i:s');
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Justificatif ' . ($statut === Absence::STATUT_VALIDE ? 'validé' : 'refusé') . ' avec succès.');
            } else {
                Yii::$app->session->setFlash('error', 'Erreur lors de la validation du justificatif.');
            }
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    /**
     * Supprime une absence
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Absence supprimée avec succès.');
        return $this->redirect(['index']);
    }

    /**
     * Trouve le modèle Absence basé sur sa valeur de clé primaire
     */
    protected function findModel($id)
    {
        if (($model = Absence::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}
