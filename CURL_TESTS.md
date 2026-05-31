# 🔌 Commandes cURL pour Tester l'API

## 📋 Préambule

Ces commandes permettent de tester directement les points d'accès PHP sans passer par l'interface web.

### Environnement Supposé
- **Serveur local** : `http://localhost`
- **Port PHP** : `80` (par défaut)
- **Dossier** : `/comind_html/`

### Utilisation
Ouvrez **PowerShell** ou **Invite de Commande** et exécutez les commandes :

---

## 1️⃣ Initialiser la Base de Données

```powershell
curl -X GET http://localhost/comind_html/setup-database.php
```

**Résultat attendu :**
```json
{
  "success": true,
  "message": "Base de données et tables créées avec succès!"
}
```

---

## 2️⃣ Enregistrer un Apprenant

```powershell
$data = @{
    prenom = "Chaymae"
    nom = "Riad"
    email = "chaymae@example.com"
    password = "Test123!"
    confirm_password = "Test123!"
    role = "apprenant"
}

curl -X POST http://localhost/comind_html/register.php `
  -Body ($data | ConvertTo-Json | % {[System.Text.Encoding]::UTF8.GetBytes($_)}) `
  -ContentType "application/x-www-form-urlencoded"
```

**Ou plus simplement :**

```powershell
curl -X POST http://localhost/comind_html/register.php `
  -d "prenom=Chaymae&nom=Riad&email=chaymae@example.com&password=Test123!&confirm_password=Test123!&role=apprenant"
```

**Résultat attendu :**
```json
{
  "success": true,
  "message": "Inscription réussie! Vous pouvez maintenant vous connecter.",
  "redirect": "auth.html?tab=connexion"
}
```

---

## 3️⃣ Enregistrer un Formateur

```powershell
curl -X POST http://localhost/comind_html/register.php `
  -d "prenom=Sara&nom=ElMansouri&email=sara@example.com&password=Formateur123!&confirm_password=Formateur123!&role=formateur"
```

**Résultat attendu :**
```json
{
  "success": true,
  "message": "Inscription réussie! Vous pouvez maintenant vous connecter.",
  "redirect": "auth.html?tab=connexion"
}
```

---

## 4️⃣ Se Connecter (Apprenant)

```powershell
curl -X POST http://localhost/comind_html/login.php `
  -d "email=chaymae@example.com&password=Test123!" `
  -c cookies.txt
```

**Résultat attendu :**
```json
{
  "success": true,
  "message": "Connexion réussie!",
  "user": {
    "id": 1,
    "prenom": "Chaymae",
    "nom": "Riad",
    "email": "chaymae@example.com",
    "role": "apprenant"
  },
  "redirect": "index.html"
}
```

---

## 5️⃣ Se Connecter (Formateur)

```powershell
curl -X POST http://localhost/comind_html/login.php `
  -d "email=sara@example.com&password=Formateur123!" `
  -c cookies.txt
```

**Résultat attendu :**
```json
{
  "success": true,
  "message": "Connexion réussie!",
  "user": {
    "id": 2,
    "prenom": "Sara",
    "nom": "ElMansouri",
    "email": "sara@example.com",
    "role": "formateur"
  },
  "redirect": "dashboard.html"
}
```

---

## 6️⃣ Vérifier la Session

```powershell
curl -X GET http://localhost/comind_html/get-user-session.php `
  -b cookies.txt
```

**Résultat attendu (connecté) :**
```json
{
  "logged_in": true,
  "user": {
    "id": 1,
    "email": "chaymae@example.com",
    "nom": "Riad",
    "prenom": "Chaymae",
    "role": "apprenant"
  }
}
```

**Résultat attendu (déconnecté) :**
```json
{
  "logged_in": false,
  "user": null
}
```

---

## 7️⃣ Se Déconnecter

```powershell
curl -X GET http://localhost/comind_html/logout.php `
  -b cookies.txt `
  -c cookies.txt
```

**Résultat attendu :**
Redirection vers `index.html` (code HTTP 302 ou 303)

---

## 8️⃣ Erreur : Email Déjà Utilisé

```powershell
curl -X POST http://localhost/comind_html/register.php `
  -d "prenom=Test&nom=User&email=chaymae@example.com&password=Test123!&confirm_password=Test123!&role=apprenant"
```

**Résultat attendu :**
```json
{
  "success": false,
  "message": "Cet email est déjà utilisé"
}
```

---

## 9️⃣ Erreur : Mots de Passe Non Identiques

```powershell
curl -X POST http://localhost/comind_html/register.php `
  -d "prenom=Test&nom=User&email=test@example.com&password=Test123!&confirm_password=Different&role=apprenant"
