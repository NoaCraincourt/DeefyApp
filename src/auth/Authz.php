<?php
declare(strict_types=1);

namespace IUT\deefy\auth;

use IUT\deefy\exception\AuthnException;
use IUT\deefy\repository\DeefyRepository;

class Authz {
    
    /**
     * Vérifie que l'utilisateur connecté possède le rôle attendu
     * @param int $expectedRole Le rôle attendu (ex: 100 pour ADMIN)
     * @return bool True si l'utilisateur a le bon rôle
     * @throws AuthnException Si l'utilisateur n'est pas connecté ou n'a pas le bon rôle
     */
    public static function checkRole(int $expectedRole): bool {
        $user = AuthnProvider::getSignedInUser();
        
        if ($user['role'] !== $expectedRole) {
            throw new AuthnException("Vous n'avez pas les droits suffisants pour effectuer cette action");
        }
        
        return true;
    }
    
    /**
     * Vérifie que la playlist appartient à l'utilisateur connecté ou que l'utilisateur est admin
     * @param int $playlistId L'ID de la playlist à vérifier
     * @return bool True si l'utilisateur a le droit d'accéder à la playlist
     * @throws AuthnException Si l'utilisateur n'est pas connecté ou n'a pas accès à la playlist
     */
    public static function checkPlaylistOwner(int $playlistId): bool {
        $user = AuthnProvider::getSignedInUser();
        
        // Si l'utilisateur est admin (rôle 100), il a accès à tout
        if ($user['role'] === 100) {
            return true;
        }
        
        // Sinon, vérifier que la playlist appartient à l'utilisateur
        $repo = DeefyRepository::getInstance();
        $pdo = $repo->getPdo();
        
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) as count FROM user2playlist 
             WHERE id_user = ? AND id_pl = ?"
        );
        $stmt->execute([$user['id'], $playlistId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($result['count'] == 0) {
            throw new AuthnException("Vous n'avez pas accès à cette playlist");
        }
        
        return true;
    }
}
?>
