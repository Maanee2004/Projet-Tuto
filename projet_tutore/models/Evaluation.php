<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Modèle Evaluation
 *
 * @property int $id
 * @property int $etudiant_id
 * @property int $matiere_id
 * @property string $type
 * @property float $note
 * @property float $note_sur
 * @property string $date_evaluation
 * @property int $coefficient
 * @property string $appreciation
 */
class Evaluation extends ActiveRecord
{
    const TYPE_CONTROLE = 'controle';
    const TYPE_EXAMEN = 'examen';
    const TYPE_TP = 'tp';
    const TYPE_PROJET = 'projet';
    const TYPE_DEVOIR = 'devoir';
    const TYPE_AUTRE = 'autre';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%evaluation}}';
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
            [['etudiant_id', 'matiere_id', 'type', 'note', 'date_evaluation'], 'required'],
            [['etudiant_id', 'matiere_id', 'coefficient'], 'integer'],
            [['note', 'note_sur'], 'number'],
            [['date_evaluation'], 'safe'],
            [['type'], 'string', 'max' => 50],
            [['appreciation'], 'string'],
            [['note'], 'number', 'min' => 0],
            [['note_sur'], 'number', 'min' => 0],
            [['coefficient'], 'integer', 'min' => 1],
            [['etudiant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Etudiant::class, 'targetAttribute' => ['etudiant_id' => 'id']],
            [['matiere_id'], 'exist', 'skipOnError' => true, 'targetClass' => Matiere::class, 'targetAttribute' => ['matiere_id' => 'id']],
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
            'type' => 'Type',
            'note' => 'Note',
            'note_sur' => 'Note sur',
            'date_evaluation' => 'Date d\'évaluation',
            'coefficient' => 'Coefficient',
            'appreciation' => 'Appréciation',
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
     * Retourne les libellés des types
     */
    public static function getTypeLabels()
    {
        return [
            self::TYPE_CONTROLE => 'Contrôle',
            self::TYPE_EXAMEN => 'Examen',
            self::TYPE_TP => 'Travaux pratiques',
            self::TYPE_PROJET => 'Projet',
            self::TYPE_DEVOIR => 'Devoir',
            self::TYPE_AUTRE => 'Autre',
        ];
    }

    /**
     * Retourne le libellé du type
     */
    public function getTypeLabel()
    {
        $labels = self::getTypeLabels();
        return isset($labels[$this->type]) ? $labels[$this->type] : $this->type;
    }

    /**
     * Calcule la note sur 20
     */
    public function getNoteSur20()
    {
        if ($this->note_sur == 20) {
            return $this->note;
        }
        return ($this->note / $this->note_sur) * 20;
    }
}

