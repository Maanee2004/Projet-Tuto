<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class PaiementSearch extends Paiement
{
    public function rules()
    {
        return [
            [['id', 'inscription_id'], 'integer'],
            [['montant'], 'number'],
            [['date_paiement', 'type', 'mode_paiement', 'statut'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Paiement::find()->with(['inscription.etudiant']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['date_paiement' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'inscription_id' => $this->inscription_id,
            'montant' => $this->montant,
            'date_paiement' => $this->date_paiement,
        ]);

        $query->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'mode_paiement', $this->mode_paiement])
            ->andFilterWhere(['like', 'statut', $this->statut]);

        return $dataProvider;
    }
}

