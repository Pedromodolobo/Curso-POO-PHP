<?php

require_once("ClasseAula13.0.php");
require_once("ClasseAula13.1.php");
require_once("ClasseAula13.2.php");
require_once("ClasseAula13.3.php");


$c = new Mamifero();

$c->emitirSom();

echo "\n";

$l = new Lobo();

$l->emitirSom();

echo "\n";

$k = new Cachorro();

$k->emitirSom();

echo "\n";

$k->reagirFrase("Olá");

echo "\n";

$k->reagirFrase("Vai apanhar!");

echo "\n";

$k->reagirHora(11, 45);

echo "\n";

$k->reagirHora(21, 00);

echo "\n";

$k->reagirDono(true);

echo "\n";

$k->reagirDono(false);

echo "\n";

$k->reagirIdadePeso(12, 12.5);

echo "\n";

$k->reagirIdadePeso(17, 4.5);

echo "\n";


