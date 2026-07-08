<?php

require_once("ClasseProjetoFinal0.php");
require_once("ClasseProjetoFinal1.php");
require_once("ClasseProjetoFinal2.php");
require_once("ClasseProjetoFinal3.php");


$v[0] = new Video("Aula 1 de POO");
$v[1] = new Video("Aula 12 de PHP");
$v[2] = new Video("Aula 15 de HMTL5");

//print_r($v);

$g[0] = new Gafanhoto("Jubileu", 22, "M", "Juba");
$g[1] = new Gafanhoto("Creuza", 12, "F", "Creuzita");



//print_r($g);

//Jubileu assiste HTML5
$vis[0] = new Visualizacao($g[0], $v[2]);

$vis[1] = new Visualizacao($g[0], $v[1]);

$vis[0]->avaliar();
$vis[1]->avaliarPorcentagem(85);

echo "\n";

print_r($vis);
