<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Modèle Preinscription
 *
 * @property int $id
 * @property int $etudiant_id
 * @property int $administrateur_id
 * @property string $date_preinscription
 * @property string $statut
 * @property int $classe_id
 * @property string $date_validation
 * @property string $remarque
 */
class Preinscription extends ActiveRecord
{
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_VALIDEE = 'validee';
    const STATUT_REFUSEE = 'refusee';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%preinscription}}';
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
            [['etudiant_id', 'classe_id', 'date_preinscription'], 'required'],
            [['etudiant_id', 'administrateur_id', 'classe_id'], 'integer'],
            [['date_preinscription', 'date_validation'], 'safe'],
            [['statut'], 'string', 'max' => 20],
            [['remarque'], 'string'],
            [['statut'], 'in', 'range' => [self::STATUT_EN_ATTENTE, self::STATUT_VALIDEE, self::STATUT_REFUSEE]],
            [['etudiant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Etudiant::class, 'targetAttribute' => ['etudiant_id' => 'id']],
            [['classe_id'], 'exist', 'skipOnError' => true, 'targetClass' => Classe::class, 'targetAttribute' => ['classe_id' => 'id']],
            [['administrateur_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['administrateur_id' => 'id']],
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
            'administrateur_id' => 'Administrateur',
            'date_preinscription' => 'Date de préinscription',
            'statut' => 'Statut',
            'classe_id' => 'Classe',
            'date_validation' => 'Date de validation',
            'remarque' => 'Remarque',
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
     * Relation avec Administrateur (User)
     */
    public function getAdministrateur()
    {
        return $this->hasOne(User::class, ['id' => 'administrateur_id']);
    }

    /**
     * Relation avec Classe
     */
    public function getClasse()
    {
        return $this->hasOne(Classe::class, ['id' => 'classe_id']);
    }

    /**
     * Relation avec Inscription
     */
    public function getInscription()
    {
        return $this->hasOne(Inscription::class, ['preinscription_id' => 'id']);
    }

    /**
     * Retourne les libellés des statuts
     */
    public static function getStatutLabels()
    {
        return [
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_VALIDEE => 'Validée',
            self::STATUT_REFUSEE => 'Refusée',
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

