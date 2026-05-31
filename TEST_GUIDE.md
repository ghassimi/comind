# 🧪 Guide de Test - Système d'Authentification

## 📋 Cas de Test

### Test 1 : Inscription d'un Apprenant

**Étapes :**
1. Allez à `http://localhost/comind_html/auth.html`
2. Cliquez sur l'onglet **"Inscription"**
3. Remplissez le formulaire :
   - Prénom : `Chaymae`
   - Nom : `Riad`
   - Email : `chaymae@example.com`
   - Mot de passe : `Test123!`
   - Confirmer mot de passe : `Test123!`
   - Rôle : **Apprenant** (coché par défaut)
4. Cliquez sur **"Créer un compte"**

**Résultat Attendu :**
✅ Message de succès : "Inscription réussie! Vous pouvez maintenant vous connecter."
✅ Redirection vers l'onglet de connexion après 2 secondes
✅ Utilisateur visible dans la base de données

---

### Test 2 : Inscription d'un Formateur

**Étapes :**
1. Allez à `http://localhost/comind_html/auth.html`
2. Cliquez sur l'onglet **"Inscription"**
3. Remplissez le formulaire :
   - Prénom : `Sara`
   - Nom : `El Mansouri`
   - Email : `sara@example.com`
   - Mot de passe : `Formateur123!`
   - Confirmer mot de passe : `Formateur123!`
   - Rôle : **Formateur** (à sélectionner)
4. Cliquez sur **"Créer un compte"**

**Résultat Attendu :**
✅ Message de succès
✅ Utilisateur créé avec rôle "formateur" en base de données

---

### Test 3 : Inscription avec Email Déjà Utilisé

**Étapes :**
1. Tentez d'inscrire un utilisateur avec `chaymae@example.com` (qui existe déjà)
2. Remplissez les autres champs

**Résultat Attendu :**
❌ Message d'erreur : "Cet email est déjà utilisé"
❌ L'inscription échoue

---

### Test 4 : Inscription avec Mots de Passe Non Identiques

**Étapes :**
1. Remplissez le formulaire d'inscription
2. Mot de passe : `Test123!`
3. Confirmer mot de passe : `Test456!`
4. Cliquez sur **"Créer un compte"**

**Résultat Attendu :**
❌ Message d'erreur (client) : "Les mots de passe ne correspondent pas"
❌ Le formulaire reste actif

---

### Test 5 : Inscription avec Mot de Passe Trop Court

**Étapes :**
1. Remplissez le formulaire d'inscription
2. Mot de passe : `Test1`
3. Cliquez sur **"Créer un compte"**

**Résultat Attendu :**
❌ Message d'erreur : "Le mot de passe doit contenir au moins 6 caractères"

---

### Test 6 : Connexion Apprenant Réussie

**Étapes :**
1. Allez à `http://localhost/comind_html/auth.html`
2. Restez sur l'onglet **"Connexion"** (par défaut)
3. Email : `chaymae@example.com`
4. Mot de passe : `Test123!`
5. Cliquez sur **"Se connecter"**

**Résultat Attendu :**
✅ Message de succès : "Connexion réussie!"
✅ Redirection vers `index.html` après 1.5 secondes
✅ La barre de navigation affiche :
   - Nom : "Chaymae Riad"
   - Rôle : "(Apprenant)"
   - Tous les liens de navigation visibles
   - Bouton "Déconnexion"

---

### Test 7 : Connexion Formateur Réussie

**Étapes :**
1. Allez à `http://localhost/comind_html/auth.html`
2. Email : `sara@example.com`
3. Mot de passe : `Formateur123!`
4. Cliquez sur **"Se connecter"**

**Résultat Attendu :**
✅ Connexion réussie
✅ Redirection vers `dashboard.html` (au lieu de index.html)
✅ La barre de navigation affiche :
   - Nom : "Sara El Mansouri"
   - Rôle : "(Formateur)"
   - ⚠️ **Le lien "Dashboard" est SUPPRIMÉ**
   - Les autres liens restent visibles

---

### Test 8 : Connexion avec Email Inexistant

**Étapes :**
1. Email : `inexistant@example.com`
2. Mot de passe : `Test123!`
3. Cliquez sur **"Se connecter"**

**Résultat Attendu :**
❌ Message d'erreur : "Email ou mot de passe incorrect"

---

### Test 9 : Connexion avec Mauvais Mot de Passe

