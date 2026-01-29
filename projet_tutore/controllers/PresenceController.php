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
        // Si l'utilisateur n'est pas un enseignant, rediriger
        if (Yii::$app->user->identity->role !== User::ROLE_ENSEIGNANT) {
            Yii::$app->session->setFlash('error', 'Seuls les enseignants peuvent enregistrer les présences.');
            return $this->redirect(['index']);
        }

        $enseignant = Enseignant::findOne(['user_id' => Yii::$app->user->id]);
        if (!$enseignant) {
            Yii::$app->session->setFlash('error', 'Profil enseignant introuvable.');
            return $this->redirect(['index']);
        }

        $matiere_id = Yii::$app->request->get('matiere_id');
        $classe_id = Yii::$app->request->get('classe_id');
        $date = Yii::$app->request->get('date', date('Y-m-d'));

        // Si les paramètres ne sont pas fournis, afficher le formulaire de sélection
        if (!$matiere_id || !$classe_id) {
            // Récupérer les matières de l'enseignant
            $matieres = Matiere::find()->where(['enseignant_id' => $enseignant->id])->all();
            $classes = Classe::find()->all();

            if (empty($matieres)) {
                Yii::$app->session->setFlash('warning', 'Aucune matière assignée à votre compte. Veuillez contacter l\'administrateur.');
            }

            if (Yii::$app->request->isPost) {
                $post = Yii::$app->request->post();
                $matiere_id = $post['matiere_id'] ?? null;
                $classe_id = $post['classe_id'] ?? null;
                $date = $post['date'] ?? date('Y-m-d');

                if ($matiere_id && $classe_id) {
                    return $this->redirect(['enregistrer', 'matiere_id' => $matiere_id, 'classe_id' => $classe_id, 'date' => $date]);
                } else {
                    Yii::$app->session->setFlash('error', 'Veuillez sélectionner une matière et une classe.');
                }
            }

            return $this->render('selectionner', [
                'matieres' => $matieres,
                'classes' => $classes,
                'date' => $date,
            ]);
        }

        // Si les paramètres sont fournis, afficher le formulaire d'enregistrement
        $classe = Classe::findOne($classe_id);
        $matiere = Matiere::findOne($matiere_id);

        if (!$classe || !$matiere) {
            Yii::$app->session->setFlash('error', 'Classe ou matière introuvable.');
            return $this->redirect(['enregistrer']);
        }

        // Vérifier que la matière appartient à l'enseignant
        if ($matiere->enseignant_id != $enseignant->id) {
            Yii::$app->session->setFlash('error', 'Vous ne pouvez enregistrer les présences que pour vos propres matières.');
            return $this->redirect(['enregistrer']);
        }

        $etudiants = Etudiant::find()->where(['classe_id' => $classe_id])->orderBy(['nom' => SORT_ASC, 'prenom' => SORT_ASC])->all();

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $date = $post['date'] ?? $date;

            if (isset($post['presences']) && is_array($post['presences'])) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    foreach ($post['presences'] as $etudiant_id => $presenceData) {
                        if (!isset($presenceData['statut'])) {
                            continue;
                        }

                        // Vérifier si une présence existe déjà pour cet étudiant, cette matière et cette date
                        $existingPresence = Presence::find()
                            ->where([
                                'etudiant_id' => $etudiant_id,
                                'matiere_id' => $matiere_id,
                                'date' => $date,
                            ])
                            ->one();

                        if ($existingPresence) {
                            // Mettre à jour la présence existante
                            $existingPresence->statut = $presenceData['statut'];
                            $existingPresence->heure_debut = $post['heure_debut'] ?? null;
                            $existingPresence->heure_fin = $post['heure_fin'] ?? null;
                            $existingPresence->remarque = $presenceData['remarque'] ?? null;
                            if (!$existingPresence->save()) {
                                throw new \Exception('Erreur lors de la mise à jour de la présence pour l\'étudiant ID: ' . $etudiant_id);
                            }
                        } else {
                            // Créer une nouvelle présence
                            $presence = new Presence();
                            $presence->etudiant_id = $etudiant_id;
                            $presence->matiere_id = $matiere_id;
                            $presence->enseignant_id = $enseignant->id;
                            $presence->date = $date;
                            $presence->statut = $presenceData['statut'];
                            $presence->heure_debut = $post['heure_debut'] ?? null;
                            $presence->heure_fin = $post['heure_fin'] ?? null;
                            $presence->remarque = $presenceData['remarque'] ?? null;
                            
                            if (!$presence->save()) {
                                throw new \Exception('Erreur lors de l\'enregistrement de la présence pour l\'étudiant ID: ' . $etudiant_id . ' - ' . implode(', ', $presence->getFirstErrors()));
                            }
                        }
                    }
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Présences enregistrées avec succès.');
                    return $this->redirect(['index']);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Erreur lors de l\'enregistrement des présences : ' . $e->getMessage());
                }
            } else {
                Yii::$app->session->setFlash('error', 'Aucune présence à enregistrer.');
            }
        }

        // Charger les présences existantes pour cette date, matière et classe
        $presencesExistantes = [];
        foreach ($etudiants as $etudiant) {
            $presence = Presence::find()
                ->where([
                    'etudiant_id' => $etudiant->id,
                    'matiere_id' => $matiere_id,
                    'date' => $date,
                ])
                ->one();
            if ($presence) {
                $presencesExistantes[$etudiant->id] = $presence;
            }
        }

        return $this->render('enregistrer', [
            'model' => new Presence(),
            'etudiants' => $etudiants,
            'classe' => $classe,
            'matiere' => $matiere,
            'date' => $date,
            'presencesExistantes' => $presencesExistantes,
        ]);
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
