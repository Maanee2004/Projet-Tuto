# Guide d'Installation et d'Exécution

## Problème détecté : Extension OpenSSL non activée

Pour installer les dépendances avec Composer, vous devez activer l'extension OpenSSL dans PHP.

## Solution 1 : Activer OpenSSL dans PHP (Recommandé)

### Étape 1 : Trouver le fichier php.ini

1. Ouvrez un terminal PowerShell
2. Exécutez : `php --ini`
3. Notez le chemin du fichier de configuration

Si aucun fichier n'est chargé, cherchez `php.ini` dans le dossier d'installation de PHP (généralement `C:\php\` ou similaire).

### Étape 2 : Activer l'extension OpenSSL

1. Ouvrez le fichier `php.ini` avec un éditeur de texte (en tant qu'administrateur)
2. Cherchez la ligne : `;extension=openssl`
3. Supprimez le point-virgule `;` pour la décommenter : `extension=openssl`
4. Si la ligne n'existe pas, ajoutez-la dans la section `[PHP]`
5. Sauvegardez le fichier

### Étape 3 : Vérifier

Exécutez : `php -m | findstr openssl`

Si vous voyez `openssl`, l'extension est activée !

## Solution 2 : Installation manuelle (Alternative)

Si vous ne pouvez pas activer OpenSSL, vous pouvez :

1. Télécharger Composer globalement depuis : https://getcomposer.org/download/
2. Installer Composer avec l'installateur Windows qui gère OpenSSL automatiquement

## Après avoir activé OpenSSL

Une fois OpenSSL activé, exécutez dans le dossier du projet :

```powershell
# Installer les dépendances
php composer.phar install

# Créer la base de données MySQL
# Connectez-vous à MySQL et exécutez :
# CREATE DATABASE gestion_presences CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Exécuter les migrations
php yii.bat migrate

# Démarrer le serveur
php -S localhost:8080 -t web
```

## Accès à l'application

Une fois le serveur démarré, ouvrez votre navigateur à : **http://localhost:8080**

### Comptes par défaut :

- **Administrateur** : `admin` / `admin123`
- **Enseignant** : `enseignant` / `enseignant123`
- **Étudiant** : `etudiant` / `etudiant123`

## Configuration de la base de données

Le fichier `config/db.php` est configuré par défaut pour :
- Host: `localhost`
- Database: `gestion_presences`
- Username: `root`
- Password: (vide)

Modifiez ces paramètres selon votre configuration MySQL.

