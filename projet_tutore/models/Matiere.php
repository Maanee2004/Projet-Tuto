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
            [['enseignant_id'], 'integer'],
            [['nom'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 20],
            [['description'], 'string', 'max' => 255],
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
}
