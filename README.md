# Rehoboth — API Laravel

Backend de la plateforme de formations chrétiennes Rehoboth. Fournit l'API REST
consommée par le frontend React (`../front`).

## Stack
- Laravel 12 / PHP 8.2
- MySQL 8 (base `rehoboth`)
- Authentification admin via Laravel Sanctum (token Bearer)

## Installation

```bash
composer install
php artisan key:generate

# Créer la base puis configurer .env (DB_DATABASE=rehoboth, DB_USERNAME, DB_PASSWORD)
mysql -u root -p -e "CREATE DATABASE rehoboth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan migrate:fresh --seed
php artisan storage:link   # requis : les photos d'inscription sont servies depuis /storage
php artisan serve --port=8080
```

> Les photos envoyées en base64 sont décodées et stockées comme fichiers sur le
> disque `public` (plus de base64 en base). Le token admin Sanctum expire après 24h.

### Configuration base de données (`.env`)
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rehoboth
DB_USERNAME=root
DB_PASSWORD=root
```

> Le frontend pointe par défaut sur `http://localhost:8080/api`
> (voir `../front/.env`). On évite le port 8000 (utilisé par une autre app).

## Authentification

Le back office est protégé par un mot de passe unique défini dans `.env` :

```
ADMIN_PASSWORD="Rehoboth@2026!"
```

`POST /api/auth/login` avec `{ "password": "..." }` renvoie un token Sanctum à
envoyer ensuite dans l'en-tête `Authorization: Bearer <token>`.

## Endpoints

### Public
| Méthode | URL | Description |
|--------|-----|-------------|
| GET | `/api/formations` | Liste des formations (avec niveaux) |
| GET | `/api/formations/{id}` | Détail d'une formation |
| GET | `/api/formations/{id}/videos` | Vidéos d'une formation |
| GET | `/api/formations/{id}/publications` | Publications d'une formation |
| GET | `/api/videos?formation_id=` | Liste des vidéos |
| GET | `/api/publications?formation_id=` | Liste des publications |
| POST | `/api/publications/{id}/like` | Incrémente les likes |
| POST | `/api/registrations` | Inscription d'un participant |
| POST | `/api/auth/login` | Connexion admin |

### Protégé (Bearer token)
| Méthode | URL | Description |
|--------|-----|-------------|
| GET | `/api/admin/dashboard` | Statistiques du tableau de bord |
| GET | `/api/registrations` | Liste des inscriptions |
| PUT/DELETE | `/api/registrations/{id}` | Modifier / supprimer |
| POST/PUT/DELETE | `/api/videos[/{id}]` | CRUD vidéos |
| POST/PUT/DELETE | `/api/publications[/{id}]` | CRUD publications |
| POST | `/api/auth/logout` | Déconnexion |

## Modèle de données
- **formations** (id slug) → **levels**, **videos**, **publications**, **registrations**
- Les ressources API renvoient du `camelCase` (ex. `dayShort`, `formationId`,
  `badgeDownloaded`) pour coller au frontend.
