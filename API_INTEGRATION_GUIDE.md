# 🔌 Guide d'Intégration API - Authentification CoMind

## 📌 Vue d'Ensemble

Les points d'accès (endpoints) PHP peuvent être utilisés par d'autres applications pour l'authentification.

---

## 🌐 Endpoints Disponibles

### 1. **Inscription** (POST)
```
Endpoint: /register.php
Méthode: POST
Content-Type: application/x-www-form-urlencoded
```

**Paramètres requis** :
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| `prenom` | string | ✅ | Prénom (min 1 car) |
| `nom` | string | ✅ | Nom (min 1 car) |
| `email` | string | ✅ | Email valide, unique |
| `password` | string | ✅ | Min 6 caractères |
| `confirm_password` | string | ✅ | Identique à password |
| `role` | string | ✅ | `apprenant` ou `formateur` |

**Réponse réussie** (200 OK, application/json) :
```json
{
  "success": true,
  "message": "Inscription réussie! Vous pouvez maintenant vous connecter.",
  "redirect": "auth.html?tab=connexion"
}
```

**Réponse erreur** (200 OK, application/json) :
```json
{
  "success": false,
  "message": "Cet email est déjà utilisé"
}
```

**Codes d'erreur** :
- `"Tous les champs sont obligatoires"`
- `"Les mots de passe ne correspondent pas"`
- `"Le mot de passe doit contenir au moins 6 caractères"`
- `"Adresse email invalide"`
- `"Cet email est déjà utilisé"`
- `"Rôle invalide"`

**Exemple cURL** :
```bash
curl -X POST http://localhost/comind_html/register.php \
  -d "prenom=John&nom=Doe&email=john@example.com&password=Test123!&confirm_password=Test123!&role=apprenant"
```

**Exemple JavaScript** :
```javascript
const formData = new FormData();
formData.append('prenom', 'John');
formData.append('nom', 'Doe');
formData.append('email', 'john@example.com');
formData.append('password', 'Test123!');
formData.append('confirm_password', 'Test123!');
formData.append('role', 'apprenant');

fetch('http://localhost/comind_html/register.php', {
    method: 'POST',
    body: formData
})
.then(r => r.json())
.then(data => console.log(data));
```

---

### 2. **Connexion** (POST)
```
Endpoint: /login.php
Méthode: POST
Content-Type: application/x-www-form-urlencoded
Cookies: Requis pour la session
```

**Paramètres requis** :
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| `email` | string | ✅ | Email de l'utilisateur |
| `password` | string | ✅ | Mot de passe |

**Réponse réussie** (200 OK, application/json) :
```json
{
  "success": true,
  "message": "Connexion réussie!",
  "user": {
    "id": 1,
    "prenom": "John",
    "nom": "Doe",
    "email": "john@example.com",
    "role": "apprenant"
  },
  "redirect": "index.html"
}
```

**Réponse erreur** (200 OK, application/json) :
```json
{
  "success": false,
  "message": "Email ou mot de passe incorrect"
}
```

**Codes d'erreur** :
- `"Email et mot de passe requis"`
- `"Adresse email invalide"`
- `"Email ou mot de passe incorrect"`

**Exemple cURL** :
```bash
curl -X POST http://localhost/comind_html/login.php \
  -d "email=john@example.com&password=Test123!" \
  -c cookies.txt
```

**Exemple JavaScript** :
```javascript
const login = async (email, password) => {
    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);
    
    const response = await fetch('http://localhost/comind_html/login.php', {
        method: 'POST',
        body: formData,
        credentials: 'include' // Important pour les cookies
    });
    
    return await response.json();
};

// Utilisation
const result = await login('john@example.com', 'Test123!');
if (result.success) {
    console.log('Connecté:', result.user);
    // Redirection selon le rôle
    window.location.href = result.redirect;
}
```

---

### 3. **Vérifier la Session** (GET)
```
Endpoint: /get-user-session.php
Méthode: GET
Cookies: Requis (PHPSESSID)
```

**Paramètres** : Aucun

