<?php

namespace IUT\deefy\action;

use IUT\deefy\entity\AlbumTrack;
use IUT\deefy\repository\DeefyRepository;

class AddAlbumTrackAction extends Action {
    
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
        
        // Charger la playlist pour connaître son nom
        try {
            $repository = DeefyRepository::getInstance();
            $playlist = $repository->findPlaylistById($playlistId);
            
            if (!$playlist) {
                return "<p>Erreur : Playlist introuvable.</p>";
            }
            
            $playlistName = htmlspecialchars($playlist->nom);
        } catch (\Exception $e) {
            return "<p>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        
        return 
            <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
                <title>Ajouter une Piste d'Album</title>
                <link rel="stylesheet" href="src/dispatch/css/style.css">
            </head>
            <body>
                <h1>Ajouter une Piste d'Album</h1>
                <p>Album : <strong>$playlistName</strong></p>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="playlist_id" value="$playlistId">
                    
                    <label>Titre :</label>
                    <input type="text" name="track_title" placeholder="Titre de la piste" required>
                    
                    <label>Artiste :</label>
                    <input type="text" name="track_artist" placeholder="Artiste" required>
                    
                    <label>Année :</label>
                    <input type="number" name="track_year" min="1900" max="2025" required>
                    
                    <label>Genre :</label>
                    <input type="text" name="track_genre" placeholder="Genre (optionnel)">
                    
                    <label>Numéro de piste :</label>
                    <input type="number" name="track_number" min="1" value="1">
                    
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
            
            // Charger la playlist pour récupérer son nom (qui devient le nom de l'album)
            $repository = DeefyRepository::getInstance();
            $playlist = $repository->findPlaylistById($playlistId);
            
            if (!$playlist) {
                return "<p>Erreur : Playlist introuvable.</p>";
            }
            
            $albumName = $playlist->nom;
            
            // Filtrer les données
            $title = filter_var($_POST['track_title'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $artist = filter_var($_POST['track_artist'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $year = filter_var($_POST['track_year'] ?? 0, FILTER_VALIDATE_INT);
            $duration = filter_var($_POST['track_duration'] ?? 0, FILTER_VALIDATE_INT);
            $genre = filter_var($_POST['track_genre'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $trackNumber = filter_var($_POST['track_number'] ?? 1, FILTER_VALIDATE_INT);
            
            // Validations
            if (empty(trim($title)) || empty(trim($artist))) {
                return "<p>Erreur : Le titre et l'artiste sont obligatoires.</p>";
            }
            
            if (!$duration || $duration <= 0) {
                return "<p>Erreur : La durée doit être un nombre positif.</p>";
            }
            
            if (!$year || $year < 1900 || $year > 2025) {
                return "<p>Erreur : L'année doit être valide.</p>";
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
                $randomName = uniqid('album_', true) . '.mp3';
                $destination = $audioDir . $randomName;
                
                if (move_uploaded_file($fileTmpName, $destination)) {
                    $filename = 'audio/' . $randomName;
                } else {
                    return "<p>Erreur : Échec de l'upload du fichier.</p>";
                }
            }
            
            // Créer l'AlbumTrack avec le nom de la playlist comme album
            $track = new AlbumTrack($title, $filename, $albumName, $trackNumber);
            $track->setArtist($artist);
            $track->setYear($year);
            $track->setDuration($duration);
            if (!empty($genre)) {
                $track->setGenre($genre);
            }
            
            // Sauvegarder la track en BD
            $savedTrack = $repository->saveAlbumTrack($track);
            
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
