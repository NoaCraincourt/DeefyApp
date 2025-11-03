<?php

namespace IUT\deefy\entity;

class AlbumTrack extends AudioTrack {
    
    public string $artist = '';
    public string $album = '';
    public int $year = 0;
    public int $trackNumber = 1;
    
    public function __construct(string $title, string $filename, string $album = '', int $trackNumber = 1) {
        parent::__construct($title, $filename);
        $this->album = $album;
        $this->trackNumber = $trackNumber;
    }
    
    public function setArtist(string $artist): void {
        $this->artist = $artist;
    }
    
    public function getArtist(): string {
        return $this->artist;
    }
    
    public function setAlbum(string $album): void {
        $this->album = $album;
    }
    
    public function getAlbum(): string {
        return $this->album;
    }
    
    public function setYear(int $year): void {
        $this->year = $year;
    }
    
    public function getYear(): int {
        return $this->year;
    }
    
    public function setTrackNumber(int $number): void {
        $this->trackNumber = $number;
    }
    
    public function getTrackNumber(): int {
        return $this->trackNumber;
    }
}
?>
