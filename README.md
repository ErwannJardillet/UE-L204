# Agence immobilière

Mini-projet PHP / MySQL (UEL204) : site d'une agence immobilière à Limoges.

## Structure du projet

```
public/    pages du site (biens.php, css/…) : c'est le dossier servi par PHP
config/    connexion_bdd.php : connexion PDO, lit les identifiants dans .env
bdd/       BDD_agence_immobiliere.sql : tables clients et logements + données
docs/      maquettes et comptes de test
```

## Installation sur ta machine

### 1. Prérequis

- PHP 8 avec l'extension `pdo_mysql` (vérifier : `php -m | grep pdo_mysql`)
- MySQL ou MariaDB installé et démarré

### 2. Créer la base de données et un utilisateur

Ouvre MySQL en administrateur :

```bash
sudo mysql
```

(Sous Windows/macOS avec XAMPP, MAMP, etc. : utilise le terminal MySQL ou phpMyAdmin.)

Puis exécute, en remplaçant `TON_MOT_DE_PASSE` :

```sql
CREATE DATABASE agence_immobiliere CHARACTER SET utf8mb4;
CREATE USER 'agence'@'localhost' IDENTIFIED BY 'TON_MOT_DE_PASSE';
GRANT ALL PRIVILEGES ON agence_immobiliere.* TO 'agence'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Importer les tables et les données

Depuis la racine du projet :

```bash
mysql -u agence -p agence_immobiliere < bdd/BDD_agence_immobiliere.sql
```

(Avec phpMyAdmin : sélectionne la base `agence_immobiliere`, onglet « Importer », choisis `bdd/BDD_agence_immobiliere.sql`.)

### 4. Configurer la connexion

Copie le fichier modèle `.env.exemple` en `.env`, puis renseigne tes identifiants MySQL :

```bash
cp .env.exemple .env
```

```
DB_HOST=localhost
DB_NAME=agence_immobiliere
DB_USER=agence
DB_PASS=TON_MOT_DE_PASSE
```

`.env` est dans le `.gitignore` : il reste sur ta machine et n'est jamais poussé sur le dépôt.

### 5. Lancer le site

```bash
cd public
php -S localhost:8000
```

Puis ouvre http://localhost:8000/biens.php : la liste des 25 biens doit s'afficher.

## Dépannage

| Message | Cause |
|---|---|
| `Access denied for user …` | identifiant ou mot de passe faux dans `.env`, ou utilisateur non créé (étape 2) |
| `Unknown database 'agence_immobiliere'` | la base n'a pas été créée (étape 2) |
| `could not find driver` | l'extension PHP `pdo_mysql` n'est pas installée |
| La page affiche « 0 bien disponible » | les données n'ont pas été importées (étape 3) |

## Comptes de test

Les identifiants et mots de passe de la table `clients` sont listés dans `docs/comptes_test.md`.
