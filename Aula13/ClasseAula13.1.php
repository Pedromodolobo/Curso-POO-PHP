<?php

require_once("ClasseAula13.0.php");

class Mamifero extends Animal
{
    protected $corPelo;

    public function emitirSom()
    {
        echo "Som de Mamífero";
    }
}