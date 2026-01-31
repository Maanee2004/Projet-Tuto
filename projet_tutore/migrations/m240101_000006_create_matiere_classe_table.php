<?php

use yii\db\Migration;

/**
 * Migration pour créer la table matiere_classe (table de liaison)
 */
class m240101_000006_create_matiere_classe_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%matiere_classe}}', [
            'id' => $this->primaryKey(),
            'matiere_id' => $this->integer()->notNull(),
            'classe_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-matiere_classe-matiere_id',
            '{{%matiere_classe}}',
            'matiere_id',
            '{{%matiere}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-matiere_classe-classe_id',
            '{{%matiere_classe}}',
            'classe_id',
            '{{%classe}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-matiere_classe-unique', '{{%matiere_classe}}', ['matiere_id', 'classe_id'], true);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-matiere_classe-classe_id', '{{%matiere_classe}}');
        $this->dropForeignKey('fk-matiere_classe-matiere_id', '{{%matiere_classe}}');
        $this->dropTable('{{%matiere_classe}}');
    }
}
