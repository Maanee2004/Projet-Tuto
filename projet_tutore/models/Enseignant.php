<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Modèle Enseignant
 *
 * @property int $id
 * @property int $user_id
 * @property string $nom
 * @property string $prenom
 * @property string $numero_enseignant
 * @property string $email
 * @property string $telephone
 * @property string $specialite
 */
class Enseignant extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%enseignant}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nom', 'prenom', 'numero_enseignant'], 'required'],
            [['user_id'], 'integer'],
            [['nom', 'prenom'], 'string', 'max' => 100],
            [['numero_enseignant'], 'string', 'max' => 50],
            [['email'], 'email'],
            [['telephone'], 'string', 'max' => 20],
            [['specialite'], 'string', 'max' => 100],
            [['numero_enseignant'], 'unique'],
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
            'numero_enseignant' => 'Numéro enseignant',
            'email' => 'Email',
            'telephone' => 'Téléphone',
            'specialite' => 'Spécialité',
        ];
    }

    /**
     * Relation avec User
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Relation avec Matiere
     */
    public function getMatieres()
    {
        return $this->hasMany(Matiere::class, ['enseignant_id' => 'id']);
    }

    /**
     * Relation avec Presence
     */
    public function getPresences()
    {
        return $this->hasMany(Presence::class, ['enseignant_id' => 'id']);
    }

    /**
     * Retourne le nom complet de l'enseignant
     */
    public function getNomComplet()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * Relation avec EmploiDuTemps
     */
    public function getEmploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, ['enseignant_id' => 'id']);
    }
}
