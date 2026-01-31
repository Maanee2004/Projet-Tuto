# Guide d'installation - Module de Gestion des Présences et Absences

## Prérequis

- PHP >= 7.4.0
- MySQL >= 5.7 ou MariaDB >= 10.2
- Composer (gestionnaire de dépendances PHP)
- Serveur web (Apache/Nginx) ou serveur de développement PHP intégré

## Installation

### 1. Installer les dépendances

```bash
composer install
```

### 2. Configurer la base de données

Modifiez le fichier `config/db.php` avec vos paramètres de connexion :

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=gestion_presences',
    'username' => 'votre_utilisateur',
    'password' => 'votre_mot_de_passe',
    'charset' => 'utf8',
];
```

### 3. Créer la base de données

Créez la base de données MySQL :

```sql
CREATE DATABASE gestion_presences CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Exécuter les migrations

Exécutez les migrations pour créer les tables :

```bash
php yii migrate
```

Ou sur Windows :

```bash
yii.bat migrate
```

### 5. Configurer le serveur web

#### Apache

Assurez-vous que le module `mod_rewrite` est activé et configurez votre VirtualHost pour pointer vers le dossier `web/`.

#### Serveur de développement PHP intégré

```bash
php -S localhost:8080 -t web
```

L'application sera accessible à l'adresse : http://localhost:8080

## Comptes par défaut

Après l'installation, les comptes suivants sont créés :

- **Administrateur** :
  - Username: `admin`
  - Password: `admin123`
  - Rôle: Administrateur

- **Enseignant** :
  - Username: `enseignant`
  - Password: `enseignant123`
  - Rôle: Enseignant

- **Étudiant** :
  - Username: `etudiant`
  - Password: `etudiant123`
  - Rôle: Étudiant

**⚠️ IMPORTANT :** Changez ces mots de passe après la première connexion en production !

## Structure des rôles

### Administrateur
- Accès complet à toutes les fonctionnalités
- Gestion des utilisateurs, classes, matières
- Validation des justificatifs d'absence

### Enseignant
- Enregistrement des présences pour ses matières
- Consultation des présences/absences
- Validation des justificatifs d'absence

### Étudiant
- Consultation de ses propres présences/absences
- Déclaration d'absences avec justificatifs
- Consultation de ses statistiques

## Utilisation

### Enregistrer des présences (Enseignant)

1. Connectez-vous avec un compte enseignant
2. Allez dans "Présences" > "Enregistrer les présences"
3. Sélectionnez la classe et la matière
4. Choisissez la date
5. Remplissez le statut pour chaque étudiant
6. Cliquez sur "Enregistrer les présences"

### Déclarer une absence (Étudiant)

1. Connectez-vous avec un compte étudiant
2. Allez dans "Absences" > "Créer une absence"
3. Remplissez le formulaire (matière, dates, motif, justificatif)
4. Enregistrez

### Valider un justificatif (Administrateur/Enseignant)

1. Allez dans "Absences"
2. Cliquez sur une absence avec justificatif en attente
3. Cliquez sur "Valider" ou "Refuser"

### Consulter les statistiques

1. Allez dans "Statistiques"
2. Consultez les statistiques par classe, matière ou étudiant
3. Cliquez sur "Voir le rapport" pour plus de détails

## Dépannage

### Erreur de connexion à la base de données

Vérifiez :
- Les paramètres dans `config/db.php`
- Que la base de données existe
- Que l'utilisateur MySQL a les droits nécessaires

### Erreur 404 sur les pages

Vérifiez :
- Que `mod_rewrite` est activé (Apache)
- La configuration de votre serveur web
- Les règles dans `.htaccess`

### Problèmes avec les migrations

Si les migrations échouent :
- Vérifiez que la base de données est vide ou supprimez les tables existantes
- Vérifiez les logs dans `runtime/logs/`

## Support

Pour toute question ou problème, consultez la documentation Yii2 : https://www.yiiframework.com/doc/guide/2.0/en
