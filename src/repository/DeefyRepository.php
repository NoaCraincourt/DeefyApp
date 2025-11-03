<?php

namespace IUT\deefy\repository;

use IUT\deefy\entity\{Playlist, AudioTrack, AlbumTrack, PodcastTrack};

class DeefyRepository {
    
    private static ?self $instance = null;
    private static ?array $config = null;
    private \PDO $pdo;
    
    private function __construct(array $conf) {
        $dsn = "mysql:host=" . $conf['host'] . 
               ";dbname=" . $conf['dbname'] . 
               ";charset=utf8";
        $this->pdo = new \PDO($dsn, $conf['user'], $conf['password']);
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }
    
    public static function setConfig(string $file): void {
        self::$config = parse_ini_file($file);
        if (!self::$config) {
            throw new \Exception("Erreur lors du chargement du fichier de configuration");
        }
    }
    
    public static function getInstance(): DeefyRepository {
        if (is_null(self::$instance)) {
            if (is_null(self::$config)) {
                throw new \Exception("Configuration non définie. Appelez setConfig() d'abord.");
            }
            self::$instance = new DeefyRepository(self::$config);
        }
        return self::$instance;
    }
    
    public function findAllPlaylists(): array {
        $stmt = $this->pdo->query("SELECT id, nom FROM playlist");
        $playlists = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $pl = new Playlist($row['nom']);
            $pl->id = $row['id'];
            $playlists[] = $pl;
        }
        return $playlists;
    }
    
    public function findAllPlaylistsByUser(int $userId): array {
        $stmt = $this->pdo->prepare(
            "SELECT p.id, p.nom FROM playlist p
            INNER JOIN user2playlist u2p ON p.id = u2p.id_pl
            WHERE u2p.id_user = ?"
        );
        $stmt->execute([$userId]);
        $playlists = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $playlist = $this->findPlaylistById($row['id']);
            if ($playlist) {
                $playlists[] = $playlist;
            }
        }
        return $playlists;
    }
    
    public function saveEmptyPlaylist(Playlist $playlist, int $userId): Playlist {
        $stmt = $this->pdo->prepare("INSERT INTO playlist (nom) VALUES (?)");
        $stmt->execute([$playlist->nom]);
        $playlist->id = (int) $this->pdo->lastInsertId();
        
        $stmt = $this->pdo->prepare("INSERT INTO user2playlist (id_user, id_pl) VALUES (?, ?)");
        $stmt->execute([$userId, $playlist->id]);
        
        return $playlist;
    }
    
    public function savePodcastTrack(PodcastTrack $track): PodcastTrack {
        $stmt = $this->pdo->prepare(
            "INSERT INTO track (titre, genre, duree, filename, type, auteur_podcast, date_posdcast)
            VALUES (?, ?, ?, ?, 'P', ?, ?)"
        );

        $stmt->execute([
            $track->title,
            $track->genre,
            $track->duration,
            $track->filename,
            $track->author,
            !empty($track->date) ? $track->date : null
        ]);

        $track->id = (int) $this->pdo->lastInsertId();
        return $track;


    }

    
    public function saveAlbumTrack(AlbumTrack $track): AlbumTrack {
        $stmt = $this->pdo->prepare(
            "INSERT INTO track (titre, genre, duree, filename, type, artiste_album, titre_album, annee_album, numero_album)
            VALUES (?, ?, ?, ?, 'A', ?, ?, ?, ?)"
        );


        $stmt->execute([
            $track->title,
            $track->genre,
            $track->duration,
            $track->filename,
            $track->artist,
            $track->album,
            $track->year,
            $track->trackNumber
        ]);



        $track->id = (int) $this->pdo->lastInsertId();
        return $track;
    }
    
    public function saveTrack(AudioTrack $track): AudioTrack {
        if ($track instanceof AlbumTrack) {
            return $this->saveAlbumTrack($track);
        } elseif ($track instanceof PodcastTrack) {
            return $this->savePodcastTrack($track);
        } else {
            throw new \InvalidArgumentException("Type de track non supporté");
        }
    }
    
    public function addTrackToPlaylist(int $playlistId, int $trackId): void {
        $stmt = $this->pdo->prepare(
            "SELECT COALESCE(MAX(no_piste_dans_liste), 0) + 1 as next_position
            FROM playlist2track WHERE id_pl = ?"
        );
        $stmt->execute([$playlistId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        $position = $result['next_position'] ?? 1;
        
        $stmt = $this->pdo->prepare(
            "INSERT INTO playlist2track (id_pl, id_track, no_piste_dans_liste)
            VALUES (?, ?, ?)"
        );
        $stmt->execute([$playlistId, $trackId, $position]);
    }
    
    public function findPlaylistById(int $id): ?Playlist {
        $stmt = $this->pdo->prepare("SELECT id, nom FROM playlist WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$row) {
            return null;
        }
        
        $stmt = $this->pdo->prepare(
            "SELECT t.* FROM track t
            INNER JOIN playlist2track p2t ON t.id = p2t.id_track
            WHERE p2t.id_pl = ?
            ORDER BY p2t.no_piste_dans_liste"
        );
        $stmt->execute([$id]);
        $tracks = [];
        
        while ($trackRow = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            if ($trackRow['type'] === 'A') {
                $track = new AlbumTrack(
                    $trackRow['titre'],
                    $trackRow['filename'],
                    $trackRow['titre_album'] ?? '',
                    (int)($trackRow['numero_album'] ?? 1)
                );
                $track->artist = $trackRow['artiste_album'] ?? '';
                $track->year = (int)($trackRow['annee_album'] ?? 0);
            } else {
                $track = new PodcastTrack(
                    $trackRow['titre'],
                    $trackRow['filename']
                );
                $track->author = $trackRow['auteur_podcast'] ?? '';
                $track->date = $trackRow['date_posdcast'] ?? '';
            }
            
            $track->id = (int)$trackRow['id'];
            $track->genre = $trackRow['genre'] ?? '';
            $track->duration = (int)$trackRow['duree'];
            $tracks[] = $track;
        }
        
        $playlist = new Playlist($row['nom'], ...$tracks);
        $playlist->id = (int)$row['id'];
        return $playlist;
    }
    
    public function getPdo(): \PDO {
        return $this->pdo;
    }
}


?>
