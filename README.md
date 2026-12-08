# API Bibliothèque

API REST de gestion de bibliothèque développée avec **Laravel 13** et sécurisée par **Laravel Sanctum**. Elle permet de gérer des catégories, des auteurs, des livres ainsi que les emprunts et retours, avec deux niveaux d'accès : administrateur et utilisateur.

## Fonctionnalités

- Inscription, connexion et déconnexion avec des tokens Sanctum.
- CRUD complet des catégories, auteurs et livres.
- Relations entre les livres, leurs catégories et leurs auteurs.
- Emprunt d'un livre disponible, calcul d'une date de retour à 14 jours, retour du livre.
- Historique des emprunts de l'utilisateur connecté.
- Recherche par titre, filtres par catégorie, auteur et disponibilité.
- Pagination des livres (10 par page par défaut).
- API Resources pour des réponses JSON homogènes.
- Rôles `admin` et `user` protégés par un middleware (`403` en cas d'accès interdit).
- Données de démonstration et collection Postman prête à l'emploi.

## Stack technique

| Élément | Version |
| --- | --- |
| PHP | 8.3 ou supérieur |
| Laravel | 13 |
| Authentification | Laravel Sanctum |
| Base de données | SQLite (fichier local, aucun serveur) |
| Tests | PHPUnit |

## Prérequis

- PHP 8.3+ avec les extensions `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`
- Composer
- Git
- Node.js 20+ (uniquement pour `composer dev` et la compilation des assets, facultatif pour l'API)

Aucun serveur MySQL ou MariaDB n'est nécessaire : Laravel utilise SQLite, une base de données stockée dans un simple fichier.

## Installation

```bash
# 1. Cloner le dépôt
git clone https://github.com/azizamaghraoui02-eng/api-bibliotheque-livre.git
cd api-bibliotheque-livre

# 2. Installer les dépendances
composer install

# 3. Créer le fichier d'environnement
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate
```

Créez ensuite le fichier de base SQLite :

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

La configuration du fichier `.env` est déjà prête :

```dotenv
DB_CONNECTION=sqlite
```

Toutes les données sont stockées dans `database/database.sqlite`, sans aucun serveur de base de données à démarrer.

Puis lancez les migrations et les seeders :

```bash
php artisan migrate --seed
```

Enfin, démarrez le serveur local :

```bash
php artisan serve
```

L'API est disponible sur `http://127.0.0.1:8000/api`.

> Si le port 8000 est déjà utilisé par un autre projet, lancez `php artisan serve --port=8010` et utilisez `http://127.0.0.1:8010/api` (pensez à adapter la variable `baseUrl` dans Postman).

Cette API renvoie uniquement du JSON : aucune compilation d'assets n'est nécessaire, `php artisan serve` suffit.

La commande tout-en-un `composer dev` démarre en plus un worker de queue et le serveur Vite. Elle nécessite les dépendances JavaScript. Si vous voyez `'vite' n'est pas reconnu en tant que commande interne ou externe`, exécutez une fois :

```bash
npm install
```

puis relancez `composer dev`. Vous pouvez aussi simplement utiliser `php artisan serve` pour ne pas dépendre de Vite.

> Le fichier `.env` contient des informations sensibles et n'est jamais versionné. Seul `.env.example` est publié.

## Comptes de démonstration

Les seeders créent deux comptes :

| Rôle | Email | Mot de passe |
| --- | --- | --- |
| Administrateur | `admin@bibliotheque.test` | `password` |
| Utilisateur | `user@bibliotheque.test` | `password` |

L'inscription publique crée toujours un compte `user`. Il est impossible de se déclarer administrateur via l'API.

## Authentification

Les routes protégées attendent un token dans l'en-tête `Authorization` :

```http
Authorization: Bearer {token}
```

Le token est renvoyé par `POST /api/register` et `POST /api/login`. La déconnexion (`POST /api/logout`) supprime le token courant.

## Endpoints

Toutes les routes sont préfixées par `/api`. Sauf mention contraire, elles nécessitent un token.

### Authentification

| Méthode | Route | Accès | Description |
| --- | --- | --- | --- |
| POST | `/register` | Public | Inscription (`name`, `email`, `password`, `password_confirmation`) |
| POST | `/login` | Public | Connexion (`email`, `password`) |
| GET | `/user` | Authentifié | Profil de l'utilisateur connecté |
| POST | `/logout` | Authentifié | Déconnexion et suppression du token |

### Catégories

| Méthode | Route | Accès | Description |
| --- | --- | --- | --- |
| GET | `/categories` | Authentifié | Liste des catégories |
| GET | `/categories/{id}` | Authentifié | Détail d'une catégorie |
| POST | `/categories` | Admin | Créer une catégorie |
| PUT/PATCH | `/categories/{id}` | Admin | Modifier une catégorie |
| DELETE | `/categories/{id}` | Admin | Supprimer une catégorie vide |

### Auteurs

| Méthode | Route | Accès | Description |
| --- | --- | --- | --- |
| GET | `/authors` | Authentifié | Liste des auteurs |
| GET | `/authors/{id}` | Authentifié | Détail d'un auteur |
| POST | `/authors` | Admin | Créer un auteur |
| PUT/PATCH | `/authors/{id}` | Admin | Modifier un auteur |
| DELETE | `/authors/{id}` | Admin | Supprimer un auteur sans livre |

### Livres

| Méthode | Route | Accès | Description |
| --- | --- | --- | --- |
| GET | `/books` | Authentifié | Liste paginée et filtrable |
| GET | `/books/{id}` | Authentifié | Détail d'un livre |
| POST | `/books` | Admin | Créer un livre |
| PUT/PATCH | `/books/{id}` | Admin | Modifier un livre |
| DELETE | `/books/{id}` | Admin | Supprimer un livre |

Paramètres de `GET /books` :

| Paramètre | Exemple | Description |
| --- | --- | --- |
| `search` | `?search=petit` | Recherche dans le titre |
| `category_id` | `?category_id=2` | Filtre par catégorie |
| `author_id` | `?author_id=3` | Filtre par auteur |
| `available` | `?available=1` | Filtre par disponibilité (`1` ou `0`) |
| `page` | `?page=2` | Numéro de page |
| `per_page` | `?per_page=20` | Taille de page (1 à 100, 10 par défaut) |

Exemple : `/api/books?category_id=1&available=1&search=misérables&page=1`

### Emprunts

| Méthode | Route | Accès | Description |
| --- | --- | --- | --- |
| GET | `/loans` | Authentifié | Historique des emprunts de l'utilisateur |
| POST | `/loans` | Authentifié | Emprunter un livre (`book_id`) |
| GET | `/loans/{id}` | Propriétaire | Détail d'un emprunt |
| POST | `/loans/{id}/return` | Propriétaire | Retourner un livre |

Règles métier :

- un livre indisponible ou déjà emprunté renvoie `409` ;
- la date de retour prévue est calculée à 14 jours ;
- l'emprunt est verrouillé en base (`lockForUpdate`) pour éviter les doubles emprunts concurrents ;
- un utilisateur ne peut consulter et retourner que ses propres emprunts (`403` sinon).

## Codes HTTP utilisés

| Code | Signification |
| --- | --- |
| 200 | Lecture ou mise à jour réussie |
| 201 | Ressource créée |
| 204 | Ressource supprimée |
| 401 | Token absent ou invalide |
| 403 | Action réservée à l'administrateur ou ressource d'un autre utilisateur |
| 404 | Ressource introuvable |
| 409 | Conflit métier (livre déjà emprunté, catégorie non vide) |
| 422 | Erreur de validation |

En cas d'erreur de validation, la réponse contient un objet `errors` :

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "isbn": ["The isbn has already been taken."]
  }
}
```

## Tests

La suite de tests utilise SQLite en mémoire et couvre l'authentification, les CRUD, les relations, les emprunts, les filtres, la pagination et les rôles.

```bash
php artisan test
```

## Collection Postman

Le dossier `postman/` contient une collection prête à importer dans Postman :

- `api-bibliotheque-livre.postman_collection.json`

Importez-la, vérifiez la variable `baseUrl` (`http://127.0.0.1:8000/api`), puis exécutez la requête **Connexion** : le token est enregistré automatiquement dans la variable `token` pour les requêtes suivantes.

