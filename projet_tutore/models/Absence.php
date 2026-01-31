<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Modèle Absence
 *
 * @property int $id
 * @property int $etudiant_id
 * @property int $matiere_id
 * @property string $date_debut
 * @property string $date_fin
 * @property string $motif
 * @property string $justificatif
 * @property string $statut_justificatif
 * @property string $date_justificatif
 * @property string $remarque
 */
class Absence extends ActiveRecord
{
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_VALIDE = 'valide';
    const STATUT_REFUSE = 'refuse';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%absence}}';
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
            [['etudiant_id', 'matiere_id', 'date_debut', 'motif'], 'required'],
            [['etudiant_id', 'matiere_id'], 'integer'],
            [['date_debut', 'date_fin', 'date_justificatif'], 'safe'],
            [['motif', 'remarque'], 'string', 'max' => 255],
            [['justificatif'], 'string', 'max' => 500],
            [['statut_justificatif'], 'string', 'max' => 20],
            [['statut_justificatif'], 'in', 'range' => [self::STATUT_EN_ATTENTE, self::STATUT_VALIDE, self::STATUT_REFUSE]],
            [['etudiant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Etudiant::class, 'targetAttribute' => ['etudiant_id' => 'id']],
            [['matiere_id'], 'exist', 'skipOnError' => true, 'targetClass' => Matiere::class, 'targetAttribute' => ['matiere_id' => 'id']],
            ['date_fin', 'compare', 'compareAttribute' => 'date_debut', 'operator' => '>=', 'message' => 'La date de fin doit être supérieure ou égale à la date de début'],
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
            'date_debut' => 'Date de début',
            'date_fin' => 'Date de fin',
            'motif' => 'Motif',
            'justificatif' => 'Justificatif',
            'statut_justificatif' => 'Statut du justificatif',
            'date_justificatif' => 'Date du justificatif',
            'remarque' => 'Remarque',
        ];
    }

    /**
     * Retourne les libellés des statuts de justificatif
     */
    public static function getStatutJustificatifLabels()
    {
        return [
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_VALIDE => 'Validé',
            self::STATUT_REFUSE => 'Refusé',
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
     * Retourne le libellé du statut du justificatif
     */
    public function getStatutJustificatifLabel()
    {
        $labels = self::getStatutJustificatifLabels();
        return isset($labels[$this->statut_justificatif]) ? $labels[$this->statut_justificatif] : $this->statut_justificatif;
    }
}