**Réponse connecté** (200 OK, application/json) :
```json
{
  "logged_in": true,
  "user": {
    "id": 1,
    "email": "john@example.com",
    "nom": "Doe",
    "prenom": "John",
    "role": "apprenant"
  }
}
```

**Réponse déconnecté** (200 OK, application/json) :
```json
{
  "logged_in": false,
  "user": null
}
```

**Exemple cURL** :
```bash
curl -X GET http://localhost/comind_html/get-user-session.php \
  -b cookies.txt
```

**Exemple JavaScript** :
```javascript
const checkSession = async () => {
    const response = await fetch('http://localhost/comind_html/get-user-session.php', {
        method: 'GET',
        credentials: 'include'
    });
    
    return await response.json();
};

// Utilisation
const session = await checkSession();
if (session.logged_in) {
    console.log('Utilisateur:', session.user.prenom);
} else {
    console.log('Non connecté');
}
```

---

### 4. **Déconnexion** (GET)
```
Endpoint: /logout.php
Méthode: GET
```

**Paramètres** : Aucun

**Réponse** :
- Redirection 302/303 vers `index.html`
- Session détruite

**Exemple cURL** :
```bash
curl -X GET http://localhost/comind_html/logout.php \
  -b cookies.txt \
  -L # Suivre la redirection
```

**Exemple JavaScript** :
```javascript
const logout = () => {
    window.location.href = 'http://localhost/comind_html/logout.php';
};
```

---

### 5. **Initialiser la Base de Données** (GET)
```
Endpoint: /setup-database.php
Méthode: GET
```

⚠️ **À NE FAIRE QU'UNE SEULE FOIS**

**Paramètres** : Aucun

**Réponse réussie** (200 OK, application/json) :
```json
{
  "success": true,
  "message": "Base de données et tables créées avec succès!"
}
```

**Exemple** :
```bash
curl http://localhost/comind_html/setup-database.php
```

---

## 🔐 Gestion des Cookies et Sessions

### Cookies Requis
La session PHP utilise un cookie `PHPSESSID` pour maintenir la session côté serveur.

**cURL** : Utilisez `-b` et `-c`
```bash
curl -c cookies.txt ... # Enregistre les cookies
curl -b cookies.txt ... # Utilise les cookies
```

**JavaScript** : Utilisez `credentials: 'include'`
```javascript
fetch(url, {
    credentials: 'include' // Envoie les cookies
})
```

### Durée de Session
Par défaut PHP : 24 minutes d'inactivité

Configurable dans `php.ini` :
```ini
session.gc_maxlifetime = 1440 ; 24 minutes
```

---

## 🛡️ Headers de Sécurité Recommandés

Lors de l'intégration, ajoutez les headers suivants :

**Dans auth.php avant toute sortie** :
```php
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
```

---

## 📱 Exemples d'Intégration

### Vue.js
```javascript
import axios from 'axios';

const apiClient = axios.create({
    baseURL: 'http://localhost/comind_html',
    withCredentials: true // Envoie les cookies
});

export const authService = {
    register: (data) => apiClient.post('/register.php', data),
    login: (email, password) => {
        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);
        return apiClient.post('/login.php', formData);
    },
    logout: () => window.location.href = '/logout.php',
    getSession: () => apiClient.get('/get-user-session.php')
};
```

### React
```jsx
import { useEffect, useState } from 'react';

const useAuth = () => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);
    
    useEffect(() => {
        fetch('/get-user-session.php', {
            credentials: 'include'
        })
        .then(r => r.json())
        .then(data => {
            setUser(data.logged_in ? data.user : null);
            setLoading(false);
        });
    }, []);
    
    const login = async (email, password) => {
        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);
        
        const response = await fetch('/login.php', {
            method: 'POST',
            body: formData,
            credentials: 'include'
        });
        
        const data = await response.json();
        if (data.success) setUser(data.user);
        return data;
    };
    
    const logout = () => {
        window.location.href = '/logout.php';
    };
    
    return { user, loading, login, logout };
};
```

