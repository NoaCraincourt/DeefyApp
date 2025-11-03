<?php

namespace IUT\deefy\action;

use IUT\deefy\entity\Playlist;
use IUT\deefy\repository\DeefyRepository;

class AddPlaylistAction extends Action {
    
    public function execute(): string {
        if ($this->http_method === 'GET') {
            return $this->get();
        } else {
            return $this->post();
        }
    }
    
    protected function get(): string {
        return 
            <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
                <title>Créer une Playlist</title>
                <link rel="stylesheet" href="src/dispatch/css/style.css">
            </head>
            <body>
                <h1>Créer une Playlist</h1>
                <form method="POST">
                    <input type="text" name="playlist_name" placeholder="Nom de la playlist" required>
                    <button type="submit">Créer</button>
                </form>
                <a href="?action=display-all-playlists">Retour aux playlists <style>a { color : green; }</style></a>
            </body>
            </html>
        HTML;
    }
    
    protected function post(): string {
        $name = filter_var($_POST['playlist_name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        
        if (empty(trim($name))) {
            return "<p>Erreur : Le nom de la playlist ne peut pas être vide.</p>";
        }
        
        try {
            if (!isset($_SESSION['user']['id'])) {
                return "<p>Erreur : Vous devez être connecté.</p>";
            }
            
            $userId = $_SESSION['user']['id'];
            $playlist = new Playlist($name);
            
            $repository = DeefyRepository::getInstance();
            $savedPlaylist = $repository->saveEmptyPlaylist($playlist, $userId);
            
            if (!isset($_SESSION['playlists'])) {
                $_SESSION['playlists'] = [];
            }
            
            $_SESSION['playlists'][$name] = $savedPlaylist;
            $_SESSION['current_playlist'] = $name;
            $_SESSION['current_playlist_id'] = $savedPlaylist->id;
            
            return 
                <<<HTML
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Playlist créée</title>
                    <link rel="stylesheet" href="src/dispatch/css/style.css">
                </head>
                <body>
                    <h1>Playlist créée !</h1>
                    <p>Playlist '<strong>$name</strong>' créée avec succès.</p>
                    <a href="?action=display-all-playlists">Retour aux playlists <style>a { color : green; }</style></a>
                </body>
                </html>
            HTML;

        } catch (\Exception $e) {
            return "<p>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
        }


    }


}



?>
