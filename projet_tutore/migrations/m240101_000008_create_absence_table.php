<?php

use yii\db\Migration;

/**
 * Migration pour créer la table absence
 */
class m240101_000008_create_absence_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%absence}}', [
            'id' => $this->primaryKey(),
            'etudiant_id' => $this->integer()->notNull(),
            'matiere_id' => $this->integer()->notNull(),
            'date_debut' => $this->date()->notNull(),
            'date_fin' => $this->date(),
            'motif' => $this->string(255)->notNull(),
            'justificatif' => $this->text(),
            'statut_justificatif' => $this->string(20)->defaultValue('en_attente'),
            'date_justificatif' => $this->datetime(),
            'remarque' => $this->string(255),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-absence-etudiant_id',
            '{{%absence}}',
            'etudiant_id',
            '{{%etudiant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-absence-matiere_id',
            '{{%absence}}',
            'matiere_id',
            '{{%matiere}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-absence-date_debut', '{{%absence}}', 'date_debut');
        $this->createIndex('idx-absence-statut_justificatif', '{{%absence}}', 'statut_justificatif');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-absence-matiere_id', '{{%absence}}');
        $this->dropForeignKey('fk-absence-etudiant_id', '{{%absence}}');
        $this->dropTable('{{%absence}}');
    }
}
