<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ClasseSearch représente le modèle derrière le formulaire de recherche de `app\models\Classe`.
 */
class ClasseSearch extends Classe
{
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['nom', 'niveau', 'annee_scolaire', 'description'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Classe::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['nom' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
        ]);

        $query->andFilterWhere(['like', 'nom', $this->nom])
            ->andFilterWhere(['like', 'niveau', $this->niveau])
            ->andFilterWhere(['like', 'annee_scolaire', $this->annee_scolaire])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}

