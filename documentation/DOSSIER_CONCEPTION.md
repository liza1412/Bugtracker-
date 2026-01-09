# DOSSIER DE CONCEPTION - BugTracker

**Projet #2 - CDA 2ème année**  
**L'École Multimédia - 2025**  
**Étudiant:** Liza Touak   
**Classe:** CDA2

---

## TABLE DES MATIÈRES

1. Reformulation de la demande client
2. Informations du projet
3. Documents de conception de l'interface
4. Schémas de la base de données
5. Liste fonctionnelle
6. Journal de développement
7. Captures d'écran

---

## 1. REFORMULATION DE LA DEMANDE CLIENT

### Contexte
GoodStufForDev (GSFD) est une startup fondée par Karim, ancien directeur technique Java. L'entreprise souhaite développer **BugTracker**, une application web de suivi de bugs simple et efficace, qui deviendra son produit principal.

### Objectif du projet
Créer une application web permettant à une équipe de développeurs de :
- Regrouper les bugs remontés par les utilisateurs ou le département qualité
- Suivre l'état d'avancement de chaque bug
- Partager l'information au sein de l'équipe

### Public cible
Équipes de développement logiciel de toutes tailles

### Valeur ajoutée
Contrairement aux solutions existantes souvent complexes ou intégrées dans des suites tout-en-un, BugTracker se concentre sur la simplicité et l'utilité pratique au quotidien.

---

## 2. INFORMATIONS DU PROJET

### Liens

**Repository GitHub:**  
https://github.com/[TON_USERNAME]/bugtracker

**Application en ligne:**  
https://liza.alwaysdata.net

### Contraintes techniques respectées

✅ Langage PHP côté back-end  
✅ Base de données MySQL  
✅ Application en anglais  
✅ Code versionné avec Git/GitHub  
✅ Responsive design (mobile, tablette, desktop)  
✅ Programmation orientée objet  

### Technologies utilisées

**Backend:**
- PHP 8.x
- MySQL/MariaDB
- PDO pour l'accès aux données
- Architecture MVC

**Frontend:**
- HTML5 sémantique
- CSS3 (Grid, Flexbox)
- JavaScript Vanilla
- AJAX pour les interactions

**Outils:**
- Git pour le versioning
- AlwaysData pour l'hébergement
- VS Code comme éditeur

---

## 3. DOCUMENTS DE CONCEPTION DE L'INTERFACE

### 3.1 Zoning

#### Page Login
```
┌─────────────────────────────────────┐
│           HEADER (Logo)             │
├─────────────────────────────────────┤
│                                     │
│         ┌─────────────────┐        │
│         │   Login Form    │        │
│         │                 │        │
│         │  [Email input]  │        │
│         │  [Pass input]   │        │
│         │                 │        │
│         │  [Login Button] │        │
│         │                 │        │
│         │  Link to signup │        │
│         └─────────────────┘        │
│                                     │
└─────────────────────────────────────┘
```

#### Dashboard
```
┌────────────────────────────────────────────────┐
│  Navigation Bar (Logo | User | Logout)        │
├────────────────────────────────────────────────┤
│  Title        [Filter ▼] [+ New Ticket]      │
├────────────────────────────────────────────────┤
│  ┌──────┐  ┌──────┐  ┌──────┐  ┌──────┐      │
│  │Total │  │ Open │  │ In P │  │Closed│      │
│  │  42  │  │  12  │  │  18  │  │  12  │      │
│  └──────┘  └──────┘  └──────┘  └──────┘      │
├────────────────────────────────────────────────┤
│                                                │
│  ┌──────────────────────────────────────────┐ │
│  │  Tickets Table                           │ │
│  │  # | Title | Category | Status | Actions│ │
│  │  ────────────────────────────────────────│ │
│  │  1 | Bug X | Frontend | Open   | [Edit] │ │
│  │  2 | Bug Y | Backend  | Closed | [Edit] │ │
│  └──────────────────────────────────────────┘ │
│                                                │
└────────────────────────────────────────────────┘
```

### 3.2 Wireframes

Les wireframes détaillés ont été créés pour les 4 écrans principaux :
1. Subscribe (Inscription)
2. Login (Connexion)
3. Dashboard (Tableau de bord)
4. Ticket Form (Formulaire)

