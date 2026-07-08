<?php

require_once("ClasseAula12.1.php");

class Cachorro extends Mamifero
{
    public function emitirSom()
    {
        echo "Au! Au! Au!";
    }

    public function abanarRabo()
    {
        echo "Abanando o rabo!";
    }

    public function enterrarOsso()
    {
        echo "Osso enterrado!";
    }
}