<?php

namespace IUT\deefy\action;

use IUT\deefy\auth\AuthnProvider;
use IUT\deefy\exception\AuthnException;

class AddUserAction extends Action {
    
    public function execute(): string {
        $html = '';
        
        if ($this->http_method === 'GET') {
            // Afficher le formulaire d'inscription
            $html = $this->displayRegistrationForm();
        } else {
            // POST : traiter l'inscription
            $html = $this->processRegistration();
        }
        
        return $html;
    }
    
    private function displayRegistrationForm(): string {
        return <<<HTML
        <div class="form-container">
            <h2>Inscription</h2>
            <form method="POST" action="?action=add-user">
                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input type="password" id="password" name="password" required 
                           minlength="10" placeholder="Au moins 10 caractères">
                </div>
                
                <div class="form-group">
                    <label for="password2">Confirmer le mot de passe :</label>
                    <input type="password" id="password2" name="password2" required>
                </div>
                
                <button type="submit">S'inscrire</button>
            </form>
            <p>Déjà un compte ? <a href="?action=signin">Se connecter</a></p>
        </div>
        HTML;
    }
    
    private function processRegistration(): string {
        try {
            // Récupérer les données du formulaire
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';
            
            // Valider les données
            if (empty($email) || empty($password) || empty($password2)) {
                throw new AuthnException("Veuillez remplir tous les champs");
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new AuthnException("L'email n'est pas valide");
            }
            
            // Vérifier que les mots de passe correspondent
            if ($password !== $password2) {
                throw new AuthnException("Les mots de passe ne correspondent pas");
            }
            
            // Appeler la méthode register
            $user = AuthnProvider::register($email, $password);
            
            // Afficher un message de succès
            return <<<HTML
            <div class="success-message">
                <h2>Inscription réussie !</h2>
                <p>Votre compte a été créé avec succès.</p>
                <p><a href="?action=signin">Se connecter</a></p>
            </div>
            HTML;
            
        } catch (AuthnException $e) {
            // En cas d'échec, afficher le message d'erreur
            return <<<HTML
            <div class="error-message">
                <h2>Erreur d'inscription</h2>
                <p>{$e->getMessage()}</p>
                <p><a href="?action=add-user">Réessayer</a></p>
            </div>
            HTML;
        }
    }
}


?>