<?php

require_once("ClasseAula12.0.php");

class Ave extends Animal
{

    protected $corPena;

    public function fazerNinho()
    {
        echo "Construiu um ninho!";
    }

    public function locomover()
    {
        echo "Voando";
    }

    public function alimentar()
    {
        echo "Comendo frutas";
    }

    public function emitirSom()
    {
        echo "Som de Ave!";
    }

    public function getCorPena()
    {
        return $this->corPena;
    }

    public function setCorPena($corpena)
    {
        $this->corPena = $corpena;
    }

}