<?php

require_once 'Aula2.php';


$c1 = new Caneta;

$c1->cor = "Azul";
$c1->tampada = false;

$c1->tampar();

$c1->rabiscar();

echo "\n";

$c1->destampar();

$c1->rabiscar();

echo "\n";

print_r($c1);

echo "\n";

$c2 = new Caneta;
$c2->cor = "Verde";
$c2->carga = 50;
$c2->tampar();
print_r($c2);

