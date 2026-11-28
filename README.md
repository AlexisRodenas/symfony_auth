# Symfony Auth

[![Tests](https://github.com/AlexisRodenas/symfony_auth/actions/workflows/tests.yml/badge.svg)](https://github.com/AlexisRodenas/symfony_auth/actions/workflows/tests.yml)

🇬🇧 [English](#english) · 🇫🇷 [Français](#français)

---

## English

User registration and login with **Symfony 5.4**: form-based authentication, hashed passwords, CSRF protection and Doctrine.

Built during my web developer training (2023).

### Features

- Registration form with validation (unique email, password of 6+ characters, terms checkbox).
- Passwords hashed with the Symfony password hasher (`auto` algorithm).
- Login form handled by a custom authenticator (`AbstractLoginFormAuthenticator`) with a CSRF token, redirect to the page the user was trying to reach.
- Logout, and a menu that changes when the user is logged in.
- Functional tests with PHPUnit and the Symfony test client, run by GitHub Actions on every push.

### Stack

PHP 8.1+ · Symfony 5.4 · Doctrine ORM · Twig · PHPUnit · SQLite by default (MySQL supported)

### Run it

```bash
composer install
php bin/console doctrine:schema:create
symfony serve          # or: php -S 127.0.0.1:8000 -t public
```

Then open <http://127.0.0.1:8000>. The default database is a SQLite file in `var/`. To use MySQL, set your own `DATABASE_URL` in a `.env.local` file and run `php bin/console doctrine:migrations:migrate` instead of `doctrine:schema:create`.

### Tests

```bash
php vendor/bin/phpunit
```

### Where to look

| Path | Content |
| --- | --- |
| `src/Entity/User.php` | User entity (email, roles, hashed password) |
| `src/Security/AppCustomAuthenticator.php` | Login form authenticator |
| `src/Controller/` | Home, registration and login controllers |
| `config/packages/security.yaml` | Firewall, password hasher, user provider |
| `tests/Controller/AuthenticationTest.php` | Register, login, wrong password, duplicate email |

---

## Français

Inscription et connexion d'utilisateurs avec **Symfony 5.4** : authentification par formulaire, mots de passe hachés, protection CSRF et Doctrine.

Réalisé pendant ma formation de développeur web (2023).

### Fonctionnalités

- Formulaire d'inscription avec validation (e-mail unique, mot de passe de 6 caractères minimum, case des conditions).
- Mots de passe hachés avec le password hasher de Symfony (algorithme `auto`).
- Connexion gérée par un authenticator sur mesure (`AbstractLoginFormAuthenticator`) avec jeton CSRF, et retour vers la page demandée.
- Déconnexion, et menu qui change selon que l'utilisateur est connecté ou non.
- Tests fonctionnels avec PHPUnit et le client de test Symfony, lancés par GitHub Actions à chaque push.

### Technologies

PHP 8.1+ · Symfony 5.4 · Doctrine ORM · Twig · PHPUnit · SQLite par défaut (MySQL possible)

### Lancer le projet

```bash
composer install
php bin/console doctrine:schema:create
symfony serve          # ou : php -S 127.0.0.1:8000 -t public
```

Ouvrez ensuite <http://127.0.0.1:8000>. La base par défaut est un fichier SQLite dans `var/`. Pour utiliser MySQL, mettez votre propre `DATABASE_URL` dans un fichier `.env.local` et lancez `php bin/console doctrine:migrations:migrate` à la place de `doctrine:schema:create`.

### Tests

```bash
php vendor/bin/phpunit
```

### Où regarder

| Chemin | Contenu |
| --- | --- |
| `src/Entity/User.php` | Entité utilisateur (e-mail, rôles, mot de passe haché) |
| `src/Security/AppCustomAuthenticator.php` | Authenticator du formulaire de connexion |
| `src/Controller/` | Contrôleurs accueil, inscription et connexion |
| `config/packages/security.yaml` | Pare-feu, hachage des mots de passe, fournisseur d'utilisateurs |
| `tests/Controller/AuthenticationTest.php` | Inscription, connexion, mauvais mot de passe, e-mail en double |
