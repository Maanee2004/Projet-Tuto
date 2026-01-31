# Script d'installation et d'exécution du projet Yii2
# Module de Gestion des Présences et Absences

Write-Host "=== Installation du projet Yii2 ===" -ForegroundColor Cyan

# Étape 1: Vérifier PHP
Write-Host "`n[1/5] Vérification de PHP..." -ForegroundColor Yellow
$phpVersion = php -r "echo PHP_VERSION;"
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERREUR: PHP n'est pas installé ou n'est pas dans le PATH" -ForegroundColor Red
    exit 1
}
Write-Host "PHP version: $phpVersion" -ForegroundColor Green

# Étape 2: Installer Composer si nécessaire
Write-Host "`n[2/5] Vérification de Composer..." -ForegroundColor Yellow
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    Write-Host "Composer n'est pas installé. Installation en cours..." -ForegroundColor Yellow
    
    # Télécharger Composer
    if (-not (Test-Path "composer.phar")) {
        Write-Host "Téléchargement de Composer..." -ForegroundColor Yellow
        try {
            Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile "composer.phar"
            Write-Host "Composer téléchargé avec succès!" -ForegroundColor Green
        } catch {
            Write-Host "ERREUR: Impossible de télécharger Composer automatiquement." -ForegroundColor Red
            Write-Host "Veuillez télécharger Composer manuellement depuis: https://getcomposer.org/download/" -ForegroundColor Yellow
            Write-Host "Ou installez Composer globalement: https://getcomposer.org/doc/00-intro.md" -ForegroundColor Yellow
            exit 1
        }
    }
    
    # Utiliser composer.phar local
    $composerCmd = "php composer.phar"
} else {
    $composerCmd = "composer"
    Write-Host "Composer est installé!" -ForegroundColor Green
}

# Étape 3: Installer les dépendances
Write-Host "`n[3/5] Installation des dépendances Composer..." -ForegroundColor Yellow
if (-not (Test-Path "vendor")) {
    Invoke-Expression "$composerCmd install"
    if ($LASTEXITCODE -ne 0) {
        Write-Host "ERREUR: Échec de l'installation des dépendances" -ForegroundColor Red
        exit 1
    }
    Write-Host "Dépendances installées avec succès!" -ForegroundColor Green
} else {
    Write-Host "Les dépendances sont déjà installées." -ForegroundColor Green
}

# Étape 4: Créer la base de données
Write-Host "`n[4/5] Configuration de la base de données..." -ForegroundColor Yellow
Write-Host "Veuillez créer la base de données MySQL manuellement:" -ForegroundColor Yellow
Write-Host "  CREATE DATABASE gestion_presences CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" -ForegroundColor Cyan
Write-Host "`nAppuyez sur Entrée une fois la base de données créée..." -ForegroundColor Yellow
Read-Host

# Étape 5: Exécuter les migrations
Write-Host "`n[5/5] Exécution des migrations..." -ForegroundColor Yellow
if (Test-Path "yii.bat") {
    php yii.bat migrate --interactive=0
} else {
    php yii migrate --interactive=0
}

if ($LASTEXITCODE -ne 0) {
    Write-Host "ERREUR: Échec des migrations" -ForegroundColor Red
    exit 1
}

Write-Host "`n=== Installation terminée avec succès! ===" -ForegroundColor Green
Write-Host "`nPour démarrer le serveur de développement:" -ForegroundColor Cyan
Write-Host "  php -S localhost:8080 -t web" -ForegroundColor Yellow
Write-Host "`nPuis ouvrez votre navigateur à: http://localhost:8080" -ForegroundColor Cyan
Write-Host "`nComptes par défaut:" -ForegroundColor Cyan
Write-Host "  Admin: admin / admin123" -ForegroundColor Yellow
Write-Host "  Enseignant: enseignant / enseignant123" -ForegroundColor Yellow
Write-Host "  Étudiant: etudiant / etudiant123" -ForegroundColor Yellow

