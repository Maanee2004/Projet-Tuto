<?php

use yii\db\Migration;

/**
 * Migration pour créer la table presence
 */
class m240101_000007_create_presence_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%presence}}', [
            'id' => $this->primaryKey(),
            'etudiant_id' => $this->integer()->notNull(),
            'matiere_id' => $this->integer()->notNull(),
            'enseignant_id' => $this->integer()->notNull(),
            'date' => $this->date()->notNull(),
            'heure_debut' => $this->time(),
            'heure_fin' => $this->time(),
            'statut' => $this->string(20)->notNull(),
            'remarque' => $this->string(255),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-presence-etudiant_id',
            '{{%presence}}',
            'etudiant_id',
            '{{%etudiant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-presence-matiere_id',
            '{{%presence}}',
            'matiere_id',
            '{{%matiere}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-presence-enseignant_id',
            '{{%presence}}',
            'enseignant_id',
            '{{%enseignant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-presence-date', '{{%presence}}', 'date');
        $this->createIndex('idx-presence-etudiant-date', '{{%presence}}', ['etudiant_id', 'date']);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-presence-enseignant_id', '{{%presence}}');
        $this->dropForeignKey('fk-presence-matiere_id', '{{%presence}}');
        $this->dropForeignKey('fk-presence-etudiant_id', '{{%presence}}');
        $this->dropTable('{{%presence}}');
    }
}
