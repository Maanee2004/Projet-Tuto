<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * PresenceSearch représente le modèle derrière le formulaire de recherche de Presence
 */
class PresenceSearch extends Presence
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'etudiant_id', 'matiere_id', 'enseignant_id'], 'integer'],
            [['date', 'heure_debut', 'heure_fin', 'statut', 'remarque'], 'safe'],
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
        $query = Presence::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'date' => SORT_DESC,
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
            'enseignant_id' => $this->enseignant_id,
            'date' => $this->date,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
        ]);

        $query->andFilterWhere(['like', 'statut', $this->statut])
            ->andFilterWhere(['like', 'remarque', $this->remarque]);

        return $dataProvider;
    }
}
