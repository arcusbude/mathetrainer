<?php

use Mathetrainer\PdfErzeuger;
use Mathetrainer\PlusMinusGenerator;

require __DIR__ . '/vendor/autoload.php';

$pmgen = new PlusMinusGenerator(60);

$aufgaben = $pmgen->generiere();


$pdf = new PdfErzeuger();
$pdf->erzeugePdf($aufgaben);