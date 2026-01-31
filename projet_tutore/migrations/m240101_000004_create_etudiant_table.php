<?php

use yii\db\Migration;

/**
 * Migration pour créer la table etudiant
 */
class m240101_000004_create_etudiant_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%etudiant}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'nom' => $this->string(100)->notNull(),
            'prenom' => $this->string(100)->notNull(),
            'numero_etudiant' => $this->string(50)->notNull()->unique(),
            'classe_id' => $this->integer()->notNull(),
            'date_naissance' => $this->date(),
            'email' => $this->string(255),
            'telephone' => $this->string(20),
        ]);

        $this->addForeignKey(
            'fk-etudiant-user_id',
            '{{%etudiant}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-etudiant-classe_id',
            '{{%etudiant}}',
            'classe_id',
            '{{%classe}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-etudiant-classe_id', '{{%etudiant}}');
        $this->dropForeignKey('fk-etudiant-user_id', '{{%etudiant}}');
        $this->dropTable('{{%etudiant}}');
    }
}
