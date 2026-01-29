<?php

use yii\db\Migration;

/**
 * Migration pour créer la table inscription
 */
class m240101_000013_create_inscription_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%inscription}}', [
            'id' => $this->primaryKey(),
            'etudiant_id' => $this->integer()->notNull()->unique(),
            'preinscription_id' => $this->integer(),
            'date_inscription' => $this->date()->notNull(),
            'annee_scolaire' => $this->string(20)->notNull(),
            'classe_id' => $this->integer()->notNull(),
            'statut' => $this->string(20)->notNull()->defaultValue('active'), // active, suspendue, terminee
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-inscription-etudiant_id',
            '{{%inscription}}',
            'etudiant_id',
            '{{%etudiant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-inscription-preinscription_id',
            '{{%inscription}}',
            'preinscription_id',
            '{{%preinscription}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-inscription-classe_id',
            '{{%inscription}}',
            'classe_id',
            '{{%classe}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-inscription-date', '{{%inscription}}', 'date_inscription');
        $this->createIndex('idx-inscription-statut', '{{%inscription}}', 'statut');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-inscription-classe_id', '{{%inscription}}');
        $this->dropForeignKey('fk-inscription-preinscription_id', '{{%inscription}}');
        $this->dropForeignKey('fk-inscription-etudiant_id', '{{%inscription}}');
        $this->dropTable('{{%inscription}}');
    }
}

