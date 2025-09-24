<?php

namespace Ludovic\Tp5\Utils;

use Exception;
use Faker\Factory;
use Faker\Generator;
use Ludovic\Tp5\Modele\Personne;

/**
 * Service utilitaire pour générer des objets Personne et des jeux de données,
 * ainsi que pour les lire/écrire au format JSON dans des fichiers.
 *
 * Notes:
 * - Utilise Faker (locale fr_FR) pour produire des noms, téléphones et états.
 * - Fournit des méthodes pratiques pour sérialiser/désérialiser vers/depuis des fichiers JSON.
 * - Met en cache une instance interne pour initialiser Faker une seule fois.
 */
class GeneratePersonnes {
    /**
     * Locale Faker par défaut.
     */
    private const FAKER_LOCALE = 'fr_FR';

    /**
     * Options de sérialisation JSON utilisées pour l'écriture.
     */
    private const JSON_ENCODE_OPTIONS = JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE;

    /**
     * Générateur Faker configuré en fr_FR.
     *
     * @var Generator|null
     */
    private static ?Generator $faker = null;


    /**
     * Écrit un tableau de données Personne dans un fichier au format JSON.
     *
     * Le contenu sérialisé correspond au tableau retourné par generatePersonneData().
     *
     * @param string $filename Chemin du fichier cible.
     * @param int $nb Nombre d’entrées Personne à générer (défaut: 10).
     * @throws Exception En cas d’impossibilité d’écrire le fichier.
     * @see generatePersonneData()
     * @see writeFileWithPersonneData()
     */
    public static function writePersonnesToFile(string $filename, int $nb = 10): void {
        $data = self::generatePersonneData($nb);
        $personnes = [];
        foreach ($data as $item) {
            $personnes[] = self::generatePersonneWithData($item);
        }
        self::writeFileWithPersonneData($filename, $personnes);
    }



    /**
     * Génère un tableau associatif de données de Personne.
     *
     * Structure du tableau:
     * - clé: identifiant numérique (int) de la personne (1..$nb)
     * - valeur: tableau associatif représentant une Personne (id, name, phone, actif)
     *
     * @param int $nb Nombre d’entrées à générer (défaut: 10).
     * @return array<int, array{id:int, name:string, phone:string, actif:bool}> Tableau des données générées.
     */
    public static function generatePersonneData(int $nb = 10): array {
        $data = [];
        for ($i = 1; $i <= $nb; $i++) {
            $data[$i] = self::generatePersonneRow($i);
        }
        return $data;
    }

    /**
     * Génère une ligne de données de Personne (tableau) pour un identifiant donné.
     *
     * @param int $num Identifiant à attribuer.
     * @return array{id:int, name:string, phone:string, actif:bool} Données de la Personne.
     */
    public static function generatePersonneRow(int $num): array {
        $faker = self::faker();

        return [
            'id' => $num,
            'name' => $faker->name(),
            'phone' => $faker->phoneNumber(),
            'actif' => $faker->boolean(),
        ];
    }


    /**
     * Accès paresseux au générateur Faker (fr_FR).
     */
    private static function faker(): Generator {
        return self::$faker ??= Factory::create(self::FAKER_LOCALE);
    }

    /**
     * Écrit des données de Personne (déjà générées) dans un fichier JSON.
     *
     * Note : Le symbole @ en PHP est un opérateur de contrôle d'erreur. Il permet de masquer les messages d'erreur générés par l'expression qui le suit.
     * Ici, <code>@</code><code>file_put_contents($filename, $json)</code> exécute la fonction sans afficher d'éventuels avertissements ou erreurs PHP (par exemple, si le fichier n'est pas accessible).
     * Cependant, si file_put_contents échoue et retourne false, le code lève une exception RuntimeException avec un message d'erreur personnalisé.
     * Cela permet de gérer l'erreur de manière contrôlée plutôt que de laisser PHP afficher un message d'erreur brut.
     *
     * @param string $filename Chemin du fichier cible.
     * @param array<Personne> $data Données à écrire.
     * @throws Exception En cas d’impossibilité d’ouvrir/écrire le fichier.
     */
    public static function writeFileWithPersonneData(string $filename, array $data): void {
        try {
            $json = json_encode($data, self::JSON_ENCODE_OPTIONS);
        } catch (\JsonException $e) {
            throw new Exception("Échec de sérialisation JSON: " . $e->getMessage(), previous: $e);
        }
        if (@file_put_contents($filename, $json) === false) {
            throw new Exception(sprintf("Erreur d'écriture du fichier %s", $filename));
        }
    }

    /**
     * Lit un fichier JSON et reconstruit un tableau d’instances Personne.
     *
     * Structure de retour:
     * - clé: identifiant (int) de la Personne
     * - valeur: instance Personne correspondante
     *
     * @param string $filename Chemin du fichier source.
     * @return array<int, Personne> Tableau d’objets Personne indexés par id.
     * @throws Exception Si le fichier est introuvable, illisible ou invalide.
     */
    /*    public static function readFilePersonneData(string $filename): array {
            if (!is_file($filename)) {
                throw new Exception(sprintf("Fichier introuvable: %s", $filename));
            }
            $json = file_get_contents($filename);
            if ($json === false) {
                throw new Exception(sprintf("Erreur de lecture du fichier %s", $filename));
            }
            try {
                $json_data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new Exception("JSON invalide: " . $e->getMessage(), previous: $e);
            }

            $datas = [];
            foreach ($json_data as $data) {
                $datas[$data['id']] = self::generatePersonneWithData($data);
            }
            return $datas;
        }*/

    /**
     * Lit un fichier JSON de personnes et retourne les instances.
     *
     * Structure de retour :
     * – clé : identifiant (int) de la Personne
     * — valeur : instance Personne correspondante
     *
     * @param string $filename Chemin du fichier source.
     * @return array<int, Personne> Tableau d’objets Personne indexés par id.
     * @throws Exception Si le fichier est introuvable, illisible ou invalide.
     */
    public static function readPersonnesFromFile(string $filename): array {
        if (!is_file($filename)) {
            throw new Exception(sprintf("Fichier introuvable: %s", $filename));
        }
        $json = file_get_contents($filename);
        if ($json === false) {
            throw new Exception(sprintf("Erreur de lecture du fichier %s", $filename));
        }
        try {
            /** @var array<int,array{id:int,name:string,phone:string,actif:bool}> $decoded */
            $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new Exception("JSON invalide: " . $e->getMessage(), previous: $e);
        }

        $personnes = [];
        foreach ($decoded as $data) {
            $personnes[$data['id']] = self::generatePersonneWithData($data);
        }
        return $personnes;
    }


    /**
     * Construit une instance Personne depuis un tableau de données.
     *
     * @param array{id:int, name:string, phone:string, actif:bool} $data Données source.
     * @return Personne Instance Personne correspondante.
     */
    public static function generatePersonneWithData(array $data): Personne {
        return new Personne(
            id: $data['id'],
            name: $data['name'],
            phone: $data['phone'],
            actif: $data['actif']
        );
    }
}