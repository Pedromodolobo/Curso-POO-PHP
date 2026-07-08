<?php

require_once("ClasseAula12.0.php");
require_once("ClasseAula12.1.php");
require_once("ClasseAula12.2.php");
require_once("ClasseAula12.3.php");
require_once("ClasseAula12.4.php");
require_once("ClasseAula12.5.php");
require_once("ClasseAula12.6.php");
require_once("ClasseAula12.7.php");
require_once("ClasseAula12.8.php");
require_once("ClasseAula12.9.php");
require_once("ClasseAula12.10.php");


//$a = new Animal();

$m = new Mamifero();
$a = new Ave();
$r = new Reptil();
$c = new Canguru();
$k = new Cachorro();
$t = new Tartaruga();

$m->setPeso(33.5);

/*
echo "\n";
print_r($m);
echo "\n";
*/

$m->locomover();

echo "\n";

$a->locomover();

echo "\n";

$r->locomover();

echo "\n";

$c->locomover();

echo "\n";

$k->locomover();

echo "\n";

$t->locomover();

echo "\n";

$m->emitirSom();

echo "\n";

$k->emitirSom();

echo "\n";

$c->emitirSom();