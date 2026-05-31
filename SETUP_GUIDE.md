# 📚 Guide de Configuration - Système d'Authentification CoMind

## 🎯 Objectif
Implémenter un système d'authentification avec gestion des rôles (Apprenant/Formateur) permettant l'affichage conditionnel de la navigation.

## 📋 Fichiers Créés/Modifiés

### Fichiers PHP Backend
- **`config.php`** - Configuration de la base de données et fonctions utilitaires
- **`register.php`** - Gestion de l'inscription des utilisateurs
- **`login.php`** - Authentification et création de sessions
- **`logout.php`** - Déconnexion
- **`get-user-session.php`** - Récupération de la session utilisateur (JSON)
- **`setup-database.php`** - Script d'initialisation de la base de données

### Fichiers JavaScript
- **`auth.js`** - Gestion côté client de l'authentification et mise à jour du DOM

### Fichiers HTML Modifiés
Tous les fichiers HTML ont été mis à jour pour charger le script `auth.js` :
- `index.html`
- `auth.html`
- `cours.html`
- `profil.html`
- `contact.html`
- `aide.html`
- `diagnostic.html`
- `lecteur.html`
- `onboarding.html`
- `landing.html`
- `dashboard.html`

## 🚀 Étapes de Mise en Place

### 1. **Configuration MySQL/MariaDB**
Modifiez `config.php` avec vos paramètres :
```php
define('DB_HOST', 'localhost');     // Votre hôte
define('DB_USER', 'root');           // Votre utilisateur
define('DB_PASS', '');               // Votre mot de passe
define('DB_NAME', 'comind_db');      // Votre base de données
```

### 2. **Créer la Base de Données**
Ouvrez votre navigateur et accédez à :
```
http://localhost/comind_html/setup-database.php
```

Vous devriez voir :
```json
{
  "success": true,
  "message": "Base de données et tables créées avec succès!"
}
```

### 3. **Tester l'Inscription**
1. Allez à `http://localhost/comind_html/auth.html`
2. Cliquez sur l'onglet **"Inscription"**
3. Remplissez le formulaire :
   - Prénom et Nom
   - Email unique
   - Mot de passe (minimum 6 caractères)
   - Sélectionnez le rôle : **Apprenant** ou **Formateur**
4. Cliquez sur **"Créer un compte"**

### 4. **Tester la Connexion**
1. Restez sur `auth.html`
2. Cliquez sur l'onglet **"Connexion"**
3. Entrez vos identifiants
4. Cliquez sur **"Se connecter"**

## ⚙️ Fonctionnalités Implémentées

### Côté Frontend (JavaScript)
✅ Gestion des formulaires d'authentification
✅ Validation des données avant envoi
✅ Messages de notification (succès/erreur)
✅ Mise à jour dynamique de la barre de navigation
✅ Affichage du nom de l'utilisateur connecté
✅ Gestion du rôle utilisateur

### Côté Backend (PHP)
✅ Hashage sécurisé des mots de passe (bcrypt)
✅ Validation des données
✅ Gestion des sessions
✅ Vérification de l'existence des emails
✅ Requêtes préparées (protection contre les injections SQL)

### Logique Métier
✅ **Apprenant** : Navigation complète avec tous les liens
✅ **Formateur** : Navigation modifiée (Dashboard supprimé)
✅ Affichage du nom et rôle dans la nav
✅ Bouton de déconnexion

## 📊 Flux d'Authentification

```
1. INSCRIPTION
   ├─ Utilisateur remplit le formulaire
   ├─ Validation JavaScript
   ├─ POST vers register.php
   ├─ Validation PHP
   ├─ Hashage du mot de passe
   ├─ Insertion en base de données
   └─ Réponse JSON (succès/erreur)

2. CONNEXION
   ├─ Utilisateur remplit ses identifiants
   ├─ POST vers login.php
   ├─ Recherche en base de données
   ├─ Vérification du mot de passe
   ├─ Création de la session
   └─ Redirection selon le rôle

3. AFFICHAGE CONDITIONNEL
   ├─ Page HTML charge auth.js
   ├─ initializeAuth() récupère la session
   ├─ updateNavBar() adapte la navigation
   │  ├─ Si Apprenant : nav complète
   │  └─ Si Formateur : suppression du Dashboard
   └─ Affichage du nom et rôle
```

## 🔐 Sécurité

✅ **Mots de passe** : Hashés avec bcrypt (algoritme BCRYPT)
✅ **SQL Injection** : Requêtes préparées avec bind_param()
✅ **Sessions** : Gérées automatiquement par PHP
✅ **Validation** : Côté client ET serveur
✅ **Email** : Validation avec filter_var()

## 📝 Structure de la Base de Données

### Table `utilisateurs`
```sql
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('apprenant', 'formateur') NOT NULL DEFAULT 'apprenant',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    actif BOOLEAN DEFAULT TRUE
)
```

## 🔧 Extensibilité Future

Possibilités de développement :
- 📧 Confirmation par email
- 🔐 Réinitialisation de mot de passe
- 👤 Édition du profil utilisateur
- 🔔 Notifications en temps réel
- 📱 Authentification OAuth (Google, GitHub)
- 🎯 Gestion des permissions avancées
- 📊 Tableau de bord administrateur

## ⚠️ Points Importants

1. **XAMPP/WAMP en local** : Vérifiez que MySQL est démarré
2. **Permissions** : Le fichier PHP doit avoir accès à la base de données
3. **Charset UTF-8** : Assurez-vous que la table utilise utf8mb4
4. **Sessions PHP** : Le dossier tmp/ doit être accessible

## 🐛 Dépannage

**Erreur : "Erreur de connexion à la base de données"**
→ Vérifiez les paramètres dans config.php

**Erreur : "Tous les champs sont obligatoires"**
→ Assurez-vous que tous les champs du formulaire sont remplis

**L'utilisateur ne reste pas connecté**
→ Vérifiez que session_start() est appelé avant toute sortie

**La navigation ne change pas selon le rôle**
→ Vérifiez que auth.js est bien chargé dans les fichiers HTML

## 📞 Support
Pour toute question, consultez le code des fichiers PHP avec les commentaires détaillés.