```

**Résultat attendu :**
```json
{
  "success": false,
  "message": "Les mots de passe ne correspondent pas"
}
```

---

## 🔟 Erreur : Mot de Passe Trop Court

```powershell
curl -X POST http://localhost/comind_html/register.php `
  -d "prenom=Test&nom=User&email=test@example.com&password=Test&confirm_password=Test&role=apprenant"
```

**Résultat attendu :**
```json
{
  "success": false,
  "message": "Le mot de passe doit contenir au moins 6 caractères"
}
```

---

## 1️⃣1️⃣ Erreur : Email Invalide

```powershell
curl -X POST http://localhost/comind_html/register.php `
  -d "prenom=Test&nom=User&email=invalid-email&password=Test123!&confirm_password=Test123!&role=apprenant"
```

**Résultat attendu :**
```json
{
  "success": false,
  "message": "Adresse email invalide"
}
```

---

## 1️⃣2️⃣ Erreur : Connexion Échouée (Email Inexistant)

```powershell
curl -X POST http://localhost/comind_html/login.php `
  -d "email=inexistant@example.com&password=Test123!"
```

**Résultat attendu :**
```json
{
  "success": false,
  "message": "Email ou mot de passe incorrect"
}
```

---

## 1️⃣3️⃣ Erreur : Connexion Échouée (Mauvais Mot de Passe)

```powershell
curl -X POST http://localhost/comind_html/login.php `
  -d "email=chaymae@example.com&password=MauvaisMdp"
```

**Résultat attendu :**
```json
{
  "success": false,
  "message": "Email ou mot de passe incorrect"
}
```

---

## 🔧 Alternatives : Utiliser Postman

Si vous préférez une interface graphique, utilisez **Postman** :

### Configuration Postman

**1. Créer une nouvelle requête POST :**
- URL : `http://localhost/comind_html/register.php`
- Méthode : **POST**

**2. Onglet "Body" :**
- Sélectionnez **form-data**
- Ajoutez les champs :
  - `prenom` : Chaymae
  - `nom` : Riad
  - `email` : chaymae@example.com
  - `password` : Test123!
  - `confirm_password` : Test123!
  - `role` : apprenant

**3. Envoyer la requête**

---

## 📋 Script PowerShell Complet de Test

Créez un fichier `test-api.ps1` :

```powershell
# Configuration
$baseUrl = "http://localhost/comind_html"

# Fonction pour afficher les résultats
function Test-Endpoint {
    param(
        [string]$name,
        [string]$url,
        [string]$method = "GET",
        [hashtable]$data = $null
    )
    
    Write-Host "`n=== $name ===" -ForegroundColor Green
    
    if ($method -eq "POST" -and $data) {
        $response = curl -X POST $url -d ($data | ConvertTo-Json)
    } else {
        $response = curl -X $method $url
    }
    
    Write-Host $response
}

# Exécuter les tests
Test-Endpoint "1. Initialiser BD" "$baseUrl/setup-database.php"

Test-Endpoint "2. Inscription Apprenant" "$baseUrl/register.php" "POST" @{
    prenom = "Chaymae"
    nom = "Riad"
    email = "chaymae@example.com"
    password = "Test123!"
    confirm_password = "Test123!"
    role = "apprenant"
}

Test-Endpoint "3. Connexion" "$baseUrl/login.php" "POST" @{
    email = "chaymae@example.com"
    password = "Test123!"
}

Test-Endpoint "4. Session" "$baseUrl/get-user-session.php"

Write-Host "`n=== Tests Terminés ===" -ForegroundColor Cyan
```

**Exécution :**
```powershell
powershell -ExecutionPolicy Bypass -File test-api.ps1
```

---

## 💡 Conseils Utiles

- **-b cookies.txt** : Utilise les cookies existants (session)
- **-c cookies.txt** : Enregistre les cookies dans un fichier
- **-d** : Envoie les données (POST)
- **-X** : Spécifie la méthode HTTP
- **-H** : Ajoute des en-têtes personnalisés
- **-v** : Mode verbeux (affiche tous les détails)

---

## 🐛 Débogage

Pour voir tous les détails de la requête :

```powershell
curl -X POST http://localhost/comind_html/login.php `
  -d "email=chaymae@example.com&password=Test123!" `
  -v
```

---

## 📚 Ressources

- [Documentation cURL](https://curl.se/docs/manual.html)
- [PowerShell Invoke-WebRequest](https://learn.microsoft.com/powershell/module/microsoft.powershell.utility/invoke-webrequest)
- [Guide HTTP Status Codes](https://httpwg.org/specs/rfc7231.html#status.codes)

