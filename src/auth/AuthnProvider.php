<?php

namespace IUT\deefy\auth;

use IUT\deefy\exception\AuthnException;
use IUT\deefy\repository\DeefyRepository;

class AuthnProvider {
    
    /**
     * Méthode d'authentification
     * Vérifie les credentials d'un utilisateur
     * 
     * @param string $email L'email de l'utilisateur
     * @param string $password Le mot de passe en clair
     * @return array Les données de l'utilisateur (id, email, role)
     * @throws AuthnException En cas d'échec de l'authentification
     */
    public static function signin(string $email, string $password): array {
        $repo = DeefyRepository::getInstance();
        $pdo = $repo->getPdo();
        
        // Récupérer l'utilisateur par email
        $stmt = $pdo->prepare("SELECT id, email, passwd, role FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Vérifier si l'utilisateur existe
        if (!$user) {
            throw new AuthnException("Identifiants invalides");
        }
        
        // Vérifier le mot de passe avec password_verify
        if (!password_verify($password, $user['passwd'])) {
            throw new AuthnException("Identifiants invalides");
        }
        
        // Retourner les données de l'utilisateur (sans le mot de passe)
        return [
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
    }
    
    /**
     * Méthode d'inscription
     * Enregistre un nouvel utilisateur dans la base de données
     * 
     * @param string $email L'email du nouvel utilisateur
     * @param string $password Le mot de passe en clair
     * @return array Les données du nouvel utilisateur
     * @throws AuthnException En cas d'erreur lors de l'inscription
     */
    public static function register(string $email, string $password): array {
        $repo = DeefyRepository::getInstance();
        $pdo = $repo->getPdo();
        
        // 1. Contrôler la qualité du mot de passe (longueur mini 10)
        if (strlen($password) < 10) {
            throw new AuthnException("Le mot de passe doit contenir au moins 10 caractères");
        }
        
        // 2. Vérifier qu'il n'existe pas déjà un compte avec cet identifiant
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new AuthnException("Un compte existe déjà avec cet email");
        }
        
        // 3. Encoder le mot de passe avec bcrypt (même paramètres que la base)
        // Par défaut, password_hash utilise PASSWORD_DEFAULT qui utilise bcrypt
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // 4. Insérer le nouvel utilisateur dans la base avec le rôle 1
        $stmt = $pdo->prepare("INSERT INTO user (email, passwd, role) VALUES (?, ?, 1)");
        $stmt->execute([$email, $hashedPassword]);
        
        $userId = (int) $pdo->lastInsertId();
        
        return [
            'id' => $userId,
            'email' => $email,
            'role' => 1
        ];
    }

    /**
     * Retourne l'utilisateur authentifié stocké en session
     * @return array Les données de l'utilisateur connecté
     * @throws AuthnException Si aucun utilisateur n'est authentifié
     */
    public static function getSignedInUser(): array {
        if (!isset($_SESSION['user'])) {
            throw new AuthnException("Vous devez être connecté pour accéder à cette ressource");
        }
        return $_SESSION['user'];
    }



}



?>