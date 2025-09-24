<?php
use eftec\bladeone\BladeOne;

require_once(__DIR__."/../../vendor/autoload.php");

// Création de l'instance BladeOne
$blade = new BladeOne(__DIR__ . "/../views", __DIR__ . "/../cache");

// Affichage de la vue avec les paramètres
echo $blade->run('bienvenue', ["titre" => "Page de Bienvenue", "prenom" => "Ludovic"]);
