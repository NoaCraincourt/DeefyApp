<?php

declare(strict_types=1);

namespace IUT\deefy\action;

class SelectPlaylistAction extends Action {
    protected function get(): string {
        $playlistName = filter_var($_GET['name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        
        if (empty($playlistName) || 
            !isset($_SESSION['playlists'][$playlistName])) {
            return <<<HTML
                <p class='error'>Playlist introuvable.</p>
                <a href="?action=playlists">Retour aux playlists</a>
            HTML;
        }

        $_SESSION['current_playlist'] = $playlistName;
        
        header("Location: ?action=add-track");
        exit();
    }
}


?>