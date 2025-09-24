<?php

namespace Ludovic\Tp5\Controlers;

use Ludovic\Tp5\Utils\Bootstrap;

class Welcome
{
    // Affiche la page avec le formulaire
    public function afficheForm()
    {
        response()->httpCode(200);
        return Bootstrap::getBladeInstance()->run("formulaire");
    }

    // Traite la soumission du formulaire
    public function debugForm(): void
    {
        response()->json(
            [
                'method'  => request()->getMethod(),
                'uri'     => request()->getUrl(),
                'headers' => request()->getHeaders(),
                'data'    => input()->all()
            ],
        );
    }
}
