<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Modèle MatiereClasse (table de liaison)
 *
 * @property int $id
 * @property int $matiere_id
 * @property int $classe_id
 */
class MatiereClasse extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%matiere_classe}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['matiere_id', 'classe_id'], 'required'],
            [['matiere_id', 'classe_id'], 'integer'],
            [['matiere_id'], 'exist', 'skipOnError' => true, 'targetClass' => Matiere::class, 'targetAttribute' => ['matiere_id' => 'id']],
            [['classe_id'], 'exist', 'skipOnError' => true, 'targetClass' => Classe::class, 'targetAttribute' => ['classe_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'matiere_id' => 'Matière',
            'classe_id' => 'Classe',
        ];
    }

    /**
     * Relation avec Matiere
     */
    public function getMatiere()
    {
        return $this->hasOne(Matiere::class, ['id' => 'matiere_id']);
    }

    /**
     * Relation avec Classe
     */
    public function getClasse()
    {
        return $this->hasOne(Classe::class, ['id' => 'classe_id']);
    }
}
