<?php

namespace IUT\deefy\action;

use IUT\deefy\auth\AuthnProvider;
use IUT\deefy\exception\AuthnException;

class SigninAction extends Action {
    
    public function execute(): string {
        $html = '';
        
        if ($this->http_method === 'GET') {
            // Afficher le formulaire de login
            $html = $this->displayLoginForm();
        } else {
            // POST : traiter la soumission du formulaire
            $html = $this->processLogin();
        }
        
        return $html;
    }
    
    private function displayLoginForm(): string {
        return <<<HTML
        <div class="form-container">
            <h2>Connexion</h2>
            <form method="POST" action="?action=signin">
                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit">Se connecter</button>
            </form>
            <p>Pas encore de compte ? <a href="?action=add-user">S'inscrire</a></p>
        </div>
        HTML;
    }
    
    private function processLogin(): string {
        try {
            // Récupérer les données du formulaire
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            
            // Valider les données
            if (empty($email) || empty($password)) {
                throw new AuthnException("Veuillez remplir tous les champs");
            }
            
            // Appeler la méthode signin
            $user = AuthnProvider::signin($email, $password);
            
            // En cas de succès, stocker l'utilisateur en session
            $_SESSION['user'] = $user;
            
            // Afficher un message de confirmation
            return <<<HTML
            <div class="success-message">
                <h2>Authentification réussie !</h2>
                <p>Bienvenue {$user['email']}</p>
                <p><a href="?action=default">Retour à l'accueil</a></p>
            </div>
            HTML;
            
        } catch (AuthnException $e) {
            // En cas d'échec, afficher le message d'erreur
            return <<<HTML
            <div class="error-message">
                <h2>Erreur d'authentification</h2>
                <p>{$e->getMessage()}</p>
                <p><a href="?action=signin">Réessayer</a></p>
            </div>
            HTML;
        }
    }
}


?>