# 🗄️ Schéma de la Base de Données

## Vue d'ensemble
```
comind_db/
└── utilisateurs (table principale)
    ├── id (clé primaire)
    ├── prenom
    ├── nom
    ├── email (unique)
    ├── password (hashé)
    ├── role (apprenant|formateur)
    ├── date_creation
    ├── date_modification
    └── actif
```

## Table `utilisateurs`

### Colonnes

| Colonne | Type | Contraintes | Description |
|---------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique |
| `prenom` | VARCHAR(100) | NOT NULL | Prénom de l'utilisateur |
| `nom` | VARCHAR(100) | NOT NULL | Nom de l'utilisateur |
| `email` | VARCHAR(255) | NOT NULL, UNIQUE | Email unique |
| `password` | VARCHAR(255) | NOT NULL | Mot de passe hashé (bcrypt) |
| `role` | ENUM | DEFAULT 'apprenant' | Rôle : 'apprenant' ou 'formateur' |
| `date_creation` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Date d'inscription |
| `date_modification` | TIMESTAMP | DEFAULT NOW(), UPDATE CURRENT_TIMESTAMP | Dernière modification |
| `actif` | BOOLEAN | DEFAULT TRUE | Compte actif ou désactivé |

## Exemples d'Insertion

### Apprenant
```sql
INSERT INTO utilisateurs (prenom, nom, email, password, role, date_creation)
VALUES ('Chaymae', 'Riad', 'chaymae@example.com', '$2y$10$...', 'apprenant', NOW());
```

### Formateur
```sql
INSERT INTO utilisateurs (prenom, nom, email, password, role, date_creation)
VALUES ('Sara', 'El Mansouri', 'sara@example.com', '$2y$10$...', 'formateur', NOW());
```

## Récupération de Données

### Obtenir un utilisateur par email
```sql
SELECT * FROM utilisateurs WHERE email = 'user@example.com';
```

### Obtenir tous les apprenants
```sql
SELECT * FROM utilisateurs WHERE role = 'apprenant' AND actif = TRUE;
```

### Obtenir tous les formateurs
```sql
SELECT * FROM utilisateurs WHERE role = 'formateur' AND actif = TRUE;
```

### Compter les utilisateurs par rôle
```sql
SELECT role, COUNT(*) as nombre
FROM utilisateurs
WHERE actif = TRUE
GROUP BY role;
```

## Évolutions Futures (TODO)

### Table `cours` (futur)
```sql
CREATE TABLE cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description LONGTEXT,
    formateur_id INT NOT NULL,
    categorie VARCHAR(100),
    niveau ENUM('débutant', 'intermédiaire', 'avancé'),
    duree_estimee INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (formateur_id) REFERENCES utilisateurs(id)
);
```

### Table `inscriptions` (futur)
```sql
CREATE TABLE inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    cours_id INT NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progression INT DEFAULT 0,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (cours_id) REFERENCES cours(id)
);
```

### Table `progres` (futur)
```sql
CREATE TABLE progres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    cours_id INT NOT NULL,
    progression INT,
    date_derniere_lecon TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (cours_id) REFERENCES cours(id)
);
```

## Script de Création Complet

```sql
-- Créer la base de données
CREATE DATABASE IF NOT EXISTS comind_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE comind_db;

-- Créer la table utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('apprenant', 'formateur') NOT NULL DEFAULT 'apprenant',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    actif BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Index (Performance)

| Nom | Colonne | Type | But |
|-----|---------|------|-----|
| PRIMARY | id | PRIMARY KEY | Accès rapide par ID |
| idx_email | email | INDEX | Recherche rapide par email (connexion) |
| idx_role | role | INDEX | Filtrage par rôle (rapports) |

## Sécurité des Données

### Mots de passe
- 🔐 Stockés en BCRYPT (non réversible)
- 🔒 Longueur : 255 caractères (suffisant pour hash bcrypt)
- ✅ Jamais stockés en clair

### Données Personnelles
- 📧 Email : UNIQUE (prévention des doublons)
- ✔️ Validation côté serveur
- 🛡️ Requêtes préparées

### Accès à la Base
- 🔐 Identifiants séparés (voir config.php)
- 🚫 Pas d'accès direct depuis le client
- 📝 Toutes les modifications sont loggées via timestamp
