# Documentation de l'API REST

## Base URL

```
http://localhost:8080/api
```

## Authentification

L'API utilise l'authentification Bearer Token. Pour obtenir un token, vous devez vous connecter via l'endpoint `/api/auth/login`.

### Obtenir un token

**POST** `/api/auth/login`

**Body:**
```json
{
  "username": "admin",
  "password": "admin123"
}
```

**Réponse:**
```json
{
  "success": true,
  "token": "votre_token_ici",
  "user": {
    "id": 1,
    "username": "admin",
    "email": "admin@example.com",
    "role": "admin"
  }
}
```

### Utiliser le token

Ajoutez le header suivant à toutes les requêtes :
```
Authorization: Bearer {votre_token}
```

## Endpoints

### Authentification

#### POST /api/auth/login
Connexion et obtention d'un token d'accès.

#### POST /api/auth/logout
Déconnexion et invalidation du token.

#### GET /api/auth/me
Obtenir les informations de l'utilisateur connecté.

**Réponse:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "username": "admin",
    "email": "admin@example.com",
    "role": "admin"
  }
}
```

### Présences

#### GET /api/presence
Liste toutes les présences (filtrées selon le rôle de l'utilisateur).

**Paramètres de requête:**
- `etudiant_id` (int) - Filtrer par étudiant
- `matiere_id` (int) - Filtrer par matière
- `date` (string) - Filtrer par date (format: YYYY-MM-DD)
- `statut` (string) - Filtrer par statut (present, absent, retard, excuse)
- `page` (int) - Numéro de page
- `pageSize` (int) - Nombre d'éléments par page

**Exemple:**
```
GET /api/presence?etudiant_id=1&date=2024-01-15
```

#### GET /api/presence/{id}
Obtenir une présence spécifique.

#### POST /api/presence
Créer une nouvelle présence.

**Body:**
```json
{
  "etudiant_id": 1,
  "matiere_id": 1,
  "enseignant_id": 1,
  "date": "2024-01-15",
  "heure_debut": "08:00:00",
  "heure_fin": "10:00:00",
  "statut": "present",
  "remarque": "Remarque optionnelle"
}
```

#### PUT /api/presence/{id}
Mettre à jour une présence.

#### DELETE /api/presence/{id}
Supprimer une présence (admin uniquement).

### Absences

#### GET /api/absence
Liste toutes les absences (filtrées selon le rôle de l'utilisateur).

**Paramètres de requête:**
- `etudiant_id` (int) - Filtrer par étudiant
- `matiere_id` (int) - Filtrer par matière
- `statut_justificatif` (string) - Filtrer par statut (en_attente, valide, refuse)
- `date_debut` (string) - Date de début
- `date_fin` (string) - Date de fin
- `page` (int) - Numéro de page
- `pageSize` (int) - Nombre d'éléments par page

#### GET /api/absence/{id}
Obtenir une absence spécifique.

#### POST /api/absence
Créer une nouvelle absence.

**Body:**
```json
{
  "etudiant_id": 1,
  "matiere_id": 1,
  "date_debut": "2024-01-15",
  "date_fin": "2024-01-16",
  "motif": "Maladie",
  "justificatif": "Certificat médical"
}
```

#### PUT /api/absence/{id}
Mettre à jour une absence.

#### DELETE /api/absence/{id}
Supprimer une absence (admin uniquement).

#### POST /api/absence/{id}/valider-justificatif
Valider ou refuser un justificatif (admin/enseignant uniquement).

**Body:**
```json
{
  "statut": "valide",
  "remarque": "Justificatif accepté"
}
```

**Statuts possibles:** `valide`, `refuse`

### Étudiants

#### GET /api/etudiant
Liste tous les étudiants.

**Paramètres de requête:**
- `classe_id` (int) - Filtrer par classe
- `numero_etudiant` (string) - Filtrer par numéro étudiant
- `search` (string) - Recherche dans nom, prénom, numéro étudiant
- `page` (int) - Numéro de page
- `pageSize` (int) - Nombre d'éléments par page

#### GET /api/etudiant/{id}
Obtenir un étudiant spécifique.

#### POST /api/etudiant
Créer un nouvel étudiant (admin uniquement).

#### PUT /api/etudiant/{id}
Mettre à jour un étudiant (admin uniquement).

#### DELETE /api/etudiant/{id}
Supprimer un étudiant (admin uniquement).

### Statistiques

#### GET /api/statistique
Obtenir les statistiques générales.

**Paramètres de requête:**
- `date_debut` (string) - Date de début (défaut: premier jour du mois)
- `date_fin` (string) - Date de fin (défaut: aujourd'hui)
- `classe_id` (int) - Filtrer par classe
- `matiere_id` (int) - Filtrer par matière

**Réponse:**
```json
{
  "success": true,
  "data": {
    "periode": {
      "date_debut": "2024-01-01",
      "date_fin": "2024-01-31"
    },
    "presences": {
      "total": 150,
      "presents": 120,
      "absents": 20,
      "retards": 8,
      "excuses": 2,
      "taux_presence": 80.0
    },
    "absences": {
      "total": 25,
      "validees": 15,
      "refusees": 5,
      "en_attente": 5
    }
  }
}
```

#### GET /api/statistique/etudiant?id={etudiant_id}
Obtenir les statistiques d'un étudiant spécifique.

**Paramètres de requête:**
- `id` (int) - ID de l'étudiant (requis)
- `date_debut` (string) - Date de début
- `date_fin` (string) - Date de fin
- `matiere_id` (int) - Filtrer par matière

## Codes de réponse HTTP

- `200` - Succès
- `201` - Créé avec succès
- `400` - Requête invalide
- `401` - Non authentifié
- `403` - Accès interdit
- `404` - Ressource non trouvée
- `500` - Erreur serveur

## Format des réponses

### Succès
```json
{
  "success": true,
  "data": { ... }
}
```

### Erreur
```json
{
  "success": false,
  "message": "Message d'erreur",
  "errors": { ... }
}
```

## Permissions par rôle

### Admin
- Accès complet à toutes les ressources
- Peut créer, modifier, supprimer toutes les entités
- Peut valider les justificatifs

### Enseignant
- Peut consulter et créer des présences pour ses matières
- Peut consulter les absences
- Peut valider les justificatifs

### Étudiant
- Peut consulter ses propres présences et absences
- Peut créer ses propres absences
- Peut consulter ses propres statistiques

## Exemples d'utilisation

### Exemple avec cURL

```bash
# Connexion
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'

# Obtenir les présences
curl -X GET http://localhost:8080/api/presence \
  -H "Authorization: Bearer {votre_token}"

# Créer une présence
curl -X POST http://localhost:8080/api/presence \
  -H "Authorization: Bearer {votre_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "etudiant_id": 1,
    "matiere_id": 1,
    "enseignant_id": 1,
    "date": "2024-01-15",
    "statut": "present"
  }'
```

### Exemple avec JavaScript (Fetch)

```javascript
// Connexion
const loginResponse = await fetch('http://localhost:8080/api/auth/login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    username: 'admin',
    password: 'admin123'
  })
});

const { token } = await loginResponse.json();

// Obtenir les présences
const presencesResponse = await fetch('http://localhost:8080/api/presence', {
  headers: {
    'Authorization': `Bearer ${token}`
  }
});

const presences = await presencesResponse.json();
```

## CORS

L'API est configurée pour accepter les requêtes depuis n'importe quelle origine. Pour la production, vous devriez restreindre cela aux domaines autorisés.

