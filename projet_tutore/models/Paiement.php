<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Modèle Paiement
 *
 * @property int $id
 * @property int $inscription_id
 * @property float $montant
 * @property string $date_paiement
 * @property string $type
 * @property string $mode_paiement
 * @property string $reference
 * @property string $statut
 * @property string $remarque
 */
class Paiement extends ActiveRecord
{
    const TYPE_FRAIS_INSCRIPTION = 'frais_inscription';
    const TYPE_FRAIS_SCOLARITE = 'frais_scolarite';
    const TYPE_FRAIS_EXAMEN = 'frais_examen';
    const TYPE_AUTRE = 'autre';

    const MODE_ESPECES = 'especes';
    const MODE_CHEQUE = 'cheque';
    const MODE_VIREMENT = 'virement';
    const MODE_CARTE = 'carte';

    const STATUT_VALIDE = 'valide';
    const STATUT_ANNULE = 'annule';
    const STATUT_REMBOURSE = 'rembourse';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%paiement}}';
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
            [['inscription_id', 'montant', 'date_paiement', 'type'], 'required'],
            [['inscription_id'], 'integer'],
            [['montant'], 'number'],
            [['date_paiement'], 'safe'],
            [['type', 'mode_paiement', 'statut'], 'string', 'max' => 50],
            [['reference'], 'string', 'max' => 100],
            [['remarque'], 'string'],
            [['statut'], 'in', 'range' => [self::STATUT_VALIDE, self::STATUT_ANNULE, self::STATUT_REMBOURSE]],
            [['inscription_id'], 'exist', 'skipOnError' => true, 'targetClass' => Inscription::class, 'targetAttribute' => ['inscription_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'inscription_id' => 'Inscription',
            'montant' => 'Montant',
            'date_paiement' => 'Date de paiement',
            'type' => 'Type',
            'mode_paiement' => 'Mode de paiement',
            'reference' => 'Référence',
            'statut' => 'Statut',
            'remarque' => 'Remarque',
        ];
    }

    /**
     * Relation avec Inscription
     */
    public function getInscription()
    {
        return $this->hasOne(Inscription::class, ['id' => 'inscription_id']);
    }

    /**
     * Retourne les libellés des types
     */
    public static function getTypeLabels()
    {
        return [
            self::TYPE_FRAIS_INSCRIPTION => 'Frais d\'inscription',
            self::TYPE_FRAIS_SCOLARITE => 'Frais de scolarité',
            self::TYPE_FRAIS_EXAMEN => 'Frais d\'examen',
            self::TYPE_AUTRE => 'Autre',
        ];
    }

    /**
     * Retourne les libellés des modes de paiement
     */
    public static function getModePaiementLabels()
    {
        return [
            self::MODE_ESPECES => 'Espèces',
            self::MODE_CHEQUE => 'Chèque',
            self::MODE_VIREMENT => 'Virement',
            self::MODE_CARTE => 'Carte bancaire',
        ];
    }

    /**
     * Retourne les libellés des statuts
     */
    public static function getStatutLabels()
    {
        return [
            self::STATUT_VALIDE => 'Validé',
            self::STATUT_ANNULE => 'Annulé',
            self::STATUT_REMBOURSE => 'Remboursé',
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
}

