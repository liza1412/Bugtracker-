# Guide d'Installation - BugTracker

## Installation Locale

### 1. Prérequis
- PHP 8.0+
- MySQL 5.7+ ou MariaDB 10.3+
- Apache avec mod_rewrite
- Git

### 2. Installation

```bash
# Cloner le projet
git clone https://github.com/YOUR_USERNAME/bugtracker.git
cd bugtracker

# Créer la base de données
mysql -u root -p
CREATE DATABASE bugtracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# Importer le schéma
mysql -u root -p bugtracker < database/schema.sql

# Configurer la base de données
nano config/database.php
# Modifier DB_USER et DB_PASS

# Démarrer le serveur local (si pas d'Apache)
php -S localhost:8000
```

### 3. Accès
Ouvrir http://localhost:8000 dans votre navigateur

**Identifiants de test:**
- Email: admin@bugtracker.com
- Password: 123456

## Déploiement sur AlwaysData

### 1. Créer un compte AlwaysData
- Aller sur https://www.alwaysdata.com
- Créer un compte gratuit

### 2. Créer la base de données
- Aller dans "Bases de données" > "MySQL"
- Créer une nouvelle base "bugtracker"
- Noter les identifiants

### 3. Uploader les fichiers
Via SSH ou FTP:
```bash
scp -r * user@ssh-user.alwaysdata.net:~/www/
```

Ou via FTP avec FileZilla

### 4. Importer la base de données
- Aller dans phpMyAdmin
- Sélectionner la base "bugtracker"
- Importer database/schema.sql

### 5. Configurer
- Modifier config/database.php avec les identifiants AlwaysData

### 6. Tester
Visiter https://[votre-sous-domaine].alwaysdata.net

## Troubleshooting

**Erreur de connexion à la base:**
- Vérifier config/database.php
- Vérifier que MySQL est démarré

**Erreur 500:**
- Vérifier les logs Apache
- Vérifier les permissions des fichiers

**Session ne persiste pas:**
- Vérifier que session_start() est appelé
- Vérifier les permissions du dossier /tmp

**AJAX ne fonctionne pas:**
- Vérifier la console JavaScript
- Vérifier que les chemins sont corrects
