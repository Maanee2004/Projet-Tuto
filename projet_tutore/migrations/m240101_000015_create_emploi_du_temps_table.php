<?php

use yii\db\Migration;

/**
 * Migration pour créer la table emploi_du_temps
 */
class m240101_000015_create_emploi_du_temps_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%emploi_du_temps}}', [
            'id' => $this->primaryKey(),
            'classe_id' => $this->integer()->notNull(),
            'matiere_id' => $this->integer()->notNull(),
            'enseignant_id' => $this->integer()->notNull(),
            'jour' => $this->string(20)->notNull(), // lundi, mardi, mercredi, etc.
            'heure_debut' => $this->time()->notNull(),
            'heure_fin' => $this->time()->notNull(),
            'salle' => $this->string(50),
            'annee_scolaire' => $this->string(20)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-emploi_du_temps-classe_id',
            '{{%emploi_du_temps}}',
            'classe_id',
            '{{%classe}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-emploi_du_temps-matiere_id',
            '{{%emploi_du_temps}}',
            'matiere_id',
            '{{%matiere}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-emploi_du_temps-enseignant_id',
            '{{%emploi_du_temps}}',
            'enseignant_id',
            '{{%enseignant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-emploi_du_temps-jour', '{{%emploi_du_temps}}', 'jour');
        $this->createIndex('idx-emploi_du_temps-classe', '{{%emploi_du_temps}}', 'classe_id');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-emploi_du_temps-enseignant_id', '{{%emploi_du_temps}}');
        $this->dropForeignKey('fk-emploi_du_temps-matiere_id', '{{%emploi_du_temps}}');
        $this->dropForeignKey('fk-emploi_du_temps-classe_id', '{{%emploi_du_temps}}');
        $this->dropTable('{{%emploi_du_temps}}');
    }
}

