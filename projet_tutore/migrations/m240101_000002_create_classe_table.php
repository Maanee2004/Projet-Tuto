<?php

use yii\db\Migration;

/**
 * Migration pour créer la table classe
 */
class m240101_000002_create_classe_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%classe}}', [
            'id' => $this->primaryKey(),
            'nom' => $this->string(100)->notNull(),
            'niveau' => $this->string(50)->notNull(),
            'annee_scolaire' => $this->string(20)->notNull(),
            'description' => $this->string(255),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%classe}}');
    }
}
