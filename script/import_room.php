#!/usr/bin/php
<?php
require_once('./vendor/autoload.php');

use Raphaelahmn\GestionTempsToilettes\Model\Database as bdd;

if($argc  < 3 || $argc > 3)
{
    echo "Il doit y avoir 1 argument";
    die;
}

if (!file_exists("data/".$argv[1])) {
    echo "Le fichier n'éxiste pas";
    die;
}
$jsonRoom = file_get_contents("./data/".$argv[1]);
$dataRoom =  json_decode($jsonRoom);
$database = new bdd();
try {
    foreach ($data as $key => $etage) 
    {
        foreach ($etage as $key => $room) 
        {
            $database->ajoutSalle($room);
        }
    }
} catch (\Throwable $th) {
    echo "";
}
