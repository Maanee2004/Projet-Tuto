<?php

use yii\db\Migration;

/**
 * Migration pour créer la table preinscription
 */
class m240101_000012_create_preinscription_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%preinscription}}', [
            'id' => $this->primaryKey(),
            'etudiant_id' => $this->integer()->notNull(),
            'administrateur_id' => $this->integer(), // User avec role='admin'
            'date_preinscription' => $this->date()->notNull(),
            'statut' => $this->string(20)->notNull()->defaultValue('en_attente'), // en_attente, validee, refusee
            'classe_id' => $this->integer()->notNull(),
            'date_validation' => $this->datetime(),
            'remarque' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-preinscription-etudiant_id',
            '{{%preinscription}}',
            'etudiant_id',
            '{{%etudiant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-preinscription-administrateur_id',
            '{{%preinscription}}',
            'administrateur_id',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-preinscription-classe_id',
            '{{%preinscription}}',
            'classe_id',
            '{{%classe}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-preinscription-statut', '{{%preinscription}}', 'statut');
        $this->createIndex('idx-preinscription-date', '{{%preinscription}}', 'date_preinscription');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-preinscription-classe_id', '{{%preinscription}}');
        $this->dropForeignKey('fk-preinscription-administrateur_id', '{{%preinscription}}');
        $this->dropForeignKey('fk-preinscription-etudiant_id', '{{%preinscription}}');
        $this->dropTable('{{%preinscription}}');
    }
}

