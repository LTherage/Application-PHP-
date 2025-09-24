<?php

namespace Ludovic\Tp5\DataBase;


use Ludovic\Tp5\Modele\Personne;
use Ludovic\Tp5\Utils\GeneratePersonnes;

class BDMapper implements IBDMapper {
    /**
     * @var string
     */
    private const DEFAULT_FILENAME = __DIR__ . "/../../datas/donnees.txt";
    /**
     * @var BDMapper
     */
    private static IBDMapper $instance;
    /**
     * @var array<Personne> $data
     */
    private array $data;
    /**
     * @var string $filename
     */
    private string $filename;

    /**
     * Initializes the instance of the class by managing file operations and data initialization.
     *
     * @param string $filename The name of the file to be used for data operations.
     * @param array<int, array{id: int, name: string, phone: string, actif: bool}> $data An array of data to be written to the file if applicable.
     * @param bool $init Indicates whether initialization should occur if no data is provided.
     * @return void
     * @throws \Exception If an error occurs during file access or operations.
     */
    private function __construct(string $filename, array $data, bool $init) {
        $this->filename = $filename;
        $this->data = [];

        if (!empty($data) || $init) {
            try {
                $personnes = [];
                foreach ($data as $item) {
                    $personnes[] = GeneratePersonnes::generatePersonneWithData($item);
                }
                GeneratePersonnes::writeFileWithPersonneData($this->filename, $personnes);
            } catch (\Exception $e) {
                throw new \Exception(sprintf("Erreur d'accès au fichier %s", $this->filename));
            }
        }

        try {
            $this->data = GeneratePersonnes::readPersonnesFromFile($this->filename);
        } catch (\Exception $e) {
            try {
                GeneratePersonnes::writePersonnesToFile($this->filename, 50);
                $this->data = GeneratePersonnes::readPersonnesFromFile($this->filename);
            } catch (\Exception $e1) {
                throw new \Exception(sprintf("Erreur d'accès au fichier %s", $this->filename));
            }
        }
    }

    /**
     * Returns the BDMapper instance.
     *
     * If the instance does not exist, it creates a new instance with the given filename and data.
     *
     * @param string $filename The name of the file to read/write data.
     * @param array<int, array{id: int, name: string, phone: string, actif: bool}> $data The initial data to be written to the file.
     * @param bool $init Whether to initialize the file with the given data.
     * @return BDMapper The BDMapper instance.
     * @throws \Exception
     */
    public static function getInstance(string $filename = self::DEFAULT_FILENAME, array $data = [], bool $init = false): IBDMapper {
        if (!empty($data) || !isset(self::$instance) || $init) {
            self::$instance = new BDMapper($filename, $data, $init);
        }
        return self::$instance;
    }

    /**
     * Compares two Personne objects by their ID.
     *
     * @param Personne $a The first Personne object.
     * @param Personne $b The second Personne object.
     * @return int The comparison result.
     */
    public static function compareById(Personne $a, Personne $b): int {
        return $a->getId() <=> $b->getId();
    }

    public static function getPersonnes()
    {

    }

    /**
     * Retrieves all Personne objects.
     *
     * @return array<Personne> The array of all Personne objects.
     */
    public function all(): array {
        return $this->data;
    }

    /**
     * Inserts a Personne object into the data array.
     *
     * @param Personne $personne The Personne object to insert.
     * @return Personne|false The inserted Personne object, or false if a Personne with the same ID already exists.
     */
    public function insert(Personne $personne): Personne|false {
        if ($personne->getId() === 0) {
            $personne->setId($this->getNextId());
        }

        if ($this->findById($personne->getId()) !== false) {
            return false;
        }

        $this->data[$personne->getId()] = $personne;
        $this->persist();
        return $personne;
    }

    /**
     * Gets the next available ID for a new Personne object.
     *
     * @return int The next available ID.
     */
    private function getNextId(): int {
        if (empty($this->data)) {
            return 1;
        }

        // Si le tableau est indexé par ID, on peut prendre le max des clés.
        $keys = array_keys($this->data);
        if (is_int($keys[0])) {
            return max($keys) + 1;
        }

        // Sinon, on calcule le max des IDs présents dans les objets.
        $maxId = 0;
        foreach ($this->data as $p) {
            $maxId = max($maxId, $p->getId());
        }
        return $maxId + 1;
    }

    /**
     * Finds a Personne object by its ID.
     *
     * @param int $id The ID of the Personne to find.
     * @return Personne|false The Personne object if found, or false if not found.
     */
    public function findById(int $id): Personne|false {
        if (isset($this->data[$id])) {
            return $this->data[$id];
        }

        foreach ($this->data as $item) {
            if ($item->getId() === $id) {
                return $item;
            }
        }
        return false;
    }

    /**
     * Persists the current Personne data to a file.
     *
     * @return void
     */
    private function persist(): void {
        GeneratePersonnes::writeFileWithPersonneData($this->filename, $this->data);
    }

    /**
     * Updates an existing Personne object in the data array.
     *
     * @param Personne $personne The Personne object to update.
     * @return Personne|false The updated Personne object, or false if the Personne does not exist.
     */
    public function update(Personne $personne): Personne|false {
        if ($this->findById($personne->getId()) === false) {
            return false;
        }

        $this->data[$personne->getId()] = $personne;
        $this->persist();
        return $personne;
    }


    /**
     * Deletes a Personne object by its ID.
     *
     * @param int $id The ID of the Personne to delete.
     * @return bool True if the Personne was deleted, false if the Personne does not exist.
     */
    public function delete(int $id): bool {
        if ($this->findById($id) === false) {
            return false;
        }

        unset($this->data[$id]);
        $this->persist();
        return true;
    }
}
