# Guide d'Exécution Rapide

## ⚠️ Problème : Extension OpenSSL requise

Pour exécuter ce projet, vous devez activer l'extension OpenSSL dans PHP.

## 🔧 Solution Rapide

### Option 1 : Activer OpenSSL dans MAMP

1. Ouvrez MAMP
2. Allez dans **File > Edit Template > PHP > php.ini**
3. Cherchez `;extension=openssl` ou `;extension=php_openssl.dll`
4. Décommentez la ligne (supprimez le `;`)
5. Redémarrez MAMP

### Option 2 : Créer php.ini dans MAMP

Si le fichier n'existe pas :

1. Copiez `php.ini-development` ou `php.ini-production` vers `php.ini`
2. Ouvrez `php.ini` 
3. Cherchez et décommentez : `extension=openssl`
4. Sauvegardez

### Option 3 : Utiliser Composer global

1. Téléchargez et installez Composer depuis : https://getcomposer.org/download/
2. L'installateur Windows gère OpenSSL automatiquement

## 📋 Étapes d'Exécution (après activation d'OpenSSL)

```powershell
# 1. Aller dans le dossier du projet
cd "projet tutore"

# 2. Installer les dépendances
php composer.phar install

# 3. Créer la base de données MySQL
# Ouvrez MySQL et exécutez :
mysql -u root -e "CREATE DATABASE gestion_presences CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Exécuter les migrations
php yii.bat migrate

# 5. Démarrer le serveur
php -S localhost:8080 -t web
```

## 🌐 Accès

Ouvrez votre navigateur : **http://localhost:8080**

### 🔑 Comptes de test

- **Admin** : `admin` / `admin123`
- **Enseignant** : `enseignant` / `enseignant123`  
- **Étudiant** : `etudiant` / `etudiant123`

## ⚙️ Configuration Base de Données

Le fichier `config/db.php` est configuré pour :
- Host: `localhost`
- Database: `gestion_presences`
- User: `root`
- Password: (vide)

Modifiez selon votre configuration MySQL/MAMP.

## 🔌 API REST

Le projet inclut une API REST complète accessible via `/api`.

### Démarrer le serveur API

```powershell
php -S localhost:8080 -t web/api
```

Ou utilisez le serveur web principal et accédez à `/api` depuis l'application web.

### Documentation API

Consultez le fichier `API_DOCUMENTATION.md` pour la documentation complète de l'API.

### Exemple d'utilisation API

```bash
# Connexion
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'

# Obtenir les présences (avec le token reçu)
curl -X GET http://localhost:8080/api/presence \
  -H "Authorization: Bearer {votre_token}"
```

### Endpoints API disponibles

- **Authentification**: `/api/auth/login`, `/api/auth/logout`, `/api/auth/me`
- **Présences**: `/api/presence` (GET, POST, PUT, DELETE)
- **Absences**: `/api/absence` (GET, POST, PUT, DELETE)
- **Étudiants**: `/api/etudiant` (GET, POST, PUT, DELETE)
- **Statistiques**: `/api/statistique` (GET)

