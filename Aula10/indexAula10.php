<?php

require_once("ClasseAula10.0.php");
require_once("ClasseAula10.1.php");
require_once("ClasseAula10.2.php");
require_once("ClasseAula10.3.php");

$p1 = new Pessoa();
$p2 = new Aluno();
$p3 = new Professor();
$p4 = new Funcionario();

$p1->setNome("Pedro");
$p2->setNome("Maria");
$p3->setNome("Cláudio");
$p4->setNome("Fabiana");

$p1->setSexo("M");
$p4->setSexo("F");

$p2->setCurso("Informática");
$p3->setSalario(2500.75);
$p4->setSetor("Estoque");

/*
Exemplos de erros:
$p1->receberAumento(550.20);
$p2->mudarTrabalho();
$p4->cancelarMatricula();
*/

print_r($p1);
echo "\n";
print_r($p2);
echo "\n";
print_r($p3);
echo "\n";
print_r($p4);
