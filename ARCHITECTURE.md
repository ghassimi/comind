# 🏗️ Architecture du Système d'Authentification

## 📐 Vue d'Ensemble de l'Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        CLIENT (Navigateur)                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌──────────────┐    ┌──────────────┐    ┌──────────────┐       │
│  │   auth.html  │    │  cours.html  │    │  profil.html │  ...  │
│  └──────┬───────┘    └──────┬───────┘    └──────┬───────┘       │
│         │                    │                   │                │
│         └────────────────────┴───────────────────┘                │
│                         ↓                                          │
│                  ┌─────────────────┐                              │
│                  │   auth.js       │ (Gestion client)            │
│                  │ • Formulaires   │                              │
│                  │ • Validation    │                              │
│                  │ • Navigation    │                              │
│                  │ • Sessions      │                              │
│                  └────────┬────────┘                              │
│                           ↓                                        │
│              (fetch avec POST/GET)                                │
│                                                                   │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         │ HTTP Requests
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│                      SERVEUR (PHP)                               │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │              config.php (Configuration)                  │   │
│  │ • Paramètres base de données                             │   │
│  │ • Fonctions de sécurité                                  │   │
│  │ • Gestion de session                                     │   │
│  └──────────────────────────────────────────────────────────┘   │
│                           ↓                                       │
│  ┌──────────────┬────────────────┬──────────────┬────────────┐  │
│  │              │                │              │            │  │
│  ↓              ↓                ↓              ↓            ↓  │
│ ┌──────────┐ ┌──────────┐ ┌────────────┐ ┌──────────┐ ┌─────┐ │
│ │register. │ │ login.php│ │  logout.   │ │get-user- │ │setup│ │
│ │   php    │ │          │ │  php       │ │session.  │ │-db. │ │
│ │          │ │          │ │            │ │  php     │ │php  │ │
│ └────┬─────┘ └────┬─────┘ └────────────┘ └────┬─────┘ └─────┘ │
│      │            │                           │               │
│      └────────────┼───────────────────────────┴──────────┐    │
│                   │                                       │    │
│                   ↓                                       ↓    │
│      ┌──────────────────────────┐    ┌─────────────────┐    │
│      │  Base de Données MySQL   │    │  $_SESSION      │    │
│      │  ┌──────────────────┐    │    │  (côté serveur) │    │
│      │  │  utilisateurs    │    │    │                 │    │
│      │  │  ├─ id           │    │    │  • user_id      │    │
│      │  │  ├─ prenom       │    │    │  • user_email   │    │
│      │  │  ├─ nom          │    │    │  • user_role    │    │
│      │  │  ├─ email        │    │    │  • user_prenom  │    │
│      │  │  ├─ password     │    │    │  • user_nom     │    │
│      │  │  ├─ role         │    │    └─────────────────┘    │
│      │  │  ├─ date_creation│    │                            │
│      │  │  └─ actif        │    │                            │
│      │  └──────────────────┘    │                            │
│      └──────────────────────────┘                            │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

---

## 🔄 Flux d'Inscription

```
┌─────────────────────────────────────┐
│   Utilisateur accède à auth.html    │
└────────────┬────────────────────────┘
             │
             ↓
      ┌──────────────┐
      │ Remplit le   │
      │ formulaire   │
      │ d'inscription│
      └────────┬─────┘
               │
               ↓
      ┌──────────────────────────┐
      │ auth.js valide les       │
      │ données (client-side)    │
      │ • Prenom + Nom requis    │
      │ • Email valide (regexp)  │
      │ • Mot de passe >= 6 car  │
      │ • Mots de passe identiq. │
      └────────┬─────────────────┘
               │
        Non valide? ↓  Valide
              │       │
              │       ↓
              │  POST /register.php
              │       │
              │       ↓
              │  register.php
              │  valide à nouveau
              │  les données
              │       │
              │       ├─ Champ vide?
              │       │   └─ Erreur
              │       │
              │       ├─ Email format
              │       │   invalide?
              │       │   └─ Erreur
              │       │
              │       ├─ Mdp < 6 car?
              │       │   └─ Erreur
              │       │
              │       ├─ Email existe?
              │       │   └─ Erreur
              │       │
              │       ├─ Rôle invalide?
              │       │   └─ Erreur
              │       │
              │       ↓ Tout OK
              │       │
              │       ├─ Hacher le MDP
              │       │   (bcrypt)
              │       │
              │       ├─ Insérer en BD
              │       │
              │       ↓
              │  Réponse JSON
              │  {"success": true}
              │
              ↓
      ┌──────────────────────┐
      │ Affiche notification │
      │ de succès ou erreur  │
      └──────────┬───────────┘
               │
               ↓
      Si succès: redirection
      vers connexion après 2s
      
      Si erreur: message reste
      visible, formulaire actif
```

