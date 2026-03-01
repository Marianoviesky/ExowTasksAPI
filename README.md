# ExowTasks API - Test Technique Backend

API RESTful développée sous Laravel 10/11 pour la gestion des tâches en entreprise, respectant une architecture stricte orientée Services.

## Stack Technique & Choix d'Architecture
- **Framework :** Laravel (PHP 8.2+)
- **Base de données :** PostgreSQL (exigé pour sa rigueur transactionnelle).
- **Architecture :** Service Pattern (Séparation des Controller / Services / FormRequests / API Resources).
- **Sécurité :** Authentification par Token via Laravel Sanctum.
- **Bonus implémentés :** Clés primaires en UUIDs natifs, Filtrage dynamique avec QueryBuilder, Pagination.

## Prérequis
- PHP 8.2 ou supérieur
- Composer
- PostgreSQL
- Serveur local (`php artisan serve`)

## Installation pas-à-pas

1. **Cloner le dépôt :**
   ```bash
   git clone <le repository>
   cd exowtasks

2. **Installer les dépendances :**
   `composer install`

3. **Configurer l'environnement :**
   Dupliquez le fichier **.env.example** et renommez-le en **.env.**
   Configurez votre connexion PostgreSQL :

   # DB_CONNECTION=pgsql
   # DB_HOST=127.0.0.1
   # DB_PORT=5432
   # DB_DATABASE=nom_de_votre_base
   # DB_USERNAME=votre_utilisateur
   # DB_PASSWORD=votre_mot_de_passe

4. **Générer la clé d'application :**
   `php artisan key:generate`

5. **Lancer les Migrations et les Seeders (Génération de fausses données aléatoires) :**
   Les seeders génèrent 4 équipes, des membres (avec le mot de passe par défaut "password") et 20 tâches avec relations Many-to-Many .

  `php artisan migrate:fresh --seed`


6. **Lancer le serveur :**

   `php artisan serve`


## Documentation de l'API (Endpoints)

Toutes les requêtes (sauf le login) nécessitent le Header HTTP suivant :
`Authorization: Bearer <votre_token_sanctum>`
`Accept: application/json`

1. Authentification

    | Méthode  Endpoint | Description | Payload (Body) |
    |  :---      :---   |    :---     |     :---       |
    | `POST /api/v1/login` | Connexion et récupération du Token | `email`, `password` |
    | `GET  /api/v1/me` | Récupérer les infos du membre connecté | *Aucun* |
    | `POST /api/v1/logout` | Détruire le token actuel (Déconnexion) | *Aucun* |

2. Gestion des Tâches (Tasks)

    | Méthode  Endpoint | Description | Paramètres / Payload (Body) |
    |  :---      :---   |    :---     |         :---                |
    | `GET /api/v1/tasks` | Lister les tâches (Paginé par 10) | **Filtres (URL) :** `?status=todo` <br> `?due_date=YYYY-MM-DD` <br> `?member=uuid_du_membre` |

    | `POST  /api/v1/tasks` | Créer une nouvelle tâche | **[MANAGER SEULEMENT]** | **JSON :** `title`, `description`, `due_date`, `status`, `assigned_to` (Tableau d'UUIDs) |

    | `DELETE /api/v1/tasks/{id}`| **[MANAGER SEULEMENT]** Supprimer une tâche | *Aucun* |


3. Exemple de Payload pour la création de tâche (`POST /api/v1/tasks`) :
    ```json
    {
        "title": "Mise à jour du serveur",
        "description": "Installer la dernière version de PostgreSQL ",
        "due_date": "2026-03-10",
        "status": "todo",
        "assigned_to": [
            "uuid-membre-1",
            "uuid-membre-2"
        ]
    }


## Comment tester l'API ?
1. Un fichier Postman ExowTasks_API_postman.json est inclus à la racine du projet. Importez-le dans votre Postman.

2. Utilisez les Identifiants de test (générés par le seeder ) :
    -Pour le login, cherchez un email dans votre base de données PostgreSQL (table members).
    -Le mot de passe pour tous les utilisateurs seedés est : password

3. Utilisez la route /login pour récupérer un Bearer Token :
    -Utilisez ce token pour les tests : logout , active user, create task , filter task et deletetask
    -Testez la restriction Manager en essayant de supprimer une tâche avec un utilisateur ayant le rôle    developer (Erreur 403 attendue), puis avec un manager
    