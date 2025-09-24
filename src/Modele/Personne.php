<?php

namespace Ludovic\Tp5\Modele;

use JsonSerializable;

/**
 * Représente une personne du domaine applicatif.
 *
 * Cette classe encapsule un identifiant, un nom, un téléphone et un état d'activité.
 * Elle implémente JsonSerializable pour permettre une sérialisation JSON simple.
 *
 * Exemples d'utilisation:
 * - Conversion en chaîne: (string)$personne
 * - Sérialisation JSON: json_encode($personne)
 */
class Personne implements JsonSerializable {
    /**
     * Identifiant unique de la personne.
     *
     * @var int
     */
    protected int $id;
    /**
     * Nom (ou libellé) de la personne.
     *
     * @var string
     */
    protected string $name;
    /**
     * Numéro de téléphone de la personne (format libre).
     *
     * @var string
     */
    protected string $phone;
    /**
     * Indique si la personne est active.
     *
     * @var bool
     */
    protected bool $actif;


    /**
     * Construit une nouvelle instance de Personne.
     *
     * @param int $id     Identifiant unique (par défaut: 0).
     * @param string $name  Nom de la personne (par défaut: chaîne vide).
     * @param string $phone Numéro de téléphone (par défaut: chaîne vide).
     * @param bool $actif   État d'activité (par défaut: false).
     */
    public function __construct(int $id = 0, string $name = "", string $phone = "", bool $actif = false) {
        $this->id = $id;
        $this->name = $name;
        $this->phone = $phone;
        $this->actif = $actif;
    }

    /**
     * Retourne une représentation textuelle de l'objet Personne.
     *
     * Format: "id: {id} - {name} {phone} {Ok|Ko}"
     *
     * @return string Représentation textuelle de la personne.
     */
    public function __toString(): string {
        return sprintf("id: %d - %s %s %s", $this->id, $this->name, $this->phone, ($this->actif ? "Ok" : "Ko"));
    }

    /**
     * Récupère l'identifiant de la personne.
     *
     * @return int Identifiant unique.
     */
    public function getId(): int {
        return $this->id;
    }


    /**
     * Définit l'identifiant de la personne.
     *
     * @param int $id Nouvel identifiant.
     */
    public function setId(int $id): void {
        $this->id = $id;
    }


    /**
     * Sérialise la personne en tableau pour JSON.
     *
     * Clés retournées:
     * - id (int)
     * - name (string)
     * - phone (string)
     * - actif (bool)
     *
     * @return array<string,mixed> Données sérialisées.
     */
    public function jsonSerialize(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'actif' => $this->actif
        ];
    }

    public function getName(){
        return $this->name;
    }

    public function getPhone(){
        return $this->phone;
    }

    public function isActif(){
        return $this->actif;
    }




}