<?php
// routes/web.php
use Ludovic\Tp5\Controlers\PersonnesController;
use Ludovic\Tp5\Controlers\Welcome;
use Pecee\SimpleRouter\SimpleRouter;

// Création d'une route vers la page d'accueil qui utilise une fonction callback
SimpleRouter::get('/', function() {
    return redirect('/formulaire');
});

SimpleRouter::get('/formulaire', [Welcome::class, 'afficheForm']);

SimpleRouter::post('/formulaire', [Welcome::class, 'debugForm']);

SimpleRouter::get('/personnes', [PersonnesController::class, 'index']);

SimpleRouter::get('/personnes/{id}', [PersonnesController::class, 'show']);

SimpleRouter::get('/personnes/create', [PersonnesController::class, 'create']);

SimpleRouter::post('/personnes', [PersonnesController::class, 'store']);

SimpleRouter::get('/personnes/{id}/edit', [PersonnesController::class, 'edit']);

SimpleRouter::post('/personnes/{id}/update', [PersonnesController::class, 'update']);

SimpleRouter::post('/personnes/{id}/delete', [PersonnesController::class, 'delete']);