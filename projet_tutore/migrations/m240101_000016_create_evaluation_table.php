<?php

use yii\db\Migration;

/**
 * Migration pour créer la table evaluation
 */
class m240101_000016_create_evaluation_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%evaluation}}', [
            'id' => $this->primaryKey(),
            'etudiant_id' => $this->integer()->notNull(),
            'matiere_id' => $this->integer()->notNull(),
            'type' => $this->string(50)->notNull(), // controle, examen, tp, projet, etc.
            'note' => $this->decimal(5, 2)->notNull(), // Note sur 20
            'note_sur' => $this->decimal(5, 2)->defaultValue(20), // Note sur combien (par défaut 20)
            'date_evaluation' => $this->date()->notNull(),
            'coefficient' => $this->integer()->defaultValue(1),
            'appreciation' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-evaluation-etudiant_id',
            '{{%evaluation}}',
            'etudiant_id',
            '{{%etudiant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-evaluation-matiere_id',
            '{{%evaluation}}',
            'matiere_id',
            '{{%matiere}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-evaluation-date', '{{%evaluation}}', 'date_evaluation');
        $this->createIndex('idx-evaluation-type', '{{%evaluation}}', 'type');
        $this->createIndex('idx-evaluation-etudiant-matiere', '{{%evaluation}}', ['etudiant_id', 'matiere_id']);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-evaluation-matiere_id', '{{%evaluation}}');
        $this->dropForeignKey('fk-evaluation-etudiant_id', '{{%evaluation}}');
        $this->dropTable('{{%evaluation}}');
    }
}

