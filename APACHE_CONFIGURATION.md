# ⚙️ CONFIGURATION APACHE - RÉSOLUTION DU PROBLÈME 404

## ❌ Problème Actuel

```
http://localhost/comind_html/auth.html → 404 Not Found
Apache/2.4.58 (Win64)
```

**Cause** : Les fichiers ne sont pas dans le **DocumentRoot** d'Apache

---

## 🔍 Comment Apache Trouve les Fichiers

Apache cherche les fichiers à partir du **DocumentRoot** défini dans sa configuration.

```
DocumentRoot = C:\xampp\htdocs\       (par défaut XAMPP)
       ↓
Requête : http://localhost/comind_html/auth.html
       ↓
Cherche : C:\xampp\htdocs\comind_html\auth.html
       ↓
Vos fichiers sont à : C:\Users\user\Downloads\Comind v01\comind_html\
       ↓
❌ INTROUVABLE → 404 Not Found
```

---

## ✅ SOLUTIONS

### Solution 1 : Copier les Fichiers au DocumentRoot (Recommandé)

#### Étape 1 : Trouver le DocumentRoot

**XAMPP** (le plus courant) :
```
C:\xampp\htdocs\
```

**WampServer** :
```
C:\wamp\www\
```

**Autre Apache** :
```
Cherchez : httpd.conf ou apache2.conf
Ligne : DocumentRoot "..."
```

#### Étape 2 : Copier les Fichiers

**Méthode A - Explorer Windows** :
1. Ouvrir l'Explorateur
2. Aller à `C:\Users\user\Downloads\Comind v01\comind_html\`
3. Copier le dossier `comind_html`
4. Coller dans `C:\xampp\htdocs\`

**Méthode B - PowerShell** :
```powershell
Copy-Item -Path "C:\Users\user\Downloads\Comind v01\comind_html" `
          -Destination "C:\xampp\htdocs\comind_html" `
          -Recurse -Force
```

**Méthode C - CMD** :
```cmd
xcopy "C:\Users\user\Downloads\Comind v01\comind_html" ^
      "C:\xampp\htdocs\comind_html" /E /I /Y
```

#### Étape 3 : Vérifier

```
Naviguez à : http://localhost/comind_html/auth.html
✅ Devrait afficher la page d'authentification
```

---

### Solution 2 : Créer un Alias Apache

#### Pour XAMPP

**Fichier à modifier** : `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

**Ajouter à la fin** :
```apache
<Directory "C:\Users\user\Downloads\Comind v01\comind_html">
    AllowOverride All
    Require all granted
</Directory>

<VirtualHost *:80>
    ServerName comind.local
    DocumentRoot "C:\Users\user\Downloads\Comind v01\comind_html"
</VirtualHost>
```

**Ajouter dans** : `C:\Windows\System32\drivers\etc\hosts`
```
127.0.0.1 comind.local
```

**Redémarrer Apache** :
```powershell
# Si XAMPP Control Panel
Cliquer sur "Stop" puis "Start"

# Ou via PowerShell (admin)
Restart-Service Apache2.4
```

**Accéder à** :
```
http://comind.local/auth.html
```

---

### Solution 3 : Utiliser un Alias Simple

**Fichier à modifier** : `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

**Ajouter** :
```apache
Alias "/comind" "C:\Users\user\Downloads\Comind v01\comind_html"

<Directory "C:\Users\user\Downloads\Comind v01\comind_html">
    AllowOverride All
    Require all granted
</Directory>
```

**Redémarrer Apache** (voir ci-dessus)

**Accéder à** :
```
http://localhost/comind/auth.html
```

---

## 🎯 RECOMMANDATION

**Solution 1** est la plus simple et la plus courante :

### Résumé Rapide

1. **Copier** : `C:\Users\user\Downloads\Comind v01\comind_html` 
   → `C:\xampp\htdocs\comind_html`

2. **Ouvrir** : `http://localhost/comind_html/auth.html`

3. **Vérifier** : Page doit apparaître sans erreur 404

---

## 🔧 VÉRIFIER VOTRE INSTALLATION XAMPP

### Étape 1 : Confirmer XAMPP est Installé

```powershell
# Cherchez le dossier
Test-Path "C:\xampp\htdocs"
# Résultat : True ou False
```

### Étape 2 : Confirmer Apache Fonctionne

```
http://localhost/
# Doit afficher : "It works!"
```

### Étape 3 : Trouver le DocumentRoot

```powershell
# Ouvrir le fichier de config
notepad "C:\xampp\apache\conf\httpd.conf"

# Chercher : DocumentRoot
# Ligne type : DocumentRoot "C:/xampp/htdocs"
```

---

## 📋 CHECKLIST POST-CONFIGURATION

