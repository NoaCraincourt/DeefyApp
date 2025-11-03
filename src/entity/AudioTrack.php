<?php

namespace IUT\deefy\entity;

abstract class AudioTrack {
    
    public int $id = 0;
    public string $title;
    public string $filename;
    public string $author = '';
    public int $duration = 0;
    public string $genre = '';
    
    public function __construct(string $title, string $filename) {
        $this->title = $title;
        $this->filename = $filename;
    }
    
    public function getDuration(): int {
        return $this->duration;
    }
    
    public function setDuration(int $duration): void {
        $this->duration = $duration;
    }
    
    public function getTitle(): string {
        return $this->title;
    }
    
    public function getFilename(): string {
        return $this->filename;
    }
    
    public function setGenre(string $genre): void {
        $this->genre = $genre;
    }
    
    public function getGenre(): string {
        return $this->genre;
    }
}
?>
