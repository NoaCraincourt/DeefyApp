<?php

namespace IUT\deefy\entity;

abstract class AudioList {
    
    protected string $nom;
    protected array $tracks = [];
    private int $trackCount = 0;
    private int $duration = 0;
    
    public function __construct(string $nom, AudioTrack ...$tracks) {
        $this->nom = $nom;
        if (!empty($tracks)) {
            $this->addTracks(...$tracks);
        }
    }
    
    abstract public function addTracks(AudioTrack ...$tracks): void;
    abstract public function removeTrack(AudioTrack $track): void;
    
    public function getTracks(): array {
        return $this->tracks;
    }
    
    public function getTrackCount(): int {
        return $this->trackCount;
    }
    
    protected function countTracks(): void {
        $this->trackCount = count($this->tracks);
    }
    
    public function getDuration(): int {
        return $this->duration;
    }
    
    protected function duration(): void {
        $this->duration = 0;
        foreach ($this->tracks as $track) {
            $this->duration += $track->getDuration();
        }
    }
}
?>
