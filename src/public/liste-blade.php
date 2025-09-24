<?php

require __DIR__ . '/../../vendor/autoload.php';

use Ludovic\Tp5\DataBase\BDMapper;
use eftec\bladeone\BladeOne;

$views = __DIR__ . '/../views';
$cache = __DIR__ . '/../cache';

// Initialisation de BladeOne
$blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);

// Récupération des personnes via BDMapper
$personnes = BDMapper::getInstance() -> all();

// Rendu de la vue
echo $blade->run("liste", ["personnes" => $personnes]);