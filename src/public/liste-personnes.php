<?php

use eftec\bladeone\BladeOne;
use Ludovic\Tp5\DataBase\BDMapper;
require_once __DIR__ . "/../../vendor/autoload.php";


$blade = new BladeOne(__DIR__ . "/../views", __DIR__ . "/../cache");


$contact = BDMapper::getInstance() -> all();
echo $blade->run("liste-personnes",["contacts" => $contact] );

