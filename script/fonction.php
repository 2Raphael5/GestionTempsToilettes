<?php
require_once "data.php";
function db(){
    $db = new PDO(
    "mysql:host=localhost;dbname=".DBNAME.";charset=utf8",
    DBUSER,
    DBPASSWORD
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    return $db;
}
function avoirTouteLesClasses()
{
    $statement = db()->prepare("
        SELECT nom
        FROM `Classe`;
    ");
    $statement->execute();

    $classes = $statement->fetchAll();

    return $classes;
}

function avoirUneClasse($nom){
    $statement = db()->prepare("
        SELECT idClasse, nom
        FROM `Classe`
        WHERE nom = :nom
        ;
    ");
    $statement->execute([':nom' => $nom]);

    $classes = $statement->fetch();

    return $classes;
}


function ajoutClasseBD($nom)
{
    $listeClasses = avoirUneClasse($nom);
    var_dump($listeClasses);
    if ($nom != $listeClasses["nom"]) 
    {
        $statement = db()->prepare("
        INSERT INTO Classe (nom)
        VALUES (:nom);
        "); 
        $statement->execute([':nom' => $nom]);
    }
}

function ajoutEleveBD($nom, $prenom, $sexe, $classes)
{
    $idClasse = avoirUneClasse($classes);
        $statement = db()->prepare("
            INSERT INTO Eleve (nom, prenom, sexe, classe)
            VALUES (:nom, :prenom, :sexe, :classes);
        ");

    $statement->execute([':nom' => $nom,':prenom' => $prenom,':sexe' => $sexe, ':classes' => $idClasse["idClasse"]]);
}