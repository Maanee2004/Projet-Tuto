<?php

use yii\db\Migration;
use app\models\User;

/**
 * Migration pour insérer des données initiales
 */
class m240101_000009_insert_initial_data extends Migration
{
    public function safeUp()
    {
        // Créer un utilisateur administrateur par défaut
        $admin = new User();
        $admin->username = 'admin';
        $admin->email = 'admin@example.com';
        $admin->setPassword('admin123');
        $admin->generateAuthKey();
        $admin->role = User::ROLE_ADMIN;
        $admin->created_at = time();
        $admin->updated_at = time();
        $admin->save(false);

        // Créer un utilisateur enseignant par défaut
        $enseignant = new User();
        $enseignant->username = 'enseignant';
        $enseignant->email = 'enseignant@example.com';
        $enseignant->setPassword('enseignant123');
        $enseignant->generateAuthKey();
        $enseignant->role = User::ROLE_ENSEIGNANT;
        $enseignant->created_at = time();
        $enseignant->updated_at = time();
        $enseignant->save(false);

        // Créer un utilisateur étudiant par défaut
        $etudiant = new User();
        $etudiant->username = 'etudiant';
        $etudiant->email = 'etudiant@example.com';
        $etudiant->setPassword('etudiant123');
        $etudiant->generateAuthKey();
        $etudiant->role = User::ROLE_ETUDIANT;
        $etudiant->created_at = time();
        $etudiant->updated_at = time();
        $etudiant->save(false);
    }

    public function safeDown()
    {
        User::deleteAll(['username' => ['admin', 'enseignant', 'etudiant']]);
    }
}
