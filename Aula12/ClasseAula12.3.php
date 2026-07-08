<?php

require_once("ClasseAula12.0.php");

class Peixe extends Animal
{
    protected $corEscama;
    
    public function locomover()
    {
        echo "Nadando";
    }

    public function alimentar()
    {
        echo "Comendo substâncias";
    }

    public function emitirSom()
    {
        echo "Peixe não faz som!";
    }

    public function soltarBolha()
    {
        echo "Soltou uma Bolha";
    }

    public function getCorEscama()
    {
        return $this->corEscama;
    }

    public function setCorEscama($corescama)
    {
        $this->corEscama = $corescama;
    }
}