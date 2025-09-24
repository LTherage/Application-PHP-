<?php

namespace Ludovic\Tp5\Controlers;

use Ludovic\Tp5\Utils\Bootstrap;


class PersonnesController
{
    public function index()
    {
        // Récupère les personnes depuis BDMapper
        $personnes = Bootstrap::getBDInstance()->all();

        // Rend la vue avec la liste des personnes
        return Bootstrap::getBladeInstance()->run("personnes.index", [
            "personnes" => $personnes
        ]);
    }

    public function show(int $id)
    {
        $personne = Bootstrap::getBDInstance()->find($id);

        if ($personne !== null) {
            return Bootstrap::getBladeInstance()->run("personnes.show", [
                "personne" => $personne
            ]);
        } else {
            response()->httpCode(404);
            return Bootstrap::getBladeInstance()->run("page404");
        }
    }

    public function create()
    {
        return Bootstrap::getBladeInstance()->run("personnes.create");
    }
    public function store()
    {
        $data = input()->all();
        Bootstrap::getBDInstance()->insert([
            'name'  => $data['name'] ?? '',
            'phone' => $data['phone'] ?? '',
            'actif' => isset($data['actif']) ? 1 : 0,
        ]);


        return redirect('/personnes');
    }

    public function edit(int $id) {
        $mapper = Bootstrap::getBDInstance();
        $personne = $mapper->findById($id);

        if ($personne === false) {
            response()->httpCode(404);
            return Bootstrap::getBladeInstance()->run("page404");
        }

        return Bootstrap::getBladeInstance()->run("personnes/edit", [
            "personne" => $personne
        ]);
    }

    public function update(int $id): void {
        $mapper = Bootstrap::getBDInstance();
        $personne = $mapper->findById($id);

        if ($personne === false) {
            response()->httpCode(404);
            echo Bootstrap::getBladeInstance()->run("page404");
            return;
        }

        $data = input()->all();

        $personne = new \Ludovic\Tp5\Modele\Personne(
            $id,
            $data['name'] ?? '',
            $data['phone'] ?? '',
            isset($data['actif'])
        );

        $mapper->update($personne);

        redirect("/personnes/{$id}");
    }
    public function delete(int $id): void {
        $mapper = Bootstrap::getBDInstance();
        $personne = $mapper->findById($id);

        if ($personne === false) {
            response()->httpCode(404);
            echo Bootstrap::getBladeInstance()->run("page404");
            return;
        }

        $mapper->delete($id);

        redirect("/personnes");
    }


}