<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class EmploiDuTempsSearch extends EmploiDuTemps
{
    public function rules()
    {
        return [
            [['id', 'classe_id', 'matiere_id', 'enseignant_id'], 'integer'],
            [['jour', 'heure_debut', 'heure_fin', 'salle', 'annee_scolaire'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = EmploiDuTemps::find()->with(['classe', 'matiere', 'enseignant']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['jour' => SORT_ASC, 'heure_debut' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'classe_id' => $this->classe_id,
            'matiere_id' => $this->matiere_id,
            'enseignant_id' => $this->enseignant_id,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
        ]);

        $query->andFilterWhere(['like', 'jour', $this->jour])
            ->andFilterWhere(['like', 'salle', $this->salle])
            ->andFilterWhere(['like', 'annee_scolaire', $this->annee_scolaire]);

        return $dataProvider;
    }
}

