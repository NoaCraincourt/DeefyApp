<?php
declare(strict_types=1);

namespace IUT\deefy\render;

use IUT\deefy\entity\AudioList;

class AudioListRenderer implements RenderInterface {
    private AudioList $audioList;

    public function __construct(AudioList $audioList) {
        $this->audioList = $audioList;
    }

    public function render(int $selector): string {
        $tracksRender = "";
        foreach ($this->audioList->getTracks() as $track) {
            $tracksRender .= "<li>" . htmlspecialchars($track->title) . "</li>";
        }
        
        return sprintf(
            '<h3>%s</h3><ul>%s</ul><p>%d piste(s) - %d secondes</p>',
            htmlspecialchars($this->audioList->getName()),
            $tracksRender,
            $this->audioList->getTrackCount(),
            $this->audioList->getDuration()
        );
    }
}


?>