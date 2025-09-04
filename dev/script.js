document.addEventListener('DOMContentLoaded', function() {
    // Gestion des onglets d'authentification
    const loginTab = document.getElementById('login-tab');
    const registerTab = document.getElementById('register-tab');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    
    function switchTab(tab) {
        // Réinitialiser les onglets
        loginTab.classList.remove('active');
        registerTab.classList.remove('active');
        loginForm.classList.add('hidden');
        registerForm.classList.add('hidden');
        
        // Activer l'onglet sélectionné
        if (tab === 'login') {
            loginTab.classList.add('active');
            loginForm.classList.remove('hidden');
        } else {
            registerTab.classList.add('active');
            registerForm.classList.remove('hidden');
        }
    }
    
    loginTab.addEventListener('click', () => switchTab('login'));
    registerTab.addEventListener('click', () => switchTab('register'));
    
    // Gestion du paiement
    const paymentOnline = document.getElementById('payment-online');
    const paymentOnplace = document.getElementById('payment-onplace');
    const cardPaymentForm = document.getElementById('card-payment-form');
    
    function toggleCardPayment() {
        cardPaymentForm.style.display = paymentOnline.checked ? 'block' : 'none';
        
        // Mettre à jour les champs requis
        const cardInputs = cardPaymentForm.querySelectorAll('input');
        cardInputs.forEach(input => {
            input.required = paymentOnline.checked;
        });
    }
    
    paymentOnline.addEventListener('change', toggleCardPayment);
    paymentOnplace.addEventListener('change', toggleCardPayment);
    toggleCardPayment(); // Initialiser l'état
    
    // Validation des formulaires
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function showError(element, message) {
        const errorElement = document.getElementById(`${element.id}-error`);
        errorElement.textContent = message;
        errorElement.style.display = 'block';
        element.classList.add('error');
    }
    
    function hideError(element) {
        const errorElement = document.getElementById(`${element.id}-error`);
        errorElement.style.display = 'none';
        element.classList.remove('error');
    }
    
    // Validation du formulaire de connexion
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        let isValid = true;
        
        // Validation email
        if (!validateEmail(loginEmail.value)) {
            showError(loginEmail, 'Veuillez entrer une adresse email valide');
            isValid = false;
        } else {
            hideError(loginEmail);
        }
        
        // Validation mot de passe
        if (loginPassword.value.length < 6) {
            showError(loginPassword, 'Le mot de passe doit contenir au moins 6 caractères');
            isValid = false;
        } else {
            hideError(loginPassword);
        }
        
        if (isValid) {
            // Soumettre le formulaire (simulation)
            console.log('Formulaire de connexion soumis');
        }
    });
    
    // Validation du formulaire d'inscription
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        let isValid = true;
        
        // Validation email
        if (!validateEmail(registerEmail.value)) {
            showError(registerEmail, 'Veuillez entrer une adresse email valide');
            isValid = false;
        } else {
            hideError(registerEmail);
        }
        
        // Validation mot de passe
        if (registerPassword.value.length < 6) {
            showError(registerPassword, 'Le mot de passe doit contenir au moins 6 caractères');
            isValid = false;
        } else {
            hideError(registerPassword);
        }
        
        // Validation confirmation mot de passe
        if (registerPassword.value !== registerConfirmPassword.value) {
            showError(registerConfirmPassword, 'Les mots de passe ne correspondent pas');
            isValid = false;
        } else {
            hideError(registerConfirmPassword);
        }
        
        if (isValid) {
            // Soumettre le formulaire (simulation)
            console.log('Formulaire d\'inscription soumis');
            switchTab('login'); // Basculer vers l'onglet de connexion
        }
    });
    
    // Gestion de la commande
    const orderForm = document.getElementById('order-form');
    const confirmationSection = document.getElementById('confirmation');
    const newOrderBtn = document.getElementById('new-order-btn');
    
    orderForm.addEventListener('submit', function(e) {
        e.preventDefault();
        let isValid = true;
        
        // Validation des champs requis
        const requiredFields = orderForm.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                showError(field, 'Ce champ est obligatoire');
                isValid = false;
            } else {
                hideError(field);
            }
        });
        
        // Validation spécifique du téléphone
        const phoneRegex = /^[0-9]{10}$/;
        if (!phoneRegex.test(telephone.value)) {
            showError(telephone, 'Veuillez entrer un numéro de téléphone valide (10 chiffres)');
            isValid = false;
        }
        
        if (isValid) {
            // Afficher la confirmation
            orderForm.classList.add('hidden');
            confirmationSection.classList.remove('hidden');
            
            // Faire défiler vers la confirmation
            confirmationSection.scrollIntoView({ behavior: 'smooth' });
        }
    });
    
    // Réinitialiser pour une nouvelle commande
    newOrderBtn.addEventListener('click', function() {
        confirmationSection.classList.add('hidden');
        orderForm.classList.remove('hidden');
        orderForm.reset();
        toggleCardPayment(); // Réinitialiser l'affichage du paiement
        
        // Faire défiler vers le haut
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});