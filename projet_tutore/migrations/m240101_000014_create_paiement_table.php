<?php

use yii\db\Migration;

/**
 * Migration pour créer la table paiement
 */
class m240101_000014_create_paiement_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%paiement}}', [
            'id' => $this->primaryKey(),
            'inscription_id' => $this->integer()->notNull(),
            'montant' => $this->decimal(10, 2)->notNull(),
            'date_paiement' => $this->date()->notNull(),
            'type' => $this->string(50)->notNull(), // frais_inscription, frais_scolarite, frais_examen, etc.
            'mode_paiement' => $this->string(50), // especes, cheque, virement, carte
            'reference' => $this->string(100),
            'statut' => $this->string(20)->notNull()->defaultValue('valide'), // valide, annule, rembourse
            'remarque' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-paiement-inscription_id',
            '{{%paiement}}',
            'inscription_id',
            '{{%inscription}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-paiement-date', '{{%paiement}}', 'date_paiement');
        $this->createIndex('idx-paiement-type', '{{%paiement}}', 'type');
        $this->createIndex('idx-paiement-statut', '{{%paiement}}', 'statut');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-paiement-inscription_id', '{{%paiement}}');
        $this->dropTable('{{%paiement}}');
    }
}

