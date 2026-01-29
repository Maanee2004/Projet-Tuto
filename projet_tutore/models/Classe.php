<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Modèle Classe
 *
 * @property int $id
 * @property string $nom
 * @property string $niveau
 * @property string $annee_scolaire
 * @property string $description
 */
class Classe extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%classe}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nom', 'niveau', 'annee_scolaire'], 'required'],
            [['nom'], 'string', 'max' => 100],
            [['niveau'], 'string', 'max' => 50],
            [['annee_scolaire'], 'string', 'max' => 20],
            [['description'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nom' => 'Nom de la classe',
            'niveau' => 'Niveau',
            'annee_scolaire' => 'Année scolaire',
            'description' => 'Description',
        ];
    }

    /**
     * Relation avec Etudiant
     */
    public function getEtudiants()
    {
        return $this->hasMany(Etudiant::class, ['classe_id' => 'id']);
    }

    /**
     * Relation avec MatiereClasse
     */
    public function getMatiereClasses()
    {
        return $this->hasMany(MatiereClasse::class, ['classe_id' => 'id']);
    }

    /**
     * Relation avec Preinscription
     */
    public function getPreinscriptions()
    {
        return $this->hasMany(Preinscription::class, ['classe_id' => 'id']);
    }

    /**
     * Relation avec Inscription
     */
    public function getInscriptions()
    {
        return $this->hasMany(Inscription::class, ['classe_id' => 'id']);
    }

    /**
     * Relation avec EmploiDuTemps
     */
    public function getEmploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, ['classe_id' => 'id']);
    }
}
