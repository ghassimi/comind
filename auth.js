// ==========================================
// GESTION DE L'AUTHENTIFICATION
// ==========================================

// Initialiser au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    initializeAuth();
    updateNavBar();
    handleAuthForms();
});

// Récupérer la session utilisateur
async function getSessionUser() {
    try {
        const response = await fetch('get-user-session.php');
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Erreur lors de la récupération de la session:', error);
        return { logged_in: false, user: null };
    }
}

// Initialiser l'authentification
async function initializeAuth() {
    const session = await getSessionUser();
    
    if (session.logged_in && session.user) {
        // L'utilisateur est connecté
        localStorage.setItem('user', JSON.stringify(session.user));
        window.currentUser = session.user;
    } else {
        // L'utilisateur n'est pas connecté
        localStorage.removeItem('user');
        window.currentUser = null;
    }
}

// Mettre à jour la barre de navigation
async function updateNavBar() {
    const session = await getSessionUser();
    const actionsDiv = document.querySelector('.actions');
    
    if (!actionsDiv) return;
    
    if (session.logged_in && session.user) {
        // Utilisateur connecté
        const user = session.user;
        
        // Modifier les boutons d'action
        actionsDiv.innerHTML = `
            <div class="user-info">
                <span class="user-name">${user.prenom} ${user.nom}</span>
                <span class="user-role">(${user.role === 'formateur' ? 'Formateur' : 'Apprenant'})</span>
            </div>
            <a class="btn ghost" href="profil.html">Mon profil</a>
            <a class="btn primary" href="logout.php">Déconnexion</a>
        `;
        
        // Modifier la navigation selon le rôle
        const nav = document.querySelector('.nav');
        if (nav) {
            if (user.role === 'formateur') {
                // Supprimer le lien Dashboard pour les formateurs
                const dashboardLink = nav.querySelector('a[href="dashboard.html"]');
                if (dashboardLink) {
                    dashboardLink.remove();
                }
            }
        }
    } else {
        // Utilisateur non connecté
        actionsDiv.innerHTML = `
            <a class="btn ghost" href="auth.html">Se connecter</a>
            <a class="btn primary" href="auth.html?tab=inscription">S'inscrire</a>
        `;
    }
}

// Gérer les formulaires d'authentification
function handleAuthForms() {
    // Vérifier si on est sur la page d'authentification
    const connexionForm = document.getElementById('connexion');
    const inscriptionForm = document.getElementById('inscription');
    
    if (connexionForm) {
        // Ajouter le gestionnaire de soumission du formulaire de connexion
        const submitBtn = connexionForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.addEventListener('click', handleLogin);
        }
    }
    
    if (inscriptionForm) {
        // Ajouter le gestionnaire de soumission du formulaire d'inscription
        const submitBtn = inscriptionForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.addEventListener('click', handleRegister);
        }
    }
    
    // Gérer les onglets d'authentification
    const authTabs = document.querySelectorAll('.auth-tab');
    authTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            switchAuthTab(tabName);
        });
    });
}

// Basculer entre les onglets de connexion/inscription
function switchAuthTab(tabName) {
    // Désactiver tous les onglets et formulaires
    document.querySelectorAll('.auth-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.auth-form').forEach(form => {
        form.classList.remove('active');
    });
    
    // Activer l'onglet et le formulaire sélectionnés
    document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
    document.getElementById(tabName).classList.add('active');
}

// Gérer la connexion
async function handleLogin(e) {
    e.preventDefault();
    
    const email = document.getElementById('email-connexion').value;
    const password = document.getElementById('password-connexion').value;
    const rememberMe = document.querySelector('.remember-me input').checked;
    
    if (!email || !password) {
        showMessage('Veuillez remplir tous les champs', 'error');
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);
        
        const response = await fetch('login.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showMessage('Connexion réussie!', 'success');
            localStorage.setItem('user', JSON.stringify(data.user));
            
            if (rememberMe) {
                localStorage.setItem('rememberMe', 'true');
            }
            
            // Redirection après 1.5 secondes
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 1500);
        } else {
            showMessage(data.message, 'error');
        }
    } catch (error) {
        console.error('Erreur lors de la connexion:', error);
        showMessage('Erreur lors de la connexion', 'error');
    }
}

// Gérer l'inscription
async function handleRegister(e) {
    e.preventDefault();
    
    const prenom = document.getElementById('prenom-inscription').value;
    const nom = document.getElementById('nom-inscription').value;
    const email = document.getElementById('email-inscription').value;
    const password = document.getElementById('password-inscription').value;
    const confirmPassword = document.getElementById('confirm-password-inscription').value;
    const roleElement = document.querySelector('input[name="role"]:checked');
    const role = roleElement ? roleElement.value : 'apprenant';
    
    // Validations
    if (!prenom || !nom || !email || !password || !confirmPassword) {
        showMessage('Veuillez remplir tous les champs', 'error');
        return;
    }
    
    if (password !== confirmPassword) {
        showMessage('Les mots de passe ne correspondent pas', 'error');
        return;
    }
    
    if (password.length < 6) {
        showMessage('Le mot de passe doit contenir au moins 6 caractères', 'error');
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('prenom', prenom);
        formData.append('nom', nom);
        formData.append('email', email);
        formData.append('password', password);
        formData.append('confirm_password', confirmPassword);
        formData.append('role', role);
        
        const response = await fetch('register.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showMessage(data.message, 'success');
            
            // Réinitialiser le formulaire
            document.getElementById('inscription').reset();
            
            // Redirection après 2 secondes
            setTimeout(() => {
                switchAuthTab('connexion');
            }, 2000);
        } else {
            showMessage(data.message, 'error');
        }
    } catch (error) {
        console.error('Erreur lors de l\'inscription:', error);
        showMessage('Erreur lors de l\'inscription', 'error');
    }
}

// Afficher les messages de notification
function showMessage(message, type = 'info') {
    // Créer un élément de notification
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background-color: ${type === 'success' ? '#4caf50' : type === 'error' ? '#f44336' : '#2196f3'};
        color: white;
        border-radius: 4px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideIn 0.3s ease-in-out;
    `;
    
    document.body.appendChild(notification);
    
    // Supprimer après 3 secondes
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Ajouter les animations CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    .user-info {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        font-size: 0.9em;
    }
    
    .user-name {
        font-weight: 600;
        color: var(--text-primary);
    }
    
    .user-role {
        font-size: 0.85em;
        color: var(--text-secondary);
    }
`;
document.head.appendChild(style);
