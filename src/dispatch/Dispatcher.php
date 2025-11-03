<?php

namespace IUT\deefy\dispatch;

use IUT\deefy\action\DefaultAction;
use IUT\deefy\action\DisplayPlaylistAction;
use IUT\deefy\action\AddPodcastTrackAction;
use IUT\deefy\action\AddPlaylistAction;
use IUT\deefy\action\AddUserAction;
use IUT\deefy\action\DisplayAllPlaylistsAction;
use IUT\deefy\action\ViewPlaylistAction;
use IUT\deefy\action\SelectPlaylistAction;
use IUT\deefy\action\SigninAction;
use IUT\deefy\action\SignoutAction;
use IUT\deefy\action\AddAlbumTrackAction;

class Dispatcher {

    private string $action;

    public function __construct() {
        $this->action = $_GET['action'] ?? 'default';
    }

    public function run(): void {
        $actionObj = match($this->action) {
            'playlist', 'display-playlist' => new DisplayPlaylistAction(),
            'playlists', 'display-all-playlists' => new DisplayAllPlaylistsAction(),
            'view-playlist' => new ViewPlaylistAction(),
            'select-playlist' => new SelectPlaylistAction(),
            'add-playlist' => new AddPlaylistAction(),
            'add-album-track' => new AddAlbumTrackAction(),
            'add-podcast-track', 'add-track' => new AddPodcastTrackAction(),
            'add-user' => new AddUserAction(),
            'signin' => new SigninAction(),
            'signout' => new SignoutAction(),
            default => new DefaultAction()
        }; 

        $html = $actionObj->execute();
        $this->renderPage($html);
    }

    private function renderPage(string $html): void {
        // Vérifier si l'utilisateur est connecté
        $userInfo = '';
        if (isset($_SESSION['user'])) {
            $email = htmlspecialchars($_SESSION['user']['email']);
            $userInfo = "<div style='text-align: right; padding: 10px 40px; background: var(--gray-dark); color: var(--primary);'>
                            Connecté en tant que: <strong>$email</strong>
                         </div>";
        }

        echo <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Deefy - Gestion de Playlists</title>
            <link rel="stylesheet" href="src/dispatch/css/style.css">
        </head>
        <body>
            <header>
                <h1>🎵 Deefy</h1>
                $userInfo
                <nav>
                    <ul>
                        <li><a href="?action=default">Accueil</a></li>
                        <li><a href="?action=playlists">Playlists</a></li>
                        <li><a href="?action=add-playlist">Nouvelle Playlist</a></li>
                        <li><a href="?action=signin">Connexion</a></li>
                        <li><a href="?action=add-user">Inscription</a></li>
                        <li><a href="?action=signout">Déconnexion</a></li>
                    </ul>
                </nav>
            </header>
            
            <main>
                $html
            </main>
            
            <footer>
                <p>&copy; 2025 Deefy - Votre gestionnaire de playlists musicales</p>
            </footer>
        </body>
        </html>
        HTML;
    }
}


?>