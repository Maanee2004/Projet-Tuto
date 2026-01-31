<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Modèle Presence
 *
 * @property int $id
 * @property int $etudiant_id
 * @property int $matiere_id
 * @property int $enseignant_id
 * @property string $date
 * @property string $heure_debut
 * @property string $heure_fin
 * @property string $statut
 * @property string $remarque
 */
class Presence extends ActiveRecord
{
    const STATUT_PRESENT = 'present';
    const STATUT_ABSENT = 'absent';
    const STATUT_RETARD = 'retard';
    const STATUT_EXCUSE = 'excuse';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%presence}}';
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
            [['etudiant_id', 'matiere_id', 'enseignant_id', 'date', 'statut'], 'required'],
            [['etudiant_id', 'matiere_id', 'enseignant_id'], 'integer'],
            [['date', 'heure_debut', 'heure_fin'], 'safe'],
            [['statut'], 'string', 'max' => 20],
            [['remarque'], 'string', 'max' => 255],
            [['statut'], 'in', 'range' => [self::STATUT_PRESENT, self::STATUT_ABSENT, self::STATUT_RETARD, self::STATUT_EXCUSE]],
            [['etudiant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Etudiant::class, 'targetAttribute' => ['etudiant_id' => 'id']],
            [['matiere_id'], 'exist', 'skipOnError' => true, 'targetClass' => Matiere::class, 'targetAttribute' => ['matiere_id' => 'id']],
            [['enseignant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Enseignant::class, 'targetAttribute' => ['enseignant_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'etudiant_id' => 'Étudiant',
            'matiere_id' => 'Matière',
            'enseignant_id' => 'Enseignant',
            'date' => 'Date',
            'heure_debut' => 'Heure de début',
            'heure_fin' => 'Heure de fin',
            'statut' => 'Statut',
            'remarque' => 'Remarque',
        ];
    }

    /**
     * Retourne les libellés des statuts
     */
    public static function getStatutLabels()
    {
        return [
            self::STATUT_PRESENT => 'Présent',
            self::STATUT_ABSENT => 'Absent',
            self::STATUT_RETARD => 'Retard',
            self::STATUT_EXCUSE => 'Excusé',
        ];
    }

    /**
     * Relation avec Etudiant
     */
    public function getEtudiant()
    {
        return $this->hasOne(Etudiant::class, ['id' => 'etudiant_id']);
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
     * Retourne le libellé du statut
     */
    public function getStatutLabel()
    {
        $labels = self::getStatutLabels();
        return isset($labels[$this->statut]) ? $labels[$this->statut] : $this->statut;
    }
}
