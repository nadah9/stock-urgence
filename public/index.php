<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Augmenter la mémoire pour éviter les erreurs fatales
ini_set('memory_limit', '1024M');

define('LARAVEL_START', microtime(true));

// Détecter si l'application est en mode maintenance
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Charger l'autoloader Composer
require __DIR__.'/../vendor/autoload.php';

// Démarrer l'application Laravel et traiter la requête
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
