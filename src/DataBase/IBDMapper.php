<?php

namespace Ludovic\Tp5\DataBase;

use Ludovic\Tp5\Modele\Personne;

interface IBDMapper {
    function all(): array;
    function findById(int $id): Personne|false;
    function insert(Personne $personne): Personne|false;
    function update(Personne $personne): Personne|false;
    function delete(int $id): bool;
}
