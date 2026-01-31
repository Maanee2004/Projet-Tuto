<?php

namespace app\controllers;

use Yii;
use app\models\Presence;
use app\models\PresenceSearch;
use app\models\Etudiant;
use app\models\Matiere;
use app\models\Classe;
use app\models\User;
use app\models\Enseignant;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * PresenceController gère l'enregistrement et la consultation des présences
 */
class PresenceController extends Controller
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
                ],
            ],
        ];
    }

    /**
     * Liste toutes les présences
     */
    public function actionIndex()
    {
        $searchModel = new PresenceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Affiche une présence spécifique
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Crée une nouvelle présence
     */
    public function actionCreate()
    {
        $model = new Presence();

        if ($model->load(Yii::$app->request->post())) {
            // Si l'utilisateur est un enseignant, définir automatiquement l'enseignant_id
            if (Yii::$app->user->identity->role === User::ROLE_ENSEIGNANT) {
                $enseignant = Enseignant::findOne(['user_id' => Yii::$app->user->id]);
                if ($enseignant) {
                    $model->enseignant_id = $enseignant->id;
                }
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Présence enregistrée avec succès.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Enregistre les présences pour une classe et une matière données
     */
    public function actionEnregistrer()
    {
        $model = new Presence();
        $etudiants = [];
        $matiere_id = Yii::$app->request->get('matiere_id');
        $classe_id = Yii::$app->request->get('classe_id');
        $date = Yii::$app->request->get('date', date('Y-m-d'));

        if ($matiere_id && $classe_id) {
            $classe = Classe::findOne($classe_id);
            $matiere = Matiere::findOne($matiere_id);
            $etudiants = Etudiant::find()->where(['classe_id' => $classe_id])->all();

            if (Yii::$app->request->isPost) {
                $post = Yii::$app->request->post();
                $enseignant = Enseignant::findOne(['user_id' => Yii::$app->user->id]);

                if ($enseignant && isset($post['presences'])) {
                    $transaction = Yii::$app->db->beginTransaction();
                    try {
                        foreach ($post['presences'] as $etudiant_id => $presenceData) {
                            $presence = new Presence();
                            $presence->etudiant_id = $etudiant_id;
                            $presence->matiere_id = $matiere_id;
                            $presence->enseignant_id = $enseignant->id;
                            $presence->date = $date;
                            $presence->statut = $presenceData['statut'];
                            $presence->heure_debut = $post['heure_debut'] ?? null;
                            $presence->heure_fin = $post['heure_fin'] ?? null;
                            $presence->remarque = $presenceData['remarque'] ?? null;
                            $presence->save();
                        }
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Présences enregistrées avec succès.');
                        return $this->redirect(['index']);
                    } catch (\Exception $e) {
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('error', 'Erreur lors de l\'enregistrement des présences.');
                    }
                }
            }

            return $this->render('enregistrer', [
                'model' => $model,
                'etudiants' => $etudiants,
                'classe' => $classe,
                'matiere' => $matiere,
                'date' => $date,
            ]);
        }

        return $this->redirect(['index']);
    }

    /**
     * Met à jour une présence existante
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Présence mise à jour avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Supprime une présence
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Présence supprimée avec succès.');
        return $this->redirect(['index']);
    }

    /**
     * Trouve le modèle Presence basé sur sa valeur de clé primaire
     */
    protected function findModel($id)
    {
        if (($model = Presence::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}
