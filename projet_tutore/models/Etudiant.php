<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Modèle Etudiant
 *
 * @property int $id
 * @property int $user_id
 * @property string $nom
 * @property string $prenom
 * @property string $numero_etudiant
 * @property string $matricule
 * @property int $classe_id
 * @property string $date_naissance
 * @property string $email
 * @property string $telephone
 */
class Etudiant extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%etudiant}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nom', 'prenom', 'numero_etudiant', 'classe_id'], 'required'],
            [['user_id', 'classe_id'], 'integer'],
            [['date_naissance'], 'safe'],
            [['nom', 'prenom'], 'string', 'max' => 100],
            [['numero_etudiant', 'matricule'], 'string', 'max' => 50],
            [['email'], 'email'],
            [['telephone'], 'string', 'max' => 20],
            [['numero_etudiant'], 'unique'],
            [['matricule'], 'unique'],
            [['classe_id'], 'exist', 'skipOnError' => true, 'targetClass' => Classe::class, 'targetAttribute' => ['classe_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Utilisateur',
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'numero_etudiant' => 'Numéro étudiant',
            'classe_id' => 'Classe',
            'date_naissance' => 'Date de naissance',
            'email' => 'Email',
            'telephone' => 'Téléphone',
        ];
    }

    /**
     * Relation avec Classe
     */
    public function getClasse()
    {
        return $this->hasOne(Classe::class, ['id' => 'classe_id']);
    }

    /**
     * Relation avec User
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Relation avec Presence
     */
    public function getPresences()
    {
        return $this->hasMany(Presence::class, ['etudiant_id' => 'id']);
    }

    /**
     * Relation avec Absence
     */
    public function getAbsences()
    {
        return $this->hasMany(Absence::class, ['etudiant_id' => 'id']);
    }

    /**
     * Relation avec Preinscription
     */
    public function getPreinscriptions()
    {
        return $this->hasMany(Preinscription::class, ['etudiant_id' => 'id']);
    }

    /**
     * Relation avec Inscription
     */
    public function getInscription()
    {
        return $this->hasOne(Inscription::class, ['etudiant_id' => 'id']);
    }

    /**
     * Relation avec Evaluation
     */
    public function getEvaluations()
    {
        return $this->hasMany(Evaluation::class, ['etudiant_id' => 'id']);
    }

    /**
     * Retourne le nom complet de l'étudiant
     */
    public function getNomComplet()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
