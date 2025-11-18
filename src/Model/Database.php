<?php
namespace Raphaelahmn\GestionTempsToilettes\Model;
require_once "data.php";

class Database{
    private static ?\PDO $pdo = null;

    public function __construct() {}

    public static function db(){
        if (self::$pdo === null) {
            try {
                self::$pdo = new \PDO(
                "mysql:host=" . DBHOST . ";dbname=" . DBNAME . ";charset=utf8mb4",
                DBUSER,
                DBPASSWORD,
                [
                 \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                 \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                 \PDO::ATTR_EMULATE_PREPARES => false,
                ]
                );
            } 
            catch (\PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return self::$pdo;
    }

//A Faire disparaitre
    public static function avoirTouteLesClasses()
    {
        $statement = self::db()->prepare("
            SELECT nom
            FROM `Classe`;
        ");
        $statement->execute();

        $classes = $statement->fetchAll();

        return $classes;
    }

    public static function avoirUneClasse($nom)
    {
        $statement = self::db()->prepare("
            SELECT idClasse, nom
            FROM `Classe`
            WHERE nom = :nom
            ;
        ");
        $statement->execute([':nom' => $nom]);

        $classes = $statement->fetch();

        return $classes;
    }


    public static function ajoutClasseBD($nom)
    {
        $listeClasses = self::avoirUneClasse($nom);
        var_dump($listeClasses);
        if ($nom != $listeClasses["nom"]) 
        {
            $statement = self::db()->prepare("
            INSERT INTO Classe (nom)
            VALUES (:nom);
            "); 
            $statement->execute([':nom' => $nom]);
        }
    }

    public static function ajoutEleveBD($nom, $prenom, $sexe, $classes)
    {
        $idClasse = self::avoirUneClasse($classes);
            $statement = self::db()->prepare("
                INSERT INTO Eleve (nom, prenom, sexe, classe)
                VALUES (:nom, :prenom, :sexe, :classes);
            ");

        $statement->execute([':nom' => $nom,':prenom' => $prenom,':sexe' => $sexe, ':classes' => $idClasse["idClasse"]]);
    }

    public static function ajoutSalle($nom){
            $statement = self::db()->prepare("
                INSERT INTO Salle (nomSalle)
                VALUES (:nom);
            ");

        $statement->execute([':nom' => $nom]);        
    }
    
    public static function ajoutToilette($nom){
            $statement = self::db()->prepare("
                INSERT INTO Toilette (nomSalle)
                VALUES (:nom);
            ");

        $statement->execute([':nom' => $nom]);        
    }
}