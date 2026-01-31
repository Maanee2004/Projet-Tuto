<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * AbsenceSearch représente le modèle derrière le formulaire de recherche de Absence
 */
class AbsenceSearch extends Absence
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'etudiant_id', 'matiere_id'], 'integer'],
            [['date_debut', 'date_fin', 'motif', 'justificatif', 'statut_justificatif', 'date_justificatif', 'remarque'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Crée une instance du fournisseur de données avec la requête de recherche appliquée
     */
    public function search($params)
    {
        $query = Absence::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'date_debut' => SORT_DESC,
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'etudiant_id' => $this->etudiant_id,
            'matiere_id' => $this->matiere_id,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'date_justificatif' => $this->date_justificatif,
        ]);

        $query->andFilterWhere(['like', 'motif', $this->motif])
            ->andFilterWhere(['like', 'justificatif', $this->justificatif])
            ->andFilterWhere(['like', 'statut_justificatif', $this->statut_justificatif])
            ->andFilterWhere(['like', 'remarque', $this->remarque]);

        return $dataProvider;
    }
}
