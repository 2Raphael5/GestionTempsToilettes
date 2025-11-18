#!/usr/bin/php
<?php
require_once('./vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Raphaelahmn\GestionTempsToilettes\Model\Database as bdd;

if($argc  < 2 || $argc > 2)
{
    echo "Il doit y avoir 1 argument";
    die;
}

if (!file_exists("data/".$argv[1])) {
    echo "Le fichier n'éxiste pas";
    die;
}
$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load("data/".$argv[1]); 
$listeEleve = $spreadsheet->getActiveSheet()->toArray(null,true,true,true);
foreach ($listeEleve as $indexEleve => $eleve) 
{
    $continuer = true;

    foreach ($eleve as $proprieties => $valuePropriete) 
    {
        if ($valuePropriete == null) 
        {
            $continuer = false;
        }
    }

    if (!$continuer) 
    {
        unset($listeEleve[$indexEleve]);
    }
    
}
$listeComparaison = [
    'A' => "No",
    'B' =>"Groupe",
    'C' => "Nom",
    'D' => "Prénom",
    'E' => "Date de naissance",
    'F' =>"Sexe"
];

if ($listeEleve[2] != $listeComparaison) 
{
    echo "Il y a un problème dans la mise en forme du fichier";
    die;
}
unset($listeEleve[2]);

$database = new bdd();


foreach ($listeEleve as $indexEleve => $eleve) {

    $database->ajoutClasseBD($eleve["B"]);
    $database->ajoutEleveBD($eleve["C"], $eleve["D"], $eleve["F"], $eleve["B"]);
}
echo "Importation dans la base de donnée réussi";