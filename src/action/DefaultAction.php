<?php
declare(strict_types=1);

namespace IUT\deefy\action;

use IUT\deefy\repository\DeefyRepository;

class DefaultAction extends Action {

    protected function get(): string {
        return <<<HTML
            <div class="welcome">
                <h2>Bienvenue sur Deefy !</h2>
                <p>Votre gestionnaire de playlists et de podcasts</p>
            </div>
        HTML;
    }
    
}


?>