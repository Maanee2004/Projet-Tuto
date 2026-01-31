# Script pour démarrer le serveur de développement
Write-Host "=== Démarrage du serveur Yii2 ===" -ForegroundColor Cyan
Write-Host "Le serveur sera accessible à: http://localhost:8080" -ForegroundColor Green
Write-Host "Appuyez sur Ctrl+C pour arrêter le serveur`n" -ForegroundColor Yellow

php -S localhost:8080 -t web