### Node.js/Express
```javascript
const fetch = require('node-fetch');
const FormData = require('form-data');

const baseURL = 'http://localhost/comind_html';

const register = async (prenom, nom, email, password, role) => {
    const form = new FormData();
    form.append('prenom', prenom);
    form.append('nom', nom);
    form.append('email', email);
    form.append('password', password);
    form.append('confirm_password', password);
    form.append('role', role);
    
    const response = await fetch(`${baseURL}/register.php`, {
        method: 'POST',
        body: form
    });
    
    return await response.json();
};

const login = async (email, password) => {
    const form = new FormData();
    form.append('email', email);
    form.append('password', password);
    
    const response = await fetch(`${baseURL}/login.php`, {
        method: 'POST',
        body: form
    });
    
    return await response.json();
};

module.exports = { register, login };
```

---

## ⚙️ Configuration CORS

Si le frontend est sur un domaine différent, configurez CORS dans `config.php` :

```php
// Ajouter avant les en-têtes JSON
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
```

---

## 🧪 Tests avec Postman

1. **Créer une collection**
2. **Variables de collection** :
   - `base_url` : `http://localhost/comind_html`
   - `token` : (si JWT utilisé)

3. **Requests** :
   - POST `/register.php`
   - POST `/login.php`
   - GET `/get-user-session.php`
   - GET `/logout.php`

4. **Tests** (onglet Tests) :
```javascript
if (pm.response.code === 200) {
    var jsonData = pm.response.json();
    if (jsonData.success) {
        pm.test("Connexion réussie", function () {
            pm.expect(jsonData.user).to.exist;
        });
    }
}
```

---

## 📊 Flux d'Authentification Complet

```
1. INSCRIPTION
   POST /register.php
   ├─ Valide les données
   ├─ Hache le mot de passe
   ├─ Insère en BD
   └─ Retourne JSON

2. CONNEXION
   POST /login.php
   ├─ Récupère l'utilisateur
   ├─ Vérifie le mot de passe
   ├─ Crée la session
   └─ Retourne user + redirect

3. UTILISATION
   GET /get-user-session.php
   ├─ Vérifie la session
   ├─ Retourne l'utilisateur
   └─ Affiche le contenu

4. DÉCONNEXION
   GET /logout.php
   ├─ Détruit la session
   └─ Redirige vers index.html
```

---

## 🚨 Gestion des Erreurs

### Codes HTTP
- `200` : OK (même pour les erreurs JSON)
- `400` : Mauvaise requête
- `401` : Non autorisé
- `500` : Erreur serveur

### Réponses d'erreur JSON
```json
{
  "success": false,
  "message": "Description de l'erreur"
}
```

**Toujours vérifier `success`** :
```javascript
if (response.success) {
    // Succès
} else {
    // Erreur
    console.error(response.message);
}
```

---

## 🔍 Monitoring et Logs

### Logs PHP
```php
error_log("User login: " . $email);
error_log("Registration error: " . $error_message);
```

### Logs Application
```javascript
console.log('Auth action:', 'login', { email, timestamp: new Date() });
console.error('Auth error:', error);
```

### Logs Base de Données
```sql
SELECT * FROM utilisateurs 
WHERE date_creation > DATE_SUB(NOW(), INTERVAL 1 HOUR)
ORDER BY date_creation DESC;
```

---

## 📋 Checklist d'Intégration

- [ ] Endpoints testés avec cURL
- [ ] Cookies gérés correctement
- [ ] Headers CORS configurés (si nécessaire)
- [ ] Erreurs capturées et loggées
- [ ] Sessions persistent entre pages
- [ ] Déconnexion fonctionne
- [ ] Rôles affectent le contenu
- [ ] Performance acceptée

---

## 💡 Conseils de Développement

1. **Toujours valider côté serveur** (la validation client peut être contournée)
2. **Utiliser HTTPS en production** (session plus sécurisée)
3. **Implémenter un rate limiting** (prévient les attaques brute-force)
4. **Logger les erreurs d'authentification** (détection de fraude)
5. **Tester les cas limites** (email vide, password très long, etc.)

---

## 📞 Support API

Pour tout problème d'intégration, consultez :
- `ARCHITECTURE.md` - Vue d'ensemble technique
- `TEST_GUIDE.md` - Cas de test
- `CURL_TESTS.md` - Exemples cURL

