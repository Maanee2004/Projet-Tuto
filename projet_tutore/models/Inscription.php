<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Modèle Inscription
 *
 * @property int $id
 * @property int $etudiant_id
 * @property int $preinscription_id
 * @property string $date_inscription
 * @property string $annee_scolaire
 * @property int $classe_id
 * @property string $statut
 */
class Inscription extends ActiveRecord
{
    const STATUT_ACTIVE = 'active';
    const STATUT_SUSPENDUE = 'suspendue';
    const STATUT_TERMINEE = 'terminee';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%inscription}}';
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
            [['etudiant_id', 'date_inscription', 'annee_scolaire', 'classe_id'], 'required'],
            [['etudiant_id', 'preinscription_id', 'classe_id'], 'integer'],
            [['date_inscription'], 'safe'],
            [['annee_scolaire'], 'string', 'max' => 20],
            [['statut'], 'string', 'max' => 20],
            [['statut'], 'in', 'range' => [self::STATUT_ACTIVE, self::STATUT_SUSPENDUE, self::STATUT_TERMINEE]],
            [['etudiant_id'], 'unique'],
            [['etudiant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Etudiant::class, 'targetAttribute' => ['etudiant_id' => 'id']],
            [['classe_id'], 'exist', 'skipOnError' => true, 'targetClass' => Classe::class, 'targetAttribute' => ['classe_id' => 'id']],
            [['preinscription_id'], 'exist', 'skipOnError' => true, 'targetClass' => Preinscription::class, 'targetAttribute' => ['preinscription_id' => 'id']],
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
            'preinscription_id' => 'Préinscription',
            'date_inscription' => 'Date d\'inscription',
            'annee_scolaire' => 'Année scolaire',
            'classe_id' => 'Classe',
            'statut' => 'Statut',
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
     * Relation avec Preinscription
     */
    public function getPreinscription()
    {
        return $this->hasOne(Preinscription::class, ['id' => 'preinscription_id']);
    }

    /**
     * Relation avec Classe
     */
    public function getClasse()
    {
        return $this->hasOne(Classe::class, ['id' => 'classe_id']);
    }

    /**
     * Relation avec Paiement
     */
    public function getPaiements()
    {
        return $this->hasMany(Paiement::class, ['inscription_id' => 'id']);
    }

    /**
     * Retourne les libellés des statuts
     */
    public static function getStatutLabels()
    {
        return [
            self::STATUT_ACTIVE => 'Active',
            self::STATUT_SUSPENDUE => 'Suspendue',
            self::STATUT_TERMINEE => 'Terminée',
        ];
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

