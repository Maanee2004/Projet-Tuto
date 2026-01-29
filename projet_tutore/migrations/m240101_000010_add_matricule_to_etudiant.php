<?php

use yii\db\Migration;

/**
 * Migration pour ajouter le champ matricule à la table etudiant
 */
class m240101_000010_add_matricule_to_etudiant extends Migration
{
    public function safeUp()
    {
        // Le champ numero_etudiant existe déjà, on peut l'utiliser comme matricule
        // Mais ajoutons un alias matricule si nécessaire
        $this->addColumn('{{%etudiant}}', 'matricule', $this->string(50)->unique()->after('numero_etudiant'));
        
        // Copier les valeurs de numero_etudiant vers matricule
        $this->execute("UPDATE {{%etudiant}} SET matricule = numero_etudiant WHERE matricule IS NULL");
    }

    public function safeDown()
    {
        $this->dropColumn('{{%etudiant}}', 'matricule');
    }
}

