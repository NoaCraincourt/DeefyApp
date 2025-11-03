<?php

require_once  __DIR__ . '/vendor/autoload.php';

\IUT\deefy\repository\DeefyRepository::setConfig(__DIR__ . '/config/deefy.db.ini');

$repo = \IUT\deefy\repository\DeefyRepository::getInstance();

$playlists = $repo->findAllPlaylists();
foreach ($playlists as $pl) {
    print "playlist  : " . $pl->nom . ":". $pl->id . "\n";
}


$pl = new \IUT\deefy\Entity\PlayList('test');
$pl = $repo->saveEmptyPlaylist($pl);
print "playlist  : " . $pl->nom . ":". $pl->id . "\n";

$track = new \IUT\deefy\Entity\PodcastTrack('test', 'test.mp3', 'auteur', '2021-01-01', 10, 'genre');
$track = $repo->savePodcastTrack($track);
print "track 2 : " . $track->titre . ":". get_class($track). "\n";
$repo->addTrackToPlaylist($pl->id, $track->id);


