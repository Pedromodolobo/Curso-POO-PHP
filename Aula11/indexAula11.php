<?php

require_once("ClasseAula11.0.php");
require_once("ClasseAula11.1.php");
require_once("ClasseAula11.2.php");
require_once("ClasseAula11.3.php");

//$p = new Pessoa();

$v1 = new Visitante();
$v1->setNome("Juvenal");
$v1->setIdade(35);
$v1->setSexo("M");

$a1 = new Aluno;
$a1->setNome("Pedro");
$a1->setMatricula(1111);
$a1->setIdade(20);
$a1->setSexo("M");
$a1->setCurso("Informatica");

$a1->PagarMensalidade();

print_r($a1);

echo "\n";

$b1 = new Bolsista();
$b1->setMatricula(1112);
$b1->setNome("Jubileu");
$b1->setBolsa(12.5);
$b1->setCurso("Administração");
$b1->setIdade(17);

$b1->PagarMensalidade();

print_r($b1);



