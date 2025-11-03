<?php

namespace IUT\deefy\entity;

class PodcastTrack extends AudioTrack {
    
    public string $date = '';
    
    public function setAuthor(string $author): void {
        $this->author = $author;
    }
    
    public function getAuthor(): string {
        return $this->author;
    }
    
    public function setDate(string $date): void {
        $this->date = $date;
    }
    
    public function getDate(): string {
        return $this->date;
    }
}
?>
