<?php

require_once 'Aula3.php';

$c1 = new Caneta;
$c1->modelo = "BIC cristal";
$c1->cor = "Azul";

//$c1->ponta= 0.5;
//$c1->carga = 91;
//$c1->tampada = true;

$c1->rabiscar();

$c1->tampar();

$c1->destampar();

print_r($c1);