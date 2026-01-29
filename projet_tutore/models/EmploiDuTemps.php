<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Modèle EmploiDuTemps
 *
 * @property int $id
 * @property int $classe_id
 * @property int $matiere_id
 * @property int $enseignant_id
 * @property string $jour
 * @property string $heure_debut
 * @property string $heure_fin
 * @property string $salle
 * @property string $annee_scolaire
 */
class EmploiDuTemps extends ActiveRecord
{
    const JOUR_LUNDI = 'lundi';
    const JOUR_MARDI = 'mardi';
    const JOUR_MERCREDI = 'mercredi';
    const JOUR_JEUDI = 'jeudi';
    const JOUR_VENDREDI = 'vendredi';
    const JOUR_SAMEDI = 'samedi';
    const JOUR_DIMANCHE = 'dimanche';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%emploi_du_temps}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['classe_id', 'matiere_id', 'enseignant_id', 'jour', 'heure_debut', 'heure_fin', 'annee_scolaire'], 'required'],
            [['classe_id', 'matiere_id', 'enseignant_id'], 'integer'],
            [['jour'], 'string', 'max' => 20],
            [['heure_debut', 'heure_fin'], 'safe'],
            [['salle'], 'string', 'max' => 50],
            [['annee_scolaire'], 'string', 'max' => 20],
            [['jour'], 'in', 'range' => [self::JOUR_LUNDI, self::JOUR_MARDI, self::JOUR_MERCREDI, self::JOUR_JEUDI, self::JOUR_VENDREDI, self::JOUR_SAMEDI, self::JOUR_DIMANCHE]],
            [['classe_id'], 'exist', 'skipOnError' => true, 'targetClass' => Classe::class, 'targetAttribute' => ['classe_id' => 'id']],
            [['matiere_id'], 'exist', 'skipOnError' => true, 'targetClass' => Matiere::class, 'targetAttribute' => ['matiere_id' => 'id']],
            [['enseignant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Enseignant::class, 'targetAttribute' => ['enseignant_id' => 'id']],
            ['heure_fin', 'compare', 'compareAttribute' => 'heure_debut', 'operator' => '>', 'message' => 'L\'heure de fin doit être supérieure à l\'heure de début'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'classe_id' => 'Classe',
            'matiere_id' => 'Matière',
            'enseignant_id' => 'Enseignant',
            'jour' => 'Jour',
            'heure_debut' => 'Heure de début',
            'heure_fin' => 'Heure de fin',
            'salle' => 'Salle',
            'annee_scolaire' => 'Année scolaire',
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
     * Relation avec Matiere
     */
    public function getMatiere()
    {
        return $this->hasOne(Matiere::class, ['id' => 'matiere_id']);
    }

    /**
     * Relation avec Enseignant
     */
    public function getEnseignant()
    {
        return $this->hasOne(Enseignant::class, ['id' => 'enseignant_id']);
    }

    /**
     * Retourne les libellés des jours
     */
    public static function getJourLabels()
    {
        return [
            self::JOUR_LUNDI => 'Lundi',
            self::JOUR_MARDI => 'Mardi',
            self::JOUR_MERCREDI => 'Mercredi',
            self::JOUR_JEUDI => 'Jeudi',
            self::JOUR_VENDREDI => 'Vendredi',
            self::JOUR_SAMEDI => 'Samedi',
            self::JOUR_DIMANCHE => 'Dimanche',
        ];
    }

    /**
     * Retourne le libellé du jour
     */
    public function getJourLabel()
    {
        $labels = self::getJourLabels();
        return isset($labels[$this->jour]) ? $labels[$this->jour] : $this->jour;
    }
}

