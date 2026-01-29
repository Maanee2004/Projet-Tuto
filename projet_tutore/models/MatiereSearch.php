<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * MatiereSearch représente le modèle derrière le formulaire de recherche de `app\models\Matiere`.
 */
class MatiereSearch extends Matiere
{
    public function rules()
    {
        return [
            [['id', 'enseignant_id', 'coefficient'], 'integer'],
            [['nom', 'code', 'description'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Matiere::find()->with(['enseignant']);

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
            'enseignant_id' => $this->enseignant_id,
            'coefficient' => $this->coefficient,
        ]);

        $query->andFilterWhere(['like', 'nom', $this->nom])
            ->andFilterWhere(['like', 'code', $this->code])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}