**Étapes :**
1. Email : `chaymae@example.com`
2. Mot de passe : `MauvaisMdp`
3. Cliquez sur **"Se connecter"**

**Résultat Attendu :**
❌ Message d'erreur : "Email ou mot de passe incorrect"

---

### Test 10 : Déconnexion

**Étapes :**
1. Connectez-vous d'abord (Test 6)
2. Vous êtes redirigé vers `index.html`
3. Cliquez sur le bouton **"Déconnexion"** dans la nav

**Résultat Attendu :**
✅ Session détruite
✅ Redirection vers `index.html`
✅ La barre de navigation affiche les boutons par défaut :
   - "Se connecter"
   - "S'inscrire"

---

### Test 11 : Navigation - Accès aux Autres Pages

**Étapes :**
1. Connectez-vous en tant qu'apprenant
2. Naviguez vers `cours.html`
3. Vérifiez que auth.js charge et affiche le nom d'utilisateur

**Résultat Attendu :**
✅ Le nom et rôle apparaissent dans la nav de toutes les pages
✅ Les informations de session persistent

---

### Test 12 : Persistance de Session (Rechargement de Page)

**Étapes :**
1. Connectez-vous
2. Allez à `http://localhost/comind_html/cours.html`
3. Rechargez la page (F5)

**Résultat Attendu :**
✅ La session persiste
✅ Les informations d'utilisateur restent affichées
✅ Pas de redirection vers la page de connexion

---

## 📊 Matrice de Test (Checklist)

| # | Test | Apprenant | Formateur | État |
|---|------|-----------|-----------|------|
| 1 | Inscription apprenant | ✅ | - | TODO |
| 2 | Inscription formateur | - | ✅ | TODO |
| 3 | Email déjà utilisé | ❌ | ❌ | TODO |
| 4 | Mots de passe non identiques | ❌ | ❌ | TODO |
| 5 | Mot de passe trop court | ❌ | ❌ | TODO |
| 6 | Connexion réussie | ✅ | - | TODO |
| 7 | Connexion réussie | - | ✅ | TODO |
| 8 | Email inexistant | ❌ | ❌ | TODO |
| 9 | Mauvais mot de passe | ❌ | ❌ | TODO |
| 10 | Déconnexion | ✅ | ✅ | TODO |
| 11 | Navigation persistante | ✅ | ✅ | TODO |
| 12 | Persistance session | ✅ | ✅ | TODO |

---

## 🔍 Tests d'Inspection (Développeur)

### Vérifier la Réponse PHP

**Exemple - Inscription réussie :**
```json
{
  "success": true,
  "message": "Inscription réussie! Vous pouvez maintenant vous connecter.",
  "redirect": "auth.html?tab=connexion"
}
```

**Exemple - Erreur email**
```json
{
  "success": false,
  "message": "Cet email est déjà utilisé"
}
```

### Vérifier la Session PHP

Console du navigateur (F12) :
```javascript
// Vérifier la session récupérée
fetch('get-user-session.php')
  .then(r => r.json())
  .then(data => console.log(data));
```

Résultat attendu (connecté) :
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

Résultat attendu (déconnecté) :
```json
{
  "logged_in": false,
  "user": null
}
```

### Vérifier la Base de Données

```sql
-- Voir tous les utilisateurs
SELECT * FROM utilisateurs;

-- Voir les apprenants
SELECT * FROM utilisateurs WHERE role = 'apprenant';

-- Voir les formateurs
SELECT * FROM utilisateurs WHERE role = 'formateur';

-- Vérifier le hash du mot de passe
SELECT prenom, nom, email, password FROM utilisateurs WHERE email = 'chaymae@example.com';
```

---

## 🚀 Exécution Automatisée

Pour automatiser les tests, créez un fichier `test-runner.php` :

```php
<?php
// Exemple simple de test automatisé
$tests = [
    ['email' => 'test1@example.com', 'password' => 'Test123!', 'role' => 'apprenant'],
    ['email' => 'test2@example.com', 'password' => 'Test456!', 'role' => 'formateur'],
];

foreach ($tests as $test) {
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, 'http://localhost/comind_html/login.php');
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($test));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    echo "Test: " . $test['email'] . "\n";
    echo "Résultat: " . $response . "\n\n";
}
?>
```

---

## 📝 Notes

- Les tests doivent être exécutés dans l'ordre pour une meilleure clarté
- Chaque test doit être indépendant
- Vérifiez les logs PHP en cas d'erreur 500
- Utilisez les outils de développement du navigateur (F12) pour déboguer

