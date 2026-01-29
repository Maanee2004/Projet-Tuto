<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class InscriptionSearch extends Inscription
{
    public function rules()
    {
        return [
            [['id', 'etudiant_id', 'preinscription_id', 'classe_id'], 'integer'],
            [['date_inscription', 'annee_scolaire', 'statut'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Inscription::find()->with(['etudiant', 'classe', 'preinscription']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['date_inscription' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'etudiant_id' => $this->etudiant_id,
            'preinscription_id' => $this->preinscription_id,
            'classe_id' => $this->classe_id,
            'date_inscription' => $this->date_inscription,
        ]);

        $query->andFilterWhere(['like', 'annee_scolaire', $this->annee_scolaire])
            ->andFilterWhere(['like', 'statut', $this->statut]);

        return $dataProvider;
    }
}

