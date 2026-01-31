<?php

use yii\db\Migration;

/**
 * Migration pour créer la table enseignant
 */
class m240101_000003_create_enseignant_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%enseignant}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'nom' => $this->string(100)->notNull(),
            'prenom' => $this->string(100)->notNull(),
            'numero_enseignant' => $this->string(50)->notNull()->unique(),
            'email' => $this->string(255),
            'telephone' => $this->string(20),
            'specialite' => $this->string(100),
        ]);

        $this->addForeignKey(
            'fk-enseignant-user_id',
            '{{%enseignant}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-enseignant-user_id', '{{%enseignant}}');
        $this->dropTable('{{%enseignant}}');
    }
}