- [ ] Fichiers copiés dans `C:\xampp\htdocs\comind_html`
- [ ] Apache redémarré
- [ ] `http://localhost/comind_html/` affiche le listing des fichiers
- [ ] `http://localhost/comind_html/index.html` charge la page
- [ ] `http://localhost/comind_html/auth.html` charge l'authentification
- [ ] Console Firefox/Chrome : pas d'erreurs CORS
- [ ] Les fichiers PHP répondent (setup-database.php)

---

## 🚨 PROBLÈMES COURANTS APRÈS COPIE

### Problème 1 : Erreur 403 Forbidden

**Cause** : Permissions insuffisantes

**Solution** :
```powershell
# Donner les permissions
icacls "C:\xampp\htdocs\comind_html" /grant:r "%USERNAME%:F" /T

# Puis redémarrer Apache
```

### Problème 2 : Erreur CORS (JavaScript)

**Console** : `Access to XMLHttpRequest blocked by CORS policy`

**Cause** : Apache pas configuré pour CORS

**Solution dans `config.php`** :
```php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
```

### Problème 3 : Les formulaires ne fonctionnent pas

**Cause** : `register.php` / `login.php` ne sont pas trouvés

**Vérifier** :
```
http://localhost/comind_html/register.php
http://localhost/comind_html/login.php
# Doivent retourner JSON, pas 404
```

### Problème 4 : Erreur "Erreur de connexion à la base de données"

**Cause** : MySQL pas configuré dans `config.php`

**Solution** : Voir SETUP_GUIDE.md

---

## 🧪 TESTER RAPIDEMENT APRÈS COPIE

### Test 1 : Vérifier les fichiers

```powershell
ls "C:\xampp\htdocs\comind_html\*.php" | Select Name
# Doit afficher : register.php, login.php, config.php, etc.
```

### Test 2 : Vérifier Apache

```
http://localhost/comind_html/index.html
# Doit afficher la page d'accueil
```

### Test 3 : Vérifier PHP

```
http://localhost/comind_html/setup-database.php
# Doit afficher JSON (même si erreur de BD, ça prouve que PHP fonctionne)
```

### Test 4 : Vérifier JavaScript

Console F12 :
```javascript
fetch('http://localhost/comind_html/get-user-session.php')
  .then(r => r.json())
  .then(d => console.log(d))
// Doit afficher : { logged_in: false, user: null }
```

---

## 📦 COMMANDES COMPLÈTES

### Copie + Configuration Automatique (PowerShell Admin)

```powershell
# 1. Copier les fichiers
Copy-Item -Path "C:\Users\user\Downloads\Comind v01\comind_html" `
          -Destination "C:\xampp\htdocs\comind_html" `
          -Recurse -Force

# 2. Donner les permissions
icacls "C:\xampp\htdocs\comind_html" /grant:r "%USERNAME%:F" /T

# 3. Redémarrer Apache
Restart-Service Apache2.4

# 4. Vérifier
Start-Process "http://localhost/comind_html/auth.html"
```

---

## ✅ VÉRIFICATION FINALE

Une fois configuré, vous devriez avoir :

```
C:\xampp\htdocs\comind_html\
├── auth.html ........................ ✅ Accessible
├── index.html ....................... ✅ Accessible
├── register.php ..................... ✅ JSON Response
├── login.php ........................ ✅ JSON Response
├── config.php ....................... ✅ Chargé automatiquement
├── auth.js .......................... ✅ Chargé par HTML
├── styles.css ....................... ✅ Chargé par HTML
├── assets/ .......................... ✅ Accessible
└── ... (autres fichiers)
```

**Et dans le navigateur** :
```
http://localhost/comind_html/auth.html
↓
Page d'authentification s'affiche
↓
Onglets "Connexion" et "Inscription" fonctionnent
↓
Formulaires sont interactifs
```

---

## 🎯 PROCHAINES ÉTAPES

Une fois les fichiers au bon endroit :

1. **Exécuter** : `http://localhost/comind_html/setup-database.php`
2. **Tester** : Inscription via `http://localhost/comind_html/auth.html`
3. **Consulter** : Documentation du projet (SETUP_GUIDE.md)

---

## 📞 SUPPORT RAPIDE

| Problème | Solution |
|----------|----------|
| 404 Not Found | Fichiers pas dans DocumentRoot → Copier à C:\xampp\htdocs\comind_html |
| 403 Forbidden | Permissions insuffisantes → icacls + Restart Apache |
| PHP non exécuté | Fichier .php affiché comme texte → Vérifier Apache config |
| CORS error | Requête cross-origin → Ajouter headers dans PHP |
| BD non connectée | MySQL pas configuré → Vérifier config.php |

