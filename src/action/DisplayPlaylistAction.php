<?php
declare(strict_types=1);

namespace IUT\deefy\action;

use IUT\deefy\repository\DeefyRepository;
use IUT\deefy\render\AudioListRenderer;
use IUT\deefy\auth\Authz;
use IUT\deefy\exception\AuthnException;

class DisplayPlaylistAction extends Action {
    
    public function execute(): string {
        $html = '';
        
        if ($this->http_method === 'GET') {
            try {
                // Récupérer l'ID de la playlist depuis les paramètres GET
                if (!isset($_GET['id'])) {
                    return '<div class="error">Aucune playlist spécifiée</div>';
                }
                
                $playlistId = (int) $_GET['id'];
                
                // Vérifier les autorisations d'accès
                Authz::checkPlaylistOwner($playlistId);
                
                // Récupérer la playlist depuis la base de données
                $repo = DeefyRepository::getInstance();
                $playlist = $repo->findPlaylistById($playlistId);
                
                if (!$playlist) {
                    return '<div class="error">Playlist non trouvée</div>';
                }
                
                // Afficher la playlist avec le renderer
                $renderer = new AudioListRenderer($playlist);
                $renderedPlaylist = $renderer->render(2); // Mode détaillé
                
                // Calculer les statistiques
                $tracks = $playlist->getTracks();
                $trackCount = count($tracks);
                $totalDuration = array_reduce($tracks, fn($sum, $track) => $sum + $track->duration, 0);
                $minutes = floor($totalDuration / 60);
                $seconds = $totalDuration % 60;
                
                // Afficher les tracks avec lecteurs audio
                $tracksHtml = "";
                foreach ($tracks as $track) {
                    $title = htmlspecialchars($track->title);
                    $author = htmlspecialchars($track->author ?? 'Inconnu');
                    $duration = $track->duration;
                    $filename = htmlspecialchars($track->filename ?? '');
                    
                    $audioPlayer = !empty($filename) && file_exists($filename) 
                        ? "<audio controls src='" . htmlspecialchars($filename) . "'></audio>" 
                        : "";
                    
                    $tracksHtml .= "
                        <div class='track-item'>
                            <div class='track-info'>
                                <div class='track-title'>{$title}</div>
                                <div class='track-meta'>{$author} • {$duration}s</div>
                            </div>
                            {$audioPlayer}
                        </div>
                    ";
                }
                
                $playlistName = htmlspecialchars($playlist->nom);
                
                $html = "
                    <div class='playlist-container'>
                        <h2>Playlist: {$playlistName}</h2>
                        <div class='playlist-stats'>
                            {$trackCount} piste(s) • Durée totale: {$minutes}min {$seconds}s
                        </div>
                        <div class='tracks-list'>
                            {$tracksHtml}
                        </div>
                    </div>
                ";
                
            } catch (AuthnException $e) {
                $html = "<div class='error'>" . htmlspecialchars($e->getMessage()) . "</div>";
                $html .= "<p><a href='?action=signin'>Se connecter</a></p>";
            } catch (\Exception $e) {
                $html = "<div class='error'>Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
        
        return $html;
    }
}


?>