*Note: Les wireframes haute-fidélité sont disponibles dans le dossier assets/*

### 3.3 Charte graphique appliquée

**Typographie:**
- Police principale : Space Grotesk
- Poids utilisés : 400 (Regular), 500 (Medium), 600 (SemiBold), 700 (Bold)

**Palette de couleurs:**
- Couleur principale (Dark) : `#333333`
- Couleur accent (Turquoise) : `#48e5c2`
- Couleur de fond (Light) : `#fcfaf9`

**Éléments visuels:**
- Border-radius : 8px
- Transitions : 0.3s ease
- Ombres portées pour la profondeur
- Design minimaliste et épuré

---

## 4. SCHÉMAS DE LA BASE DE DONNÉES

### 4.1 Schéma Conceptuel de Données (MCD)

#### Entités

**USER**
- id_user (Clé primaire)
- email (UNIQUE)
- password
- name
- created_at

**TICKET**
- id_ticket (Clé primaire)
- title
- description
- priority (0=low, 1=standard, 2=high)
- status (0=open, 1=in progress, 2=closed)
- created_at
- resolved_at
- id_category (Clé étrangère → CATEGORY)
- id_creator (Clé étrangère → USER)
- id_assignee (Clé étrangère → USER, nullable)

**CATEGORY**
- id_category (Clé primaire)
- title (UNIQUE)

#### Relations

1. **USER créer TICKET** (1,n)
   - Un utilisateur peut créer plusieurs tickets
   - Un ticket est créé par un seul utilisateur

2. **USER assigné_à TICKET** (0,n)
   - Un utilisateur peut être assigné à plusieurs tickets
   - Un ticket peut être assigné à un utilisateur ou aucun

3. **CATEGORY contenir TICKET** (1,n)
   - Une catégorie peut contenir plusieurs tickets
   - Un ticket appartient à une seule catégorie

#### Règles de gestion

1. Un email doit être unique dans la table user
2. Un ticket doit obligatoirement avoir un titre et une catégorie
3. Un ticket peut être assigné ou non (assignee NULL)
4. La date de résolution est NULL tant que le ticket n'est pas fermé
5. Le statut par défaut d'un ticket est "Open" (0)
6. La priorité par défaut est "Standard" (1)

### 4.2 Schéma Physique de Données (MLD)

```sql
-- Table: user
user(
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

-- Table: category
category(
    id_category INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) UNIQUE NOT NULL
)

-- Table: ticket
ticket(
    id_ticket INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    priority TINYINT NOT NULL DEFAULT 1,
    status TINYINT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    #id_category INT NOT NULL,
    #id_creator INT NOT NULL,
    #id_assignee INT NULL,
    
    FOREIGN KEY (id_category) REFERENCES category(id_category),
    FOREIGN KEY (id_creator) REFERENCES user(id_user),
    FOREIGN KEY (id_assignee) REFERENCES user(id_user)
)
```

### 4.3 Choix techniques de la base de données

**Moteur de stockage:** InnoDB
- Support des clés étrangères
- Transactions ACID
- Meilleure intégrité référentielle

**Charset:** utf8mb4
- Support complet Unicode
- Emojis et caractères spéciaux

**Index créés:**
- idx_email sur user(email) : recherche rapide par email
- idx_status sur ticket(status) : filtrage par statut
- idx_priority sur ticket(priority) : tri par priorité
- idx_category sur ticket(id_category) : filtrage par catégorie
- idx_creator sur ticket(id_creator) : recherche par créateur
- idx_assignee sur ticket(id_assignee) : filtrage par assigné

**Contraintes d'intégrité:**
- ON DELETE RESTRICT pour les catégories et créateurs (préserve l'historique)
- ON DELETE SET NULL pour les assignés (permet la suppression d'utilisateurs)
- ON UPDATE CASCADE pour propager les changements d'ID

---

## 5. LISTE FONCTIONNELLE

### 5.1 Gestion des utilisateurs

**Inscription (Subscribe)**
- ✅ Un utilisateur peut s'inscrire avec : nom, email, mot de passe
- ✅ Validation des champs obligatoires
- ✅ Vérification de l'unicité de l'email
- ✅ Vérification de la correspondance des mots de passe
- ✅ Hashage sécurisé du mot de passe (bcrypt)
- ✅ Message de confirmation après inscription

**Connexion (Login)**
- ✅ Un utilisateur peut se connecter avec email et mot de passe
- ✅ Vérification des credentials
- ✅ Création de session sécurisée
- ✅ Redirection vers le dashboard
- ✅ Message d'erreur en cas d'échec
- ✅ Compte de test fourni (admin@bugtracker.com / 123456)

**Déconnexion (Logout)**
- ✅ Un utilisateur peut se déconnecter
- ✅ Destruction de la session
- ✅ Suppression du cookie de session
- ✅ Redirection vers la page de login

### 5.2 Gestion des tickets

**Consultation**
- ✅ Voir la liste complète de tous les tickets
- ✅ Voir uniquement les tickets assignés à l'utilisateur
- ✅ Filtrer par catégorie (Front-end, Back-end, Infrastructure)
- ✅ Affichage des statistiques (total, open, in progress, closed)

**Création**
- ✅ Créer un nouveau ticket avec :
  - Titre (obligatoire)
  - Description
  - Catégorie (obligatoire)
  - Priorité (Low, Standard, High)
  - Assignation à un utilisateur (optionnel)
- ✅ Date de création automatique
- ✅ Statut "Open" par défaut
- ✅ Créateur enregistré automatiquement

**Modification**
- ✅ Éditer un ticket existant
- ✅ Modifier tous les champs
- ✅ Changer le statut
- ✅ Réassigner à un autre utilisateur
- ✅ Sauvegarde et retour au dashboard

**Changement de statut**
- ✅ Changer le statut directement depuis le dashboard
- ✅ Menu déroulant pour chaque ticket
- ✅ Mise à jour via AJAX (sans rechargement)
- ✅ Date de résolution automatique si statut = Closed
- ✅ Notification de succès/erreur

**Suppression**
- ✅ Supprimer un ticket
- ✅ Confirmation avant suppression
- ✅ Suppression via AJAX
- ✅ Actualisation de la liste

### 5.3 Catégories

- ✅ 3 catégories pré-définies : Front-end, Back-end, Infrastructure
- ✅ Association obligatoire d'un ticket à une catégorie
- ✅ Filtrage des tickets par catégorie

### 5.4 Niveaux de priorité

- ✅ Priorité 0 : Low (Basse)
- ✅ Priorité 1 : Standard (par défaut)
- ✅ Priorité 2 : High (Élevée)
- ✅ Badge visuel de couleur selon la priorité

### 5.5 Statuts

- ✅ Statut 0 : Open (Ouvert)
- ✅ Statut 1 : In Progress (En cours)
- ✅ Statut 2 : Closed (Fermé)
- ✅ Badge visuel de couleur selon le statut
- ✅ Enregistrement de la date de résolution

---

## 6. JOURNAL DE DÉVELOPPEMENT

### 6.1 Planning de réalisation

**Semaine 1 : Analyse et conception**
- Analyse du cahier des charges
- Création des schémas de base de données (MCD/MLD)
- Zoning et wireframes
- Setup Git/GitHub

**Semaine 2 : Développement backend**
- Configuration de l'environnement (PHP/MySQL)
- Création de la base de données
- Développement des modèles (User, Ticket, Category)
- Système d'authentification

**Semaine 3 : Développement frontend**
- Intégration HTML/CSS
- Pages publiques (login, register)
- Dashboard et tableau des tickets
- Formulaire de création/édition

**Semaine 4 : Fonctionnalités avancées**
- Implémentation AJAX pour status update
- Implémentation AJAX pour delete
- Filtres et statistiques
- Tests et corrections

**Semaine 5 : Finalisation**
- Mise en ligne sur AlwaysData
- Tests en production
- Responsive design
- Documentation finale

### 6.2 Difficultés rencontrées et solutions

**Problème 1 : Gestion des sessions**
*Difficulté :* Les sessions ne persistaient pas après redirection.  
*Solution :* Ajout de `session_start()` dans le fichier auth.php et inclusion systématique en début de fichier.

**Problème 2 : Mise à jour AJAX du statut**
*Difficulté :* Le changement de statut ne mettait pas à jour la date de résolution.  
*Solution :* Ajout d'une logique dans le modèle Ticket pour définir automatiquement `resolved_at` quand status = 2.

**Problème 3 : Architecture des chemins**
*Difficulté :* Chemins relatifs cassés selon le répertoire.  
*Solution :* Utilisation de chemins absolus avec `/` depuis la racine web.

**Problème 4 : Responsive design du tableau**
*Difficulté :* Le tableau débordait sur mobile.  
*Solution :* Ajout d'un conteneur avec `overflow-x: auto` et réduction de la taille des polices sur mobile.

### 6.3 Recherches effectuées

**Sécurité PHP**
- Documentation PHP : password_hash() et password_verify()
- OWASP : Prévention des injections SQL
- MDN : Protection XSS avec htmlspecialchars()

**AJAX et JavaScript**
- MDN Web Docs : Fetch API
- Articles sur la gestion des promesses
- Gestion des erreurs réseau

**CSS Moderne**
- CSS Tricks : Guide complet Grid Layout
- MDN : Media Queries pour responsive
- Articles sur le BEM naming

**Base de données**
- Documentation MySQL : Foreign Keys
- Optimisation avec les index
- Transactions et intégrité référentielle

### 6.4 Commits Git significatifs

```
commit 1: Initial commit - Project structure
commit 2: Database schema and models
commit 3: Authentication system
commit 4: Login and register pages
commit 5: Dashboard with ticket list
commit 6: Ticket CRUD operations
commit 7: AJAX status update
commit 8: Filters and statistics
commit 9: Responsive design
commit 10: Final fixes and documentation
```

### 6.5 Veille technique

**Articles consultés :**
- "PHP Security Best Practices 2025" - PHP.net
- "Modern CSS Layout Techniques" - CSS-Tricks
- "RESTful API Design Best Practices" - Medium
- "MySQL Performance Tuning" - DigitalOcean

**Outils découverts :**
- PDO pour les requêtes préparées
- Fetch API pour les requêtes AJAX modernes
- CSS Grid pour les layouts responsives
- Git workflow avec branches

---

## 7. CAPTURES D'ÉCRAN

### 7.1 Page de connexion (Login)
*[Screenshot à insérer]*
- Formulaire centré et épuré
- Indication des identifiants de test
- Lien vers l'inscription

### 7.2 Page d'inscription (Register)
*[Screenshot à insérer]*
- 4 champs : nom, email, mot de passe, confirmation
- Validation côté client et serveur
- Message de succès après création

### 7.3 Dashboard - Vue complète
*[Screenshot à insérer]*
- Navigation en haut
- Statistiques en cartes
- Tableau complet des tickets
- Filtres et bouton "New Ticket"

### 7.4 Dashboard - Tickets filtrés
*[Screenshot à insérer]*
- Exemple de filtre "My Tickets"
- Affichage des tickets assignés uniquement

### 7.5 Formulaire de création de ticket
*[Screenshot à insérer]*
- Tous les champs du formulaire
- Sélection de catégorie, priorité, assigné
- Boutons "Save" et "Cancel"

### 7.6 Formulaire d'édition de ticket
*[Screenshot à insérer]*
- Champs pré-remplis
- Possibilité de modifier le statut
- Navigation "Back to Dashboard"

### 7.7 Vue mobile - Dashboard
*[Screenshot à insérer]*
- Navigation responsive
- Cartes de statistiques empilées
- Tableau scrollable horizontalement

### 7.8 Vue mobile - Formulaire
*[Screenshot à insérer]*
- Champs sur toute la largeur
- Boutons pleine largeur
- Interface tactile optimisée

---

## CONCLUSION

Le projet BugTracker répond à l'ensemble des exigences du cahier des charges. L'application offre une solution simple et efficace pour la gestion des bugs au sein d'une équipe de développement.

### Compétences validées

**Compétence 7 : Concevoir et mettre en place une base de données relationnelle**
- ✅ Schéma conceptuel conforme aux règles du relationnel
- ✅ Schéma physique répondant au cahier des charges
- ✅ Règles de nommage respectées
- ✅ Intégrité et sécurité des données assurées
- ✅ Jeu de test complet fourni

**Compétence 8 : Développer des composants d'accès aux données**
- ✅ Traitements conformes aux fonctionnalités
- ✅ Gestion des exceptions
- ✅ Intégrité et confidentialité maintenues
- ✅ Gestion des conflits d'accès
- ✅ Validation de toutes les entrées
- ✅ Code documenté en anglais

### Points forts du projet

1. **Architecture propre** : Séparation claire MVC
2. **Sécurité** : Utilisation de requêtes préparées et hashage des mots de passe
3. **UX moderne** : Interface intuitive et responsive
4. **Performance** : Utilisation d'AJAX pour les interactions
5. **Maintenabilité** : Code commenté et structuré en POO

### Améliorations futures possibles

- Système de notifications par email
- Gestion des pièces jointes
- Système de commentaires sur les tickets
- Historique des modifications
- Export en CSV/PDF
- API REST pour intégrations tierces

---

**Fin du dossier de conception**

**Date de livraison :** [DATE]  
**Signature :** [TON NOM]
