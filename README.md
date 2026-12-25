# 📝 Blog IT & Veille Technologique

Plateforme de blog dédiée à l'informatique et à la veille technologique, construite avec **Laravel 13**, **Tailwind CSS** et **Alpine.js**.

## ✨ Fonctionnalités

- **Publication d'articles** : création et consultation d'articles avec URLs propres (`/@{username}/{slug}`).
- **Catégories** : organisation des articles par thématiques IT.
- **Profils publics** : page dédiée pour chaque auteur (`/@{username}`) et gestion de compte (`/profile`).
- **Suivi d'auteurs** : système d'abonnement / désabonnement entre membres (`Follower`).
- **Authentification complète** : inscription, connexion et vérification d'e-mail via **Laravel Breeze**.

## 🛠️ Stack technique

- **Backend** : PHP 8.3+, Laravel 13, Laravel Breeze
- **Frontend** : Blade, Tailwind CSS, Alpine.js, Vite 8
- **Base de données** : SQLite par défaut (compatible MySQL / PostgreSQL)
- **Qualité & Tests** : Pest 4, Laravel Pint

## 🚀 Installation en local

### Prérequis

- PHP 8.3+ et Composer
- Node.js et npm

### Démarrage rapide

```bash
git clone https://github.com/Calvin-Enos/blog.git
cd blog
composer run setup
```

La commande `composer run setup` installe les dépendances PHP et JS, copie `.env.example` vers `.env`, génère la clé d'application, exécute les migrations et compile les assets.

### Lancer le serveur de développement

```bash
composer run dev
```

Cette commande démarre en parallèle le serveur Laravel (`php artisan serve`) et Vite (`npm run dev`).

## 🧪 Tests et formatage

```bash
# Lancer la suite de tests Pest
composer test

# Formater le code PHP avec Laravel Pint
./vendor/bin/pint
```

## 📁 Structure principale

```text
app/
├── Http/Controllers/   # PostController, FollowerController, ProfileController, PublicProfileController
└── Models/             # User, Post, Category, Follower
database/
└── migrations/         # users, categories, posts, followers
routes/
└── web.php             # Routes publiques, articles, profils et abonnements
```

## 👤 Auteur

**Calvin Enos** — [@Calvin-Enos](https://github.com/Calvin-Enos)

## 📄 Licence

Ce projet est distribué sous licence [MIT](https://opensource.org/licenses/MIT).