---

## 🔑 Flux de Connexion

```
┌─────────────────────────────────────┐
│  Utilisateur accède à auth.html     │
│  et clique sur "Connexion"          │
└────────────┬────────────────────────┘
             │
             ↓
      ┌──────────────┐
      │ Remplit      │
      │ email + mdp  │
      └────────┬─────┘
               │
               ↓
      Validation (client)
      ├─ Email vide?
      ├─ Mot de passe vide?
      ├─ Email valide?
               │
               ↓
      POST /login.php
      {email, password}
               │
               ↓
      ┌────────────────────────┐
      │   login.php            │
      │ 1. Valider les données │
      │ 2. Chercher l'utilisat.│
      │    dans la BD          │
      │ 3. Vérifier le MDP     │
      │ 4. Créer la session    │
      │ 5. Retourner le rôle   │
      └────────────┬───────────┘
                   │
        Trouvé? Oui│ Non
         ├─ Erreur ├─ Erreur
         │         │ "Email ou MDP"
         │         │ "incorrect"
         │         │
         ↓         ↓
      ┌─────────────────────────┐
      │ Vérifier bcrypt(mdp)    │
      │ avec hash en BD         │
      └────────┬────────────────┘
               │
        Valide?│
        ├─ Oui │ Non
        │      └─ Erreur
        │
        ↓
      Créer session:
      $_SESSION['user_id']
      $_SESSION['user_email']
      $_SESSION['user_nom']
      $_SESSION['user_prenom']
      $_SESSION['user_role']
        │
        ↓
      Déterminer redirection:
      Si role = "formateur"
        → redirect: dashboard.html
      Sinon
        → redirect: index.html
        │
        ↓
      Réponse JSON:
      {
        success: true,
        user: {...},
        redirect: ...
      }
        │
        ↓
      ┌─────────────────────────┐
      │ auth.js                 │
      │ • Sauvegarde user       │
      │   dans localStorage     │
      │ • Affiche succès        │
      │ • Redirige après 1.5s   │
      └─────────────────────────┘
```

---

## 🎨 Flux de Mise à Jour de Navigation

```
Chaque page HTML charge:
└─ auth.js
   
   ↓
   
initializeAuth()
│
└─ getSessionUser()
   │
   └─ fetch('get-user-session.php')
      │
      ├─ Si connecté
      │  └─ window.currentUser = {...}
      │
      └─ Si non connecté
         └─ window.currentUser = null
   
   ↓
   
updateNavBar()
│
├─ Récupère .actions div
│
├─ Si user connecté:
│  │
│  ├─ Affiche le nom + rôle
│  │
│  ├─ Si rôle = "formateur"
│  │  └─ Supprime le lien Dashboard
│  │     (nav.querySelector('a[href="dashboard.html"]').remove())
│  │
│  └─ Ajoute bouton Déconnexion
│
└─ Si user non connecté:
   │
   └─ Affiche boutons
      "Se connecter" et "S'inscrire"
```

---

## 📊 Diagramme de la Base de Données

```
┌─────────────────────────────────────────┐
│        TABLE utilisateurs               │
├─────────────────────────────────────────┤
│ id (INT, PK, AUTO_INCREMENT)            │
│ prenom (VARCHAR 100)                    │
│ nom (VARCHAR 100)                       │
│ email (VARCHAR 255, UNIQUE)  ◄─ INDEX   │
│ password (VARCHAR 255, BCRYPT)          │
│ role (ENUM: 'apprenant' | 'formateur')  │
│ date_creation (TIMESTAMP)               │
│ date_modification (TIMESTAMP)           │
│ actif (BOOLEAN)                         │
└─────────────────────────────────────────┘
```

---

## 🔐 Chaîne de Sécurité

