<?php

require_once("ClasseAula12.0.php");

class Mamifero extends Animal
{
    protected $corPelo;

    public function locomover()
    {
        echo "Correndo";
    }

    public function alimentar()
    {
        echo "Mamando";
    }

    public function emitirSom()
    {
        echo "Som de Mamífero";
    }

    public function getCorPelo()
    {
        return $this->corPelo;
    }

    public function setCorPelo($corPelo)
    {
        $this->corPelo = $corPelo;
    }

}