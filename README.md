# Blog Symfony

![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?logo=php&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-8.2-000000?logo=symfony&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)

Application de blog réalisée pour l'évaluation back-end Symfony de la formation CDA (ADRAR).
Les visiteurs lisent les articles, les utilisateurs inscrits publient les leurs et un administrateur gère l'ensemble.

## Fonctionnalités

- **Consultation** : liste des articles du plus récent au plus ancien, détail, filtre par catégorie, erreurs 404
- **Comptes** : inscription, connexion, déconnexion
- **Articles** : création, modification, suppression, page « Mes articles »
- **Catégories** : liste et ajout, réservés à l'administrateur
- **Interface** : barre de navigation adaptée aux droits et messages de succès ou d'erreur (Twig Components)

## Prérequis

- PHP 8.4 ou plus
- Composer
- Symfony CLI
- MySQL 8

## Installation

**1. Récupérer le projet**

```bash
git clone https://github.com/underfr/evaluation_back-end_symfony_CDA26-01.git
cd evaluation_back-end_symfony_CDA26-01
composer install
```

**2. Configurer la base de données**

Créer un fichier `.env.local` à la racine, avec vos identifiants MySQL :

```dotenv
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/blog?serverVersion=8.0.32&charset=utf8mb4"
```

**3. Créer la base et charger les données de test**

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

> [!WARNING]
> `doctrine:fixtures:load` vide la base avant de la remplir.

**4. Démarrer l'application**

```bash
symfony serve
```

L'adresse du site s'affiche dans le terminal (par défaut `127.0.0.1:8000`).

> [!NOTE]
> Le fichier `compose.yaml` généré par Symfony configure PostgreSQL. Ce projet ne l'utilise pas.

## Comptes de test

Les fixtures créent deux comptes, dont le compte administrateur, ainsi que 3 catégories et 3 articles.

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@mail.com` | `Password123!` |
| Utilisateur | `user@mail.com` | `Password123!` |

L'inscription publique crée uniquement des comptes `ROLE_USER`.

## Droits d'accès

| Action | Visiteur | Utilisateur | Administrateur |
|---|:---:|:---:|:---:|
| Lire et filtrer les articles | Oui | Oui | Oui |
| Créer un article, « Mes articles » | Non | Oui | Oui |
| Modifier ou supprimer un article | Non | Les siens | Tous |
| Gérer les catégories | Non | Non | Oui |

Pour les tester :

1. **Sans être connecté**, ouvrir `/article/new` ou `/admin/categories` : redirection vers la connexion.
2. **Avec `user@mail.com`**, ouvrir « Article 2 » (écrit par l'administrateur) : aucun bouton « Modifier » ou « Supprimer ». Ajouter `/edit` à la fin de l'URL : erreur 403.
3. **Avec `user@mail.com`**, ouvrir `/admin/categories` : erreur 403.
4. **Avec `admin@mail.com`**, ouvrir « Article 1 » (écrit par l'utilisateur) : la modification et la suppression sont possibles.

## Organisation du code

| Dossier | Rôle |
|---|---|
| `src/Entity` | Modèle de données et validation |
| `src/Repository` | Requêtes personnalisées (articles par catégorie, articles d'un auteur) |
| `src/Service` | Logique métier et enregistrement en base |
| `src/Controller` | Requêtes HTTP, formulaires, réponses |
| `src/Security/Voter` | Règle de modification et de suppression des articles |
| `src/Twig/Components` | Composants Navbar et Toast |

## Limites

- Pas de pagination sur la liste des articles
- Pas de modification ni de suppression des catégories (non demandées)
- Pas de réinitialisation du mot de passe
- Pas de tests automatisés
