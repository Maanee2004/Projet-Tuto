<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Modèle Matiere
 *
 * @property int $id
 * @property string $nom
 * @property string $code
 * @property int $coefficient
 * @property string $description
 * @property int $enseignant_id
 */
class Matiere extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%matiere}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nom', 'code'], 'required'],
            [['enseignant_id', 'coefficient'], 'integer'],
            [['nom'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 20],
            [['description'], 'string', 'max' => 255],
            [['coefficient'], 'integer', 'min' => 1],
            [['code'], 'unique'],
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
            'nom' => 'Nom de la matière',
            'code' => 'Code',
            'coefficient' => 'Coefficient',
            'description' => 'Description',
            'enseignant_id' => 'Enseignant',
        ];
    }

    /**
     * Relation avec Enseignant
     */
    public function getEnseignant()
    {
        return $this->hasOne(Enseignant::class, ['id' => 'enseignant_id']);
    }

    /**
     * Relation avec Presence
     */
    public function getPresences()
    {
        return $this->hasMany(Presence::class, ['matiere_id' => 'id']);
    }

    /**
     * Relation avec MatiereClasse
     */
    public function getMatiereClasses()
    {
        return $this->hasMany(MatiereClasse::class, ['matiere_id' => 'id']);
    }

    /**
     * Relation avec EmploiDuTemps
     */
    public function getEmploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, ['matiere_id' => 'id']);
    }

    /**
     * Relation avec Evaluation
     */
    public function getEvaluations()
    {
        return $this->hasMany(Evaluation::class, ['matiere_id' => 'id']);
    }
}
