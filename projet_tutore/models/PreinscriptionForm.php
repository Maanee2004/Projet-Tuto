<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * PreinscriptionForm est le modèle derrière le formulaire de préinscription publique
 */
class PreinscriptionForm extends Model
{
    // Données utilisateur
    public $username;
    public $email;
    public $password;
    public $password_confirm;

    // Données étudiant
    public $nom;
    public $prenom;
    public $numero_etudiant;
    public $matricule;
    public $date_naissance;
    public $telephone;

    // Données enseignant
    public $numero_enseignant;
    public $specialite;

    // Données préinscription
    public $classe_id;
    public $remarque;

    public $type; // 'etudiant' ou 'enseignant'

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // Champs utilisateur requis
            [['username', 'email', 'password', 'password_confirm'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['username'], 'unique', 'targetClass' => User::class, 'message' => 'Ce nom d\'utilisateur est déjà utilisé.'],
            [['email'], 'unique', 'targetClass' => User::class, 'message' => 'Cet email est déjà utilisé.'],
            ['password', 'string', 'min' => 6],
            ['password_confirm', 'compare', 'compareAttribute' => 'password', 'message' => 'Les mots de passe ne correspondent pas.'],

            // Champs étudiant
            [['nom', 'prenom', 'numero_etudiant', 'classe_id'], 'required', 'when' => function($model) {
                return $model->type === 'etudiant';
            }, 'whenClient' => "function (attribute, value) { return $('#preinscriptionform-type').val() === 'etudiant'; }"],
            [['nom', 'prenom'], 'string', 'max' => 100],
            [['numero_etudiant', 'matricule'], 'string', 'max' => 50],
            [['numero_etudiant'], 'unique', 'targetClass' => Etudiant::class, 'message' => 'Ce numéro étudiant est déjà utilisé.'],
            [['matricule'], 'unique', 'targetClass' => Etudiant::class, 'message' => 'Ce matricule est déjà utilisé.', 'skipOnEmpty' => true],
            [['date_naissance'], 'safe'],
            [['telephone'], 'string', 'max' => 20],
            [['classe_id'], 'integer'],
            [['classe_id'], 'exist', 'targetClass' => Classe::class, 'targetAttribute' => ['classe_id' => 'id'], 'skipOnEmpty' => true],

            // Champs enseignant
            [['nom', 'prenom', 'numero_enseignant'], 'required', 'when' => function($model) {
                return $model->type === 'enseignant';
            }, 'whenClient' => "function (attribute, value) { return $('#preinscriptionform-type').val() === 'enseignant'; }"],
            [['numero_enseignant'], 'unique', 'targetClass' => Enseignant::class, 'message' => 'Ce numéro enseignant est déjà utilisé.', 'skipOnEmpty' => true],
            [['specialite'], 'string', 'max' => 100],
            [['classe_id'], 'safe'], // Pour les enseignants, classe_id est optionnel

            // Champs préinscription
            [['remarque'], 'string'],
            [['type'], 'in', 'range' => ['etudiant', 'enseignant']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'username' => 'Nom d\'utilisateur',
            'email' => 'Email',
            'password' => 'Mot de passe',
            'password_confirm' => 'Confirmer le mot de passe',
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'numero_etudiant' => 'Numéro étudiant',
            'matricule' => 'Matricule',
            'date_naissance' => 'Date de naissance',
            'telephone' => 'Téléphone',
            'numero_enseignant' => 'Numéro enseignant',
            'specialite' => 'Spécialité',
            'classe_id' => 'Classe',
            'remarque' => 'Message',
            'type' => 'Type',
        ];
    }

    /**
     * Enregistre la préinscription
     */
    public function save()
    {
        if (!$this->validate()) {
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Créer l'utilisateur
            $user = new User();
            $user->username = $this->username;
            $user->email = $this->email;
            $user->setPassword($this->password);
            $user->generateAuthKey();
            $user->role = $this->type === 'etudiant' ? User::ROLE_ETUDIANT : User::ROLE_ENSEIGNANT;
            
            if (!$user->save()) {
                $this->addErrors($user->errors);
                $transaction->rollBack();
                return false;
            }

            // Créer l'étudiant ou l'enseignant
            if ($this->type === 'etudiant') {
                $etudiant = new Etudiant();
                $etudiant->user_id = $user->id;
                $etudiant->nom = $this->nom;
                $etudiant->prenom = $this->prenom;
                $etudiant->numero_etudiant = $this->numero_etudiant;
                $etudiant->matricule = $this->matricule ?: $this->numero_etudiant;
                $etudiant->classe_id = $this->classe_id;
                $etudiant->date_naissance = $this->date_naissance;
                $etudiant->email = $this->email;
                $etudiant->telephone = $this->telephone;
                
                if (!$etudiant->save()) {
                    $this->addErrors($etudiant->errors);
                    $transaction->rollBack();
                    return false;
                }

                // Créer la préinscription
                $preinscription = new Preinscription();
                $preinscription->etudiant_id = $etudiant->id;
                $preinscription->classe_id = $this->classe_id;
                $preinscription->date_preinscription = date('Y-m-d');
                $preinscription->statut = Preinscription::STATUT_EN_ATTENTE;
                $preinscription->remarque = $this->remarque;
                
                if (!$preinscription->save()) {
                    $this->addErrors($preinscription->errors);
                    $transaction->rollBack();
                    return false;
                }
            } else {
                // Pour les enseignants, créer directement l'enseignant
                // Les enseignants n'ont pas besoin de préinscription, ils sont créés directement
                // mais leur compte utilisateur est déjà créé et peut être utilisé pour se connecter
                $enseignant = new Enseignant();
                $enseignant->user_id = $user->id;
                $enseignant->nom = $this->nom;
                $enseignant->prenom = $this->prenom;
                $enseignant->numero_enseignant = $this->numero_enseignant;
                $enseignant->email = $this->email;
                $enseignant->telephone = $this->telephone;
                $enseignant->specialite = $this->specialite;
                
                if (!$enseignant->save()) {
                    $this->addErrors($enseignant->errors);
                    $transaction->rollBack();
                    return false;
                }
                
                // Pour les enseignants, on peut se connecter immédiatement
                // Pas besoin de validation d'administration
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            $this->addError('', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
            return false;
        }
    }
}

