<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Mangabib

Application Laravel de formation pour la gestion d'une bibliothèque de mangas.

## Prérequis

Avant de commencer, assurez-vous d'avoir installé sur votre machine :

- **PHP** >= 8.4
- **Composer** (gestionnaire de dépendances PHP)
- **Node.js** & **NPM** (pour les assets frontend)
- **MySQL** ou **MariaDB**
- **Git**

## Installation en local

Suivez ces étapes dans l'ordre pour installer et lancer le projet :

### 1. Cloner le dépôt

```bash
git clone https://github.com/COCOUVI/mangabib.git
cd mangabib
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JavaScript

```bash
npm install
```

### 4. Configurer les variables d'environnement

Copiez le fichier `.env.example` en `.env` :

```bash
cp .env.example .env
```

### 5. Générer la clé d'application

```bash
php artisan key:generate
```

### 6. Créer la base de données

Créez une base de données MySQL nommée `mangabib` (ou un autre nom de votre choix), puis modifiez les lignes suivantes dans le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mangabib
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Exécuter les migrations

```bash
php artisan migrate
```

### 8. Lancer le serveur de développement

```bash
php artisan serve
```

Le projet est maintenant accessible à l'adresse : [http://localhost:8000](http://localhost:8000)

---

## Commandes utiles

| Action | Commande |
|---|---|
| Lancer le serveur | `php artisan serve` |
| Compiler les assets (dev) | `npm run dev` |
| Compiler les assets (prod) | `npm run build` |
| Exécuter les tests | `php artisan test` |
| Vider le cache | `php artisan cache:clear` |

## Licence

Ce projet est un support de formation. Il est open-sourced sous licence [MIT](https://opensource.org/licenses/MIT).
