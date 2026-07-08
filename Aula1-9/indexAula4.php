<?php


require_once("Aula4.php");

$c1 = new Caneta("BIC", "Azul", 0.5);

$c2 = new Caneta("KKK", "Verde", 1.0);

print_r($c1);

echo("\n");

print_r($c2);

echo("\n");

/*
$c1->setModelo("BIC");
//$c1->modelo = "BIC";
$c1->setPonta(0.5);
//$c1->ponta = 0.5;
*/

echo "Eu tenho uma caneta {$c1->getModelo()} de ponta {$c1->getPonta()}\n";