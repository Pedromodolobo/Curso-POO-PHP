<?php

require_once("ClasseAula12.0.php");

class Reptil extends Animal
{
    protected $corEscama;

    public function locomover()
    {
        echo "Rastejando";
    }

    public function alimentar()
    {
        echo "Comendo Vegetais";
    }

    public function emitirSom()
    {
        echo "Som de Réptil";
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