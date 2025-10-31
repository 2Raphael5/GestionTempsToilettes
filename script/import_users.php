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

$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load("data/".$argv[1]); 
$data = array(1,$spreadsheet->getActiveSheet()->toArray(null,true,true,true));

foreach ($data[1] as $key1 => $value1) 
{
    $continuer = true;

    foreach ($value1 as $key2 => $value2) 
    {
        if ($value2 == null) 
        {
            $continuer = false;
        }
    }

    if (!$continuer) 
    {
        unset($data[1][$key1]);
    }
    
}

$secondData = [];
$A = "A";
$B = "B";
$C = "C";
$D = "D";
$E = "E";
$F = "F";

$changerNom = true;
foreach ($data[1] as $key1 => $value1) 
{
    if (strlen($value1['A']) != 1 && strlen($value1['A']) != 2|| strlen($value1['B']) != 8 ||strlen($value1['E']) != 10 && strlen($value1['E']) != 9 && strlen($value1['E']) != 8||strlen($value1['F']) != 1 ) 
    {
        if ($changerNom) {
            $A = $value1['A'];
            $B = $value1['B'];
            $C = $value1['C'];
            $D = $value1['D'];
            $E = $value1['E'];
            $F = $value1['F'];
            $changerNom = false;
        }

    }
    else 
    {
        $tableau[$A] = $value1['A'];
        $tableau[$B] = $value1['B'];
        $tableau[$C] = $value1['C'];
        $tableau[$D] = $value1['D'];
        $tableau[$E] = $value1['E'];
        $tableau[$F] = $value1['F'];
        array_push($secondData, $tableau);
    }

}
$filename = substr($argv[1], 0, -4).".json";
file_put_contents($filename, json_encode($secondData, JSON_PRETTY_PRINT));
print(json_encode($secondData, JSON_PRETTY_PRINT));
//print_r($secondData);