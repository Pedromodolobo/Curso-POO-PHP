<?php

require_once("ClasseAula11.2.php");

class Tecnico extends Aluno
{
    private $registroProfissional;

    public function praticar()
    {
        
    }

    public function getRegistroProfissional()
    {
        return $this->registroProfissional;
    }

    public function setRegistroProfissional($registroprofissional)
    {
        $this->registroProfissional = $registroProfissional;
    }
}