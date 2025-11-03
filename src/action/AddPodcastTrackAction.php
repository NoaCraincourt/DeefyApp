<?php

namespace IUT\deefy\action;

use IUT\deefy\entity\PodcastTrack;
use IUT\deefy\repository\DeefyRepository;

class AddPodcastTrackAction extends Action {
    
    public function execute(): string {
        if ($this->http_method === 'GET') {
            return $this->get();
        } else {
            return $this->post();
        }
    }
    
    protected function get(): string {
        $playlistId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($playlistId <= 0) {
            return "<p>Erreur : ID de playlist invalide.</p>";
        }
        
        return <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <title>Ajouter une Piste Podcast</title>
            <link rel="stylesheet" href="src/dispatch/css/style.css">
        </head>
        <body>
            <h1>Ajouter une Piste Podcast</h1>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="playlist_id" value="$playlistId">
                
                <label>Titre :</label>
                <input type="text" name="track_title" placeholder="Titre du podcast" required>
                
                <label>Auteur :</label>
                <input type="text" name="track_author" placeholder="Auteur/Producteur" required>
                
                <label>Genre :</label>
                <input type="text" name="track_genre" placeholder="Genre (optionnel)">
                
                <label>Date de publication (optionnel) :</label>
                <input type="date" name="track_date">
                
                <label>Durée (secondes) :</label>
                <input type="number" name="track_duration" min="1" required>
                
                <label>Fichier audio (MP3) :</label>
                <input type="file" name="audiofile" accept=".mp3" required>
                
                <button type="submit">Ajouter</button>
            </form>
            <a href="?action=view-playlist&id=$playlistId">Retour</a>
        </body>
        </html>
        HTML;
    }
    
    protected function post(): string {
        try {
            $playlistId = isset($_POST['playlist_id']) ? (int)$_POST['playlist_id'] : 0;
            
            if ($playlistId <= 0) {
                return "<p>Erreur : ID de playlist invalide.</p>";
            }
            
            // Filtrer les données
            $title = filter_var($_POST['track_title'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $author = filter_var($_POST['track_author'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $duration = filter_var($_POST['track_duration'] ?? 0, FILTER_VALIDATE_INT);
            $genre = filter_var($_POST['track_genre'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $date = filter_var($_POST['track_date'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            
            // Validations
            if (empty(trim($title)) || empty(trim($author))) {
                return "<p>Erreur : Le titre et l'auteur sont obligatoires.</p>";
            }
            
            if (!$duration || $duration <= 0) {
                return "<p>Erreur : La durée doit être un nombre positif.</p>";
            }
            
            // Traiter l'upload du fichier
            $filename = 'temp.mp3';
            if (isset($_FILES['audiofile']) && $_FILES['audiofile']['error'] === UPLOAD_ERR_OK) {
                $uploadedName = $_FILES['audiofile']['name'];
                $fileType = $_FILES['audiofile']['type'];
                $fileTmpName = $_FILES['audiofile']['tmp_name'];
                $fileSize = $_FILES['audiofile']['size'];
                
                // Vérifications de sécurité
                $extension = strtolower(substr($uploadedName, -4));
                if ($extension !== '.mp3') {
                    return "<p>Erreur : Seuls les fichiers .mp3 sont acceptés.</p>";
                }
                
                if ($fileType !== 'audio/mpeg') {
                    return "<p>Erreur : Le type MIME doit être audio/mpeg.</p>";
                }
                
                if (strpos(strtolower($uploadedName), '.php') !== false) {
                    return "<p>Erreur : Les fichiers PHP ne sont pas autorisés.</p>";
                }
                
                if ($fileSize > 10 * 1024 * 1024) {
                    return "<p>Erreur : Le fichier est trop volumineux (max 10MB).</p>";
                }
                
                // Créer le répertoire audio s'il n'existe pas
                $audioDir = __DIR__ . '/../../audio/';
                if (!is_dir($audioDir)) {
                    mkdir($audioDir, 0755, true);
                }
                
                // Générer un nom aléatoire sécurisé
                $randomName = uniqid('podcast_', true) . '.mp3';
                $destination = $audioDir . $randomName;
                
                if (move_uploaded_file($fileTmpName, $destination)) {
                    $filename = 'audio/' . $randomName;
                } else {
                    return "<p>Erreur : Échec de l'upload du fichier.</p>";
                }
            }
            
            // Créer le PodcastTrack
            $track = new PodcastTrack($title, $filename);
            $track->setAuthor($author);
            $track->setDuration($duration);
            if (!empty($genre)) {
                $track->setGenre($genre);
            }
            if (!empty($date)) {
                $track->setDate($date);
            }
            
            // Sauvegarder la track en BD
            $repository = DeefyRepository::getInstance();
            $savedTrack = $repository->savePodcastTrack($track);
            
            // Ajouter la track à la playlist en BD
            $repository->addTrackToPlaylist($playlistId, $savedTrack->id);
            
            // Redirection
            header("Location: ?action=view-playlist&id=$playlistId");
            exit();
        } catch (\Exception $e) {
            return "<p>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}


?>
