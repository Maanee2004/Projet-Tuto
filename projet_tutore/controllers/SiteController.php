<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;

/**
 * SiteController gère les actions de base du site
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Page d'accueil
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }

        // Récupérer des statistiques pour le tableau de bord
        $stats = [];
        if (Yii::$app->user->identity->role === 'admin') {
            $stats['preinscriptions_en_attente'] = \app\models\Preinscription::find()->where(['statut' => 'en_attente'])->count();
            $stats['inscriptions'] = \app\models\Inscription::find()->count();
            $stats['paiements'] = \app\models\Paiement::find()->count();
            $stats['etudiants'] = \app\models\Etudiant::find()->count();
        } elseif (Yii::$app->user->identity->role === 'enseignant') {
            $enseignant = \app\models\Enseignant::find()->where(['user_id' => Yii::$app->user->id])->one();
            if ($enseignant) {
                $stats['matieres'] = \app\models\Matiere::find()->where(['enseignant_id' => $enseignant->id])->count();
                $stats['evaluations'] = \app\models\Evaluation::find()
                    ->joinWith('matiere')
                    ->where(['matiere.enseignant_id' => $enseignant->id])
                    ->count();
            }
        } elseif (Yii::$app->user->identity->role === 'etudiant') {
            $etudiant = \app\models\Etudiant::find()->where(['user_id' => Yii::$app->user->id])->one();
            if ($etudiant) {
                $stats['evaluations'] = \app\models\Evaluation::find()->where(['etudiant_id' => $etudiant->id])->count();
                $stats['absences'] = \app\models\Absence::find()->where(['etudiant_id' => $etudiant->id])->count();
            }
        }

        return $this->render('index', [
            'stats' => $stats,
        ]);
    }

    /**
     * Connexion
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Déconnexion
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Préinscription publique (pour étudiants et enseignants non inscrits)
     */
    public function actionPreinscrire($type = 'etudiant')
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        if (!in_array($type, ['etudiant', 'enseignant'])) {
            $type = 'etudiant';
        }

        $model = new \app\models\PreinscriptionForm();
        $model->type = $type;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if ($type === 'etudiant') {
                Yii::$app->session->setFlash('success', 'Votre demande de préinscription a été envoyée avec succès. Vous pourrez vous connecter une fois votre inscription validée par l\'administration.');
            } else {
                Yii::$app->session->setFlash('success', 'Votre compte enseignant a été créé avec succès. Vous pouvez maintenant vous connecter avec votre nom d\'utilisateur et mot de passe.');
            }
            return $this->redirect(['login']);
        }

        return $this->render('preinscrire', [
            'model' => $model,
            'type' => $type,
        ]);
    }
}
