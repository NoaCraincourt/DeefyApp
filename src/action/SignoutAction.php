<?php

namespace IUT\deefy\action;

class SignoutAction extends Action {
    public function execute(): string {
        // Détruire la session
        if (isset($_SESSION['user'])) {
            unset($_SESSION['user']);
        }
        session_destroy();
        
        // Supprimer le cookie en le rendant expiré
        if (isset($_COOKIE['user'])) {
            setcookie('user', '', time() - 3600, '/');
            unset($_COOKIE['user']);
        }
        
        // Message de confirmation
        return <<<HTML
        <div class="success-container">
            <h2>Déconnexion réussie !</h2>
            <p>Vous avez été déconnecté avec succès.</p>
            <a href="?action=default" class="btn">Retour à l'accueil</a>
        </div>
        HTML;
    }
}


?>