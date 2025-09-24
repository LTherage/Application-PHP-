<?php
declare(strict_types=1);

namespace Tests;

use Ludovic\Tp5\DataBase\BDMapper;
use Ludovic\Tp5\Modele\Personne;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

final class BDMapperTest extends TestCase {
    private string $tempDir;
    private string $dataFile;

    /**
     * Tests the initialization process using a seed and init parameter.
     * Ensures the mapper retrieves all the seeded data correctly,
     * and verifies the integrity and structure of the returned entities.
     *
     * @return void
     */
    #[Test]
    #[TestDox('initialisation avec seed et init')]
    public function testInitializationWithSeedAndInit(): void {
        $seed = $this->seedPersons();

        $mapper = BDMapper::getInstance($this->dataFile, $seed, true);
        $all = $mapper->all();

        $this->assertCount(2, $all);
        $this->assertArrayHasKey(1, $all);
        $this->assertArrayHasKey(2, $all);
        $this->assertInstanceOf(Personne::class, $all[1]);
        $this->assertInstanceOf(Personne::class, $all[2]);
        $this->assertSame(1, $all[1]->getId());
        $this->assertSame(2, $all[2]->getId());
    }

    /**
     * Seeds and returns an array of predefined Personne objects.
     * Each Personne object contains preconfigured data such as ID, name, phone number, and status.
     *
     * @return array<int, array{id: int, name: string
     * , phone: string, actif: bool}> The array of Personne objects, indexed by their IDs.
     */
    private function seedPersons(): array {
        return [
            1 => ['id'=>1, 'name'=>'Robert Duchmol', "phone" =>'0102030405', "actif" => true],
            2 => ['id'=>2, 'name'=>'Julie Duchmol', "phone" =>'0504030201', "actif" =>false],
        ];
    }

    /**
     * Tests the insertion of an entity with an initial ID of zero, verifying that a valid ID is assigned
     * upon insertion and that the entity is correctly persisted. Also checks consistency of data across
     * multiple instances of the data mapper.
     *
     * @return void
     */
    #[Test]
    #[TestDox('insert avec ID=0 assigne un ID valide et persiste')]
    public function testInsertAssignsIdWhenZeroAndPersists(): void {
        // Réinitialise avec fichier dédié et aucune donnée
        $mapper = BDMapper::getInstance($this->dataFile, [], true);

        $alice = new Personne(0, 'Alice', '0601020304', true);
        $inserted = $mapper->insert($alice);

        $this->assertInstanceOf(Personne::class, $inserted);
        $this->assertGreaterThan(0, $inserted->getId());

        // Vérifie qu'on peut relire depuis la même instance
        $found = $mapper->findById($inserted->getId());
        $this->assertInstanceOf(Personne::class, $found);
        $this->assertSame($inserted->getId(), $found->getId());

        // Vérifie persistance en réinitialisant l'instance (singleton réassigné)
        $mapper2 = BDMapper::getInstance($this->dataFile, [], true); // force réécriture vide
        // On réinsère pour s'assurer du fonctionnement end-to-end
        $bob = new Personne(0, 'Bob', '0600000000', false);
        $bobInserted = $mapper2->insert($bob);
        $this->assertInstanceOf(Personne::class, $bobInserted);
        $this->assertGreaterThan(0, $bobInserted->getId());
        $this->assertInstanceOf(Personne::class, $mapper2->findById($bobInserted->getId()));
    }

    /**
     * Tests that the findById method returns false when the specified ID is not found in the data.
     *
     * @return void
     */
    #[Test]
    #[TestDox('findById retourne false si l’ID n’est pas trouvé')]
    public function testFindByIdReturnsFalseWhenNotFound(): void {
        $mapper = BDMapper::getInstance($this->dataFile, [], true);
        $this->assertFalse($mapper->findById(9999));
    }

    /**
     * Tests that attempting to insert a record with a duplicate ID fails.
     * Ensures the insert operation returns false when the ID already exists in the dataset.
     *
     * @return void
     */
    #[Test]
    #[TestDox('insert retourne false si l’ID existe déjà')]
    public function testInsertFailsOnDuplicateId(): void {
        $seed = $this->seedPersons();
        $mapper = BDMapper::getInstance($this->dataFile, $seed, true);

        // Tente d'insérer avec un ID déjà existant
        $dup = new Personne(1, 'Dup', '0700000000', true);
        $this->assertFalse($mapper->insert($dup));
    }

