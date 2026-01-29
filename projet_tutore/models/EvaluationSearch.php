<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class EvaluationSearch extends Evaluation
{
    public $classe_id;

    public function rules()
    {
        return [
            [['id', 'etudiant_id', 'matiere_id', 'coefficient', 'classe_id'], 'integer'],
            [['note', 'note_sur'], 'number'],
            [['type', 'date_evaluation'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Evaluation::find()->with(['etudiant.classe', 'matiere']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['date_evaluation' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'etudiant_id' => $this->etudiant_id,
            'matiere_id' => $this->matiere_id,
            'note' => $this->note,
            'note_sur' => $this->note_sur,
            'coefficient' => $this->coefficient,
            'date_evaluation' => $this->date_evaluation,
        ]);

        // Filtre par classe
        if ($this->classe_id) {
            $query->joinWith(['etudiant' => function($q) {
                $q->where(['etudiant.classe_id' => $this->classe_id]);
            }]);
        }

        $query->andFilterWhere(['like', 'type', $this->type]);

        return $dataProvider;
    }
}

