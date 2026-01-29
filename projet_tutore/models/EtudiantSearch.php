<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * EtudiantSearch représente le modèle derrière le formulaire de recherche de `app\models\Etudiant`.
 */
class EtudiantSearch extends Etudiant
{
    public function rules()
    {
        return [
            [['id', 'user_id', 'classe_id'], 'integer'],
            [['nom', 'prenom', 'numero_etudiant', 'matricule', 'email', 'telephone', 'date_naissance'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Etudiant::find()->with(['classe', 'user']);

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
            'classe_id' => $this->classe_id,
            'date_naissance' => $this->date_naissance,
        ]);

        $query->andFilterWhere(['like', 'nom', $this->nom])
            ->andFilterWhere(['like', 'prenom', $this->prenom])
            ->andFilterWhere(['like', 'numero_etudiant', $this->numero_etudiant])
            ->andFilterWhere(['like', 'matricule', $this->matricule])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'telephone', $this->telephone]);

        return $dataProvider;
    }
}

