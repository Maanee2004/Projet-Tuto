<?php

use yii\db\Migration;

/**
 * Migration pour créer la table matiere
 */
class m240101_000005_create_matiere_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%matiere}}', [
            'id' => $this->primaryKey(),
            'nom' => $this->string(100)->notNull(),
            'code' => $this->string(20)->notNull()->unique(),
            'description' => $this->string(255),
            'enseignant_id' => $this->integer(),
        ]);

        $this->addForeignKey(
            'fk-matiere-enseignant_id',
            '{{%matiere}}',
            'enseignant_id',
            '{{%enseignant}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-matiere-enseignant_id', '{{%matiere}}');
        $this->dropTable('{{%matiere}}');
    }
}
