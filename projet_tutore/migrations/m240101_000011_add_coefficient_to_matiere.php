<?php

use yii\db\Migration;

/**
 * Migration pour ajouter le champ coefficient à la table matiere
 */
class m240101_000011_add_coefficient_to_matiere extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%matiere}}', 'coefficient', $this->integer()->notNull()->defaultValue(1)->after('code'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%matiere}}', 'coefficient');
    }
}

