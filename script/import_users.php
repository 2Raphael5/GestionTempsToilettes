#!/usr/bin/php
<?php
require_once('./vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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
$data = $spreadsheet->getActiveSheet()->toArray(null,true,true,true);
foreach ($data as $indexData => $eleve) 
{
    $continue = true;

    foreach ($eleve as $indexValue => $value2) 
    {
        if ($value2 == null) 
        {
            $continue = false;
        }
    }

    if (!$continue) 
    {
        unset($data[$indexData]);
    }
    
}
$arrayComparaison = [
    'A' => "No",
    'B' =>"Groupe",
    'C' => "Nom",
    'D' => "Prénom",
    'E' => "Date de naissance",
    'F' =>"Sexe"
];
if ($data[2] != $arrayComparaison) 
{
    echo "Il y a un problème dans la mise en forme du fichier";
}
else 
{
    unset($data[2]);
    var_dump($data);
}