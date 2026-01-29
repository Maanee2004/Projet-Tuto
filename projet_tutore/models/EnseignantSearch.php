<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * EnseignantSearch représente le modèle derrière le formulaire de recherche de `app\models\Enseignant`.
 */
class EnseignantSearch extends Enseignant
{
    public function rules()
    {
        return [
            [['id', 'user_id'], 'integer'],
            [['nom', 'prenom', 'numero_enseignant', 'email', 'telephone', 'specialite'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Enseignant::find()->with(['user']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['nom' => SORT_ASC, 'prenom' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
        ]);

        $query->andFilterWhere(['like', 'nom', $this->nom])
            ->andFilterWhere(['like', 'prenom', $this->prenom])
            ->andFilterWhere(['like', 'numero_enseignant', $this->numero_enseignant])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'telephone', $this->telephone])
            ->andFilterWhere(['like', 'specialite', $this->specialite]);

        return $dataProvider;
    }
}