## Structure du projet

```text
app/
├── Http/
│   ├── Controllers/      # Auth, Category, Author, Book, Loan
│   ├── Middleware/       # ForceJsonResponse, EnsureUserIsAdmin
│   ├── Requests/         # Validation des entrées
│   └── Resources/        # Formatage des réponses JSON
└── Models/               # User, Category, Author, Book, Loan

database/
├── factories/            # Données de test
├── migrations/           # Schéma de la base
└── seeders/              # Données de démonstration

routes/
└── api.php               # Routes de l'API

tests/Feature/            # Tests fonctionnels
postman/                  # Collection Postman
```

## Déroulé du projet

| Phase | Contenu |
| --- | --- |
| 1 | Installation de Laravel et configuration SQLite |
| 2 | Activation de l'API et de Sanctum |
| 3 | Inscription, connexion, déconnexion |
| 4 | CRUD des catégories |
| 5 | CRUD des auteurs |
| 6 | CRUD des livres avec relations |
| 7 | Emprunt, retour et historique |
| 8 | Recherche, filtres et pagination |
| 9 | API Resources |
| 10 | Rôles administrateur et utilisateur |
| 11 | Seeders, documentation et collection Postman |

Chaque phase correspond à un commit de ce dépôt.

## Auteur

Projet réalisé par **azizamaghraoui02-eng**.

Dépôt : [api-bibliotheque-livre](https://github.com/azizamaghraoui02-eng/api-bibliotheque-livre)
