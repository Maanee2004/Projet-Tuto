<?php

namespace app\controllers;

use Yii;
use app\models\Preinscription;
use app\models\PreinscriptionSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * PreinscriptionController implémente les actions CRUD pour le modèle Preinscription.
 */
class PreinscriptionController extends Controller
{
    /**
     * {@inheritdoc}
     */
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
                    ],
                ],
            ],
        ];
    }

    /**
     * Liste toutes les préinscriptions.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new PreinscriptionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Affiche une préinscription spécifique.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException si le modèle n'est pas trouvé
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Crée une nouvelle préinscription.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Preinscription();
        $model->date_preinscription = date('Y-m-d');
        $model->statut = Preinscription::STATUT_EN_ATTENTE;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Préinscription créée avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Met à jour une préinscription existante.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException si le modèle n'est pas trouvé
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Préinscription mise à jour avec succès.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Valide une préinscription (action pour les administrateurs).
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException si le modèle n'est pas trouvé
     */
    public function actionValider($id)
    {
        $model = $this->findModel($id);
        
        if ($model->statut === Preinscription::STATUT_EN_ATTENTE) {
            $model->statut = Preinscription::STATUT_VALIDEE;
            $model->administrateur_id = Yii::$app->user->id;
            $model->date_validation = date('Y-m-d H:i:s');
            
            if ($model->save()) {
                // Activer le compte utilisateur de l'étudiant
                $etudiant = $model->etudiant;
                if ($etudiant && $etudiant->user) {
                    // Le compte utilisateur existe déjà, il peut maintenant se connecter
                    // Pas besoin de modification, le compte est déjà actif
                }
                
                // Créer automatiquement l'inscription
                $inscription = new \app\models\Inscription();
                $inscription->etudiant_id = $model->etudiant_id;
                $inscription->preinscription_id = $model->id;
                $inscription->date_inscription = date('Y-m-d');
                $inscription->annee_scolaire = date('Y') . '-' . (date('Y') + 1);
                $inscription->classe_id = $model->classe_id;
                $inscription->statut = \app\models\Inscription::STATUT_ACTIVE;
                
                if ($inscription->save()) {
                    Yii::$app->session->setFlash('success', 'Préinscription validée et inscription créée avec succès. L\'étudiant peut maintenant se connecter avec son nom d\'utilisateur et mot de passe.');
                } else {
                    Yii::$app->session->setFlash('error', 'Préinscription validée mais erreur lors de la création de l\'inscription.');
                }
            } else {
                Yii::$app->session->setFlash('error', 'Erreur lors de la validation.');
            }
        } else {
            Yii::$app->session->setFlash('warning', 'Cette préinscription a déjà été traitée.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Refuse une préinscription.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException si le modèle n'est pas trouvé
     */
    public function actionRefuser($id)
    {
        $model = $this->findModel($id);
        
        if ($model->statut === Preinscription::STATUT_EN_ATTENTE) {
            $model->statut = Preinscription::STATUT_REFUSEE;
            $model->administrateur_id = Yii::$app->user->id;
            $model->date_validation = date('Y-m-d H:i:s');
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Préinscription refusée.');
            } else {
                Yii::$app->session->setFlash('error', 'Erreur lors du refus.');
            }
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Supprime une préinscription existante.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException si le modèle n'est pas trouvé
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Préinscription supprimée avec succès.');
        return $this->redirect(['index']);
    }

    /**
     * Trouve le modèle Preinscription basé sur sa valeur de clé primaire.
     * Si le modèle n'est pas trouvé, une exception HTTP 404 sera levée.
     * @param integer $id
     * @return Preinscription le modèle chargé
     * @throws NotFoundHttpException si le modèle n'est pas trouvé
     */
    protected function findModel($id)
    {
        if (($model = Preinscription::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La page demandée n\'existe pas.');
    }
}

