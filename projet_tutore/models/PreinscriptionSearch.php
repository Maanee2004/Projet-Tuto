<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Preinscription;

/**
 * PreinscriptionSearch représente le modèle derrière le formulaire de recherche de `app\models\Preinscription`.
 */
class PreinscriptionSearch extends Preinscription
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'etudiant_id', 'administrateur_id', 'classe_id'], 'integer'],
            [['date_preinscription', 'statut', 'date_validation', 'remarque'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Crée une instance de fournisseur de données avec la requête de recherche appliquée
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Preinscription::find()->with(['etudiant', 'classe', 'administrateur']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['date_preinscription' => SORT_DESC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'etudiant_id' => $this->etudiant_id,
            'administrateur_id' => $this->administrateur_id,
            'classe_id' => $this->classe_id,
            'date_preinscription' => $this->date_preinscription,
            'date_validation' => $this->date_validation,
        ]);

        $query->andFilterWhere(['like', 'statut', $this->statut])
            ->andFilterWhere(['like', 'remarque', $this->remarque]);

        return $dataProvider;
    }
}

