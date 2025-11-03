<?php

namespace IUT\deefy\action;

use IUT\deefy\repository\DeefyRepository;

class ViewPlaylistAction extends Action {
    
    public function execute(): string {
        try {
            $playlistId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            
            if ($playlistId <= 0) {
                return "<p>Erreur : ID de playlist invalide.</p>";
            }
            
            $repository = DeefyRepository::getInstance();
            $playlist = $repository->findPlaylistById($playlistId);
            
            if (!$playlist) {
                return "<p>Erreur : Playlist introuvable.</p>";
            }
            
            $_SESSION['current_playlist'] = $playlist->nom;
            $_SESSION['current_playlist_id'] = $playlist->id;
            
            $tracksHtml = "";
            if ($playlist->getTrackCount() === 0) {
                $tracksHtml = "<p><em>Aucune piste dans cette playlist.</em></p>";
            } else {
                foreach ($playlist->getTracks() as $track) {
                    $title = htmlspecialchars($track->title);
                    $author = htmlspecialchars($track->author ?? 'Inconnu');
                    $duration = $track->duration;
                    $filename = htmlspecialchars($track->filename ?? '');
                    $audioPlayer = !empty($filename) && file_exists($filename) ? 
                        "<audio controls><source src=\"$filename\" type=\"audio/mpeg\"></audio>" : 
                        "";
                    
                    $tracksHtml .= <<<HTML
                    <div class="track">
                        <p><strong>$title</strong> par $author ($duration s)</p>
                        $audioPlayer
                    </div>
                    HTML;
                }
            }
            
            $trackCount = $playlist->getTrackCount();
            $totalDuration = $playlist->getDuration();
            $minutes = floor($totalDuration / 60);
            $seconds = $totalDuration % 60;
            $playlistName = htmlspecialchars($playlist->nom);
            
            return <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
                <title>$playlistName</title>
                <link rel="stylesheet" href="style.css">
            </head>
            <body>
                <h1>$playlistName</h1>
                <p>$trackCount piste(s) • Durée totale: {$minutes}min {$seconds}s</p>
                
                $tracksHtml
                
                <div class="actions">
                    <a href="?action=add-album-track&id=$playlistId">Ajouter une piste d'album</a>
                    <a href="?action=add-podcast-track&id=$playlistId">Ajouter une piste podcast</a>
                    <a href="?action=display-all-playlists">Retour aux playlists</a>
                </div>
            </body>
            </html>
            HTML;
            
        } catch (\Exception $e) {
            return "<p>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}


?>
