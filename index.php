<?php

require_once 'vendor/autoload.php';

// Démarrer la session AVANT toute sortie HTML
session_start();

use IUT\deefy\repository\DeefyRepository;
use IUT\deefy\dispatch\Dispatcher;

// Configuration de la base de données 
DeefyRepository::setConfig(__DIR__ . '/config/deefy.db.ini');

// Lancer le dispatcher
$dispatcher = new Dispatcher();
$dispatcher->run();

?>