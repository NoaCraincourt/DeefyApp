<?php

namespace IUT\deefy\action;

use IUT\deefy\repository\DeefyRepository;

class DisplayAllPlaylistsAction extends Action {
    
    public function execute(): string {
        try {
            if (!isset($_SESSION['user']['id'])) {
                return "<p>Erreur : Vous devez être connecté</p>";
            }
            
            $userId = $_SESSION['user']['id'];
            $repository = DeefyRepository::getInstance();
            $playlists = $repository->findAllPlaylistsByUser($userId);
            
            $_SESSION['playlists'] = [];
            foreach ($playlists as $playlist) {
                $_SESSION['playlists'][$playlist->nom] = $playlist;
            }
            
            if (empty($playlists)) {
                return 
                    <<<HTML
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Mes Playlists</title>
                        <link rel="stylesheet" href="src/dispatch/css/style.css">
                    </head>
                    <body>
                        <h1>Mes Playlists</h1>
                        <p>Aucune playlist créée pour le moment.</p>
                        <a href="?action=add-playlist">Créer ma première playlist <style>a { color : green; }</style></a>
                    </body>
                    </html>
                    HTML;
                }
                    
                $playlistsHtml = "";
                foreach ($playlists as $playlist) {
                    $trackCount = $playlist->getTrackCount();
                    $totalDuration = $playlist->getDuration();
                    $minutes = floor($totalDuration / 60);
                    $seconds = $totalDuration % 60;
                    $isCurrent = isset($_SESSION['current_playlist_id']) && $_SESSION['current_playlist_id'] === $playlist->id ? 'Actuelle' : '';
                    $playlistName = htmlspecialchars($playlist->nom);
                    
                    $playlistsHtml .= <<<HTML
                    <div class="playlist-item">
                        <h3>$playlistName $isCurrent</h3>
                        <p>$trackCount piste(s) • {$minutes}min {$seconds}s</p>
                        <a href="?action=view-playlist&id={$playlist->id}">Voir</a>
                    </div>
                    HTML;
                }
                    
                return <<<HTML
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Mes Playlists</title>
                    <link rel="stylesheet" href="src/dispatch/css/style.css">
                </head>
                <body>
                    <h1>Mes Playlists</h1>
                    <a href="?action=add-playlist">Créer une nouvelle playlist <style>a { color : green; }</style></a>
                    $playlistsHtml
                </body>
                </html>
                HTML;

        } catch (\Exception $e) {
            return "<p>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
    
}



?>
