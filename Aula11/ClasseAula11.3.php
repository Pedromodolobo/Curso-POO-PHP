<?php

require_once("ClasseAula11.2.php");

class Bolsista extends Aluno
{
    private $bolsa;

    public function renovarBolsa()
    {
        echo "Bolsa renovada\n";
    }

    public function pagarMensalidade()
    {
        echo "$this->nome é Bolsista! Entâo paga com desconto!\n";
    }

    public function getBolsa()
    {
        return $this->bolsa;
    }

    public function setBolsa($bolsa)
    {
        $this->bolsa = $bolsa;
    }
}