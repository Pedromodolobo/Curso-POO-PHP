<?php

require_once("ClasseAula11.0.php");

class Professor extends Pessoa
{
    private $especialidade;
    private $salario;
    
    public function receberAumento($aumento)
    {
        $this->salario += $aumento;
    }

    public function getEspecialidade()
    {
        return $this->especialidade;
    }

    public function setEspecialidade($especialidade)
    {
        $this->especisalidade = $especialidade;
    }

    public function getSalario()
    {
        return $this->salario;
    }

    public function setSalario($salario)
    {
        $this->salario = $salario;
    }
}