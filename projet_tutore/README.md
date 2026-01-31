# Module de Gestion des Présences et Absences (Yii)

## Description

Module de gestion des présences et absences développé avec le framework Yii, respectant l'architecture MVC (Model-View-Controller) pour assurer une bonne séparation des responsabilités et une maintenance facilitée.

## Architecture

### Models
Les modèles représentent les entités principales du système :
- **Etudiant** : Gestion des étudiants
- **Classe** : Gestion des classes
- **Matiere** : Gestion des matières
- **Enseignant** : Gestion des enseignants
- **Presence** : Gestion des présences
- **Absence** : Gestion des absences et justificatifs

### Controllers
Les contrôleurs assurent le traitement des actions métier :
- **PresenceController** : Enregistrement des présences
- **AbsenceController** : Gestion des absences et validation des justificatifs
- **StatistiqueController** : Génération des statistiques

### Views
Les vues permettent l'affichage des interfaces utilisateur pour :
- Les enseignants : Formulaires de saisie des présences
- Les étudiants : Consultation de leurs présences/absences
- L'administration : Tableaux de consultation et rapports de suivi

## Sécurité

L'application utilise les mécanismes de sécurité intégrés de Yii :
- Authentification
- Autorisation par rôles (enseignant, étudiant, administrateur)
- Validation des données

## Base de données

Base de données relationnelle pour garantir la fiabilité et la cohérence des informations.

## Installation

1. Installer Yii Framework
2. Configurer la base de données dans `config/db.php`
3. Exécuter les migrations : `php yii migrate`
4. Configurer le serveur web pour pointer vers le dossier `web`

## Structure du projet

```
projet tutore/
├── config/          # Configuration de l'application
├── models/          # Modèles (entités)
├── controllers/     # Contrôleurs
├── views/           # Vues
├── web/             # Point d'entrée web
├── migrations/      # Migrations de base de données
└── runtime/         # Fichiers temporaires