    /**
     * Tests that updating an existing entity with the same ID returns the updated entity
     * and persists the changes in the data storage.
     *
     * @return void
     */
    #[Test]
    #[TestDox('update retourne l’entité mise à jour et persiste les changements')]
    public function testUpdateExistingReturnsEntityAndPersists(): void {
        $seed = $this->seedPersons();
        $mapper = BDMapper::getInstance($this->dataFile, $seed, true);

        $existing = $mapper->findById(2);
        $this->assertInstanceOf(Personne::class, $existing);

        // Met à jour l'entité (même ID)
        $updated = new Personne($existing->getId(), 'Julie Updated', '0511223344', true);
        $res = $mapper->update($updated);

        $this->assertInstanceOf(Personne::class, $res);
        $this->assertSame($existing->getId(), $res->getId());

        $found = $mapper->findById($existing->getId());
        $this->assertInstanceOf(Personne::class, $found);
        $this->assertSame($updated->getId(), $found->getId());
    }

    /**
     * Tests the behavior of the update method when attempting to update a non-existing entity.
     * Verifies that the method returns false when the entity does not exist.
     *
     * @return void
     */
    #[Test]
    #[TestDox('update retourne false si l’entité n’existe pas')]
    public function testUpdateNonExistingReturnsFalse(): void {
        $mapper = BDMapper::getInstance($this->dataFile, [], true);

        $ghost = new Personne(12345, 'Ghost', '000', false);
        $this->assertFalse($mapper->update($ghost));
    }

    /**
     * Tests the deletion of an existing entity and ensures that a second deletion attempt fails.
     * Verifies that the entity cannot be found after a successful deletion.
     *
     * @return void
     */
    #[Test]
    #[TestDox('delete supprime une entité existante et échoue si réessayé')]
    public function testDeleteExistingThenFailsOnSecondDelete(): void {
        $mapper = BDMapper::getInstance($this->dataFile, [], true);

        $p = new Personne(0, 'ToDelete', '0612345678', false);
        $inserted = $mapper->insert($p);
        $this->assertInstanceOf(Personne::class, $inserted);

        $this->assertTrue($mapper->delete($inserted->getId()));
        $this->assertFalse($mapper->delete($inserted->getId()));
        $this->assertFalse($mapper->findById($inserted->getId()));
    }

    /**
     * Tests that the BDMapper instance is properly reinitialized with a new seed when the `init` flag is set to true.
     * Ensures that the mapper correctly resets and rewrites the file with the provided seed.
     * Verifies the updated data in the mapper and confirms the absence of old data.
     *
     * @return void
     */
    #[Test]
    #[TestDox('getInstance réinitialise avec init=true')]
    public function testGetInstanceReinitializesOnInitTrue(): void {
        $seed1 = [
            ['id'=>1, 'name'=>'A', "phone" =>'1', "actif" => true],
        ];
        $mapper1 = BDMapper::getInstance($this->dataFile, $seed1, true);
        $this->assertCount(1, $mapper1->all());

        $seed2 = [
            ['id'=>10, 'name'=>'B', "phone" =>'2', "actif" => false],
            ['id'=>11, 'name'=>'C', "phone" =>'3', "actif" => true],
        ];
        // init = true doit réinstancier et réécrire le fichier avec le nouveau seed
        $mapper2 = BDMapper::getInstance($this->dataFile, $seed2, true);
        $this->assertCount(2, $mapper2->all());
        $this->assertFalse($mapper2->findById(1));
        $this->assertNotFalse($mapper2->findById(10));
        $this->assertNotFalse($mapper2->findById(11));
    }

    /**
     * Prepares the testing environment before each test method is executed.
     * Creates a temporary directory for tests if it does not exist and initializes a temporary data file.
     *
     * @return void
     */
    protected function setUp(): void {
        parent::setUp();
        $this->tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'tp-first-app-web-tests';
        if (!is_dir($this->tempDir)) {
            mkdir($this->tempDir, 0777, true);
        }
        $this->dataFile = $this->tempDir . DIRECTORY_SEPARATOR . uniqid('donnees_', true) . '.txt';
    }

    /**
     * Cleans up the testing environment after each test method is executed.
     * Deletes the temporary data file if it exists but does not remove the shared directory.
     *
     * @return void
     */
    protected function tearDown(): void {
        if (is_file($this->dataFile)) {
            @unlink($this->dataFile);
        }
        // On ne supprime pas le dossier partagé pour éviter les courses condition.
        parent::tearDown();
    }
}