```
1. CLIENT (Navigateur)
   ├─ Validation des données
   ├─ Vérification du format email
   └─ Vérification des mots de passe

2. TRANSMISSION (HTTP/HTTPS)
   ├─ POST (jamais GET pour les mots de passe)
   └─ HTTPS recommandé (non configuré en local)

3. SERVEUR (Réception)
   ├─ Valider à nouveau tous les paramètres
   ├─ Vérifier que la méthode est POST
   └─ Nettoyer les données (trim, escape)

4. BASE DE DONNÉES
   ├─ Requêtes préparées (bind_param)
   ├─ Pas de concaténation de chaînes
   ├─ Email UNIQUE (pas de doublons)
   └─ Indices pour performances

5. MOTS DE PASSE
   ├─ Hashés avec BCRYPT
   ├─ Jamais stockés en clair
   ├─ Jamais affichés dans logs
   └─ Vérifiés avec password_verify()

6. SESSIONS
   ├─ Stockées côté serveur
   ├─ ID de session unique
   ├─ Timeouts configurables
   └─ Détruites à la déconnexion
```

---

## 🗂️ Arborescence des Fichiers

```
comind_html/
├── Fichiers PHP
│   ├── config.php                (Configuration + fonctions)
│   ├── register.php              (Inscription)
│   ├── login.php                 (Connexion)
│   ├── logout.php                (Déconnexion)
│   ├── get-user-session.php      (Session JSON)
│   └── setup-database.php        (Initialisation BD)
│
├── Fichiers JavaScript
│   └── auth.js                   (Gestion authentification)
│
├── Fichiers HTML
│   ├── index.html                (+ script auth.js)
│   ├── auth.html                 (+ script auth.js)
│   ├── cours.html                (+ script auth.js)
│   ├── profil.html               (+ script auth.js)
│   ├── dashboard.html            (+ script auth.js)
│   ├── diagnostic.html           (+ script auth.js)
│   ├── lecteur.html              (+ script auth.js)
│   ├── contact.html              (+ script auth.js)
│   ├── aide.html                 (+ script auth.js)
│   ├── onboarding.html           (+ script auth.js)
│   └── landing.html              (+ script auth.js)
│
├── Styles
│   └── styles.css                (Non modifié)
│
├── Assets
│   └── ...                       (Logos, images, etc.)
│
├── Documentation
│   ├── SETUP_GUIDE.md            (Guide de configuration)
│   ├── DATABASE_SCHEMA.md        (Schéma BD)
│   ├── TEST_GUIDE.md             (Cas de test)
│   ├── CURL_TESTS.md             (Tests cURL)
│   └── ARCHITECTURE.md           (Ce fichier)
```

---

## 🚀 Cycle de Vie d'une Session

```
1. CRÉATION
   ├─ Utilisateur clique "Se connecter"
   ├─ register.php ou login.php validé
   ├─ $_SESSION['user_id'] = ...
   ├─ $_SESSION['user_role'] = ...
   └─ Cookie PHPSESSID envoyé au client

2. MAINTIEN
   ├─ Client envoie PHPSESSID dans chaque requête
   ├─ Serveur retrouve la session
   ├─ Utilisateur reste "connecté"
   └─ Variables $_SESSION accessibles

3. PERSISTANCE
   ├─ Rechargement de page
   ├─ Navigation entre pages
   ├─ Fermeture/réouverture du navigateur
   │  (dépend de la configuration PHP)
   └─ Session reste valide

4. DESTRUCTION
   ├─ Utilisateur clique "Déconnexion"
   ├─ logout.php appelé
   ├─ session_destroy()
   ├─ $_SESSION vidé
   ├─ Cookie PHPSESSID supprimé
   └─ Redirection vers index.html
```

---

## 🔍 Points de Debug

Pour déboguer, vérifiez :

1. **Fichiers PHP**
   ```php
   error_log("Debug: " . print_r($variable, true));
   ```

2. **Console du Navigateur (F12)**
   ```javascript
   console.log('Session:', window.currentUser);
   ```

3. **Network Tab (F12)**
   - Regardez les requêtes POST/GET
   - Vérifiez les réponses JSON

4. **Base de Données**
   ```sql
   SELECT * FROM utilisateurs;
   ```

5. **Logs PHP**
   - Vérifier `/var/log/php*.log`
   - Ou error_log() dans le code

---

## 📈 Améliorations Possibles

1. ✅ **2FA** (Authentification à Deux Facteurs)
2. ✅ **OAuth** (Google, GitHub)
3. ✅ **LDAP** (Active Directory)
4. ✅ **JWT** (Token basé)
5. ✅ **Email Verification**
6. ✅ **Mot de passe oublié**
7. ✅ **Rate Limiting**
8. ✅ **Logs d'audit**
9. ✅ **Support multi-langue**
10. ✅ **HTTPS obligatoire**

