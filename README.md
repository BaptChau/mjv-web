# MJ Vaubécourt — Site Web

Site officiel du club de handball MJ Vaubécourt. Construit avec Symfony 7.4, Tailwind CSS, Stimulus et Turbo.

## Stack technique

- **Backend** : PHP 8.2 + Symfony 7.4
- **Frontend** : Webpack Encore, Tailwind CSS 4, DaisyUI, Twig Components, Hotwired Turbo et Stimulus
- **Base de données** : PostgreSQL 16
- **Conteneurisation** : Docker + Docker Compose

## Interface

Les composants Twig sont dans `templates/components/` et s'utilisent avec `<twig:Button>`, `<twig:MatchRow>`, etc.
Les couleurs du club et la typographie sont définies dans `assets/styles/app.css`.

## Prérequis

- [Docker](https://www.docker.com/) et Docker Compose
- [Make](https://www.gnu.org/software/make/)

## Installation avec Docker (recommandé)

```bash
# Cloner le dépôt
git clone <url-du-repo>
cd mjv-web

# Construire les images Docker
make install

# Démarrer les conteneurs
make up

# Lancer les migrations
make migrate
```

L'application est disponible sur [http://localhost](http://localhost) et l'administration sur
[http://admin.localhost](http://admin.localhost) (elle n'est pas servie sur le domaine principal).

## Compte administrateur

En local, un compte est créé avec les données de test (rechargées à chaque démarrage de Docker) :

| | |
|---|---|
| Adresse | [http://admin.localhost](http://admin.localhost) |
| Email | `admin@mjv.test` |
| Mot de passe | `admin-local` |

Ce compte n'existe pas en production : les données de test n'y sont pas installées. Pour créer un vrai
compte, lancer cette commande sur le serveur. Le mot de passe est demandé ensuite, sans s'afficher :

```bash
docker compose -f compose.prod.yaml exec app php bin/console app:create-admin prenom@exemple.fr
```

## Sous-domaines

| Adresse | Application | Configuration |
|---|---|---|
| `mj-vaubecourt.fr` | Site public | — |
| `admin.mj-vaubecourt.fr` | Administration (même application Symfony) | `app.admin_host` dans `config/services.yaml` |
| `coach.mj-vaubecourt.fr` | coach-km-app (dépôt séparé) | `compose.proxy.yaml` dans ce dépôt |

En production, le TLS et le routage sont gérés par le `Caddyfile` du dépôt `proxy`.

## Installation manuelle (sans Docker)

### Prérequis supplémentaires

- PHP 8.2 avec les extensions `pdo_pgsql`, `intl`, `zip`
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) 20+ et npm
- PostgreSQL 16

### Étapes

```bash
# 1. Installer les dépendances PHP
composer install

# 2. Installer les dépendances Node.js
npm install

# 3. Configurer l'environnement
cp .env .env.local
# Éditer .env.local et renseigner les variables ci-dessous

# 4. Créer la base de données et lancer les migrations
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# 5. Charger les données de test (optionnel)
php bin/console doctrine:fixtures:load

# 6. Compiler les assets frontend (en mode watch)
npm run watch

# 7. Démarrer le serveur de développement (dans un autre terminal)
php -S 127.0.0.1:8000 -t public
```

## Variables d'environnement

Copier `.env` en `.env.local` et adapter les valeurs :

| Variable | Description | Valeur par défaut |
|---|---|---|
| `APP_ENV` | Environnement (`dev` / `prod`) | `dev` |
| `APP_SECRET` | Clé secrète Symfony | — |
| `DATABASE_URL` | URL de connexion PostgreSQL | `postgresql://app:!ChangeMe!@localhost:5432/app?serverVersion=16&charset=utf8` |
| `POSTGRES_DB` | Nom de la base de données | `app` |
| `POSTGRES_USER` | Utilisateur PostgreSQL | `app` |
| `POSTGRES_PASSWORD` | Mot de passe PostgreSQL | `!ChangeMe!` |

## Commandes Make disponibles

| Commande | Description |
|---|---|
| `make install` | Construit les images Docker |
| `make build` | Reconstruit et démarre les conteneurs |
| `make up` | Démarre les conteneurs existants |
| `make stop` | Arrête les conteneurs |
| `make migrate` | Applique les migrations de base de données |
| `make shell` | Ouvre un shell dans le conteneur PHP |

## Scripts npm disponibles

| Commande | Description |
|---|---|
| `npm run dev` | Compile les assets une fois (développement) |
| `npm run watch` | Recompile automatiquement à chaque modification |
| `npm run dev-server` | Serveur de développement avec hot reload |
| `npm run build` | Compile les assets pour la production |

## Fonctionnalités

- **Équipes** — présentation des équipes par catégorie (jeunes, seniors, etc.)
- **Actualités** — articles de blog avec pagination et commentaires
- **Forum** — discussions hiérarchiques
- **Calendrier** — planning des matchs à venir
- **Contact** — formulaire de contact avec protection reCAPTCHA
- **Administration** — back-office pour la gestion du contenu
