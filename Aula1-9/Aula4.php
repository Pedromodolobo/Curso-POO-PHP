<?php

class Caneta
{
    private $modelo;
    private $cor;
    private $ponta;
    private $tampada;

   /* public function __construct()
    {
        $this->cor = "Azul";
        $this->tampadar = true;
    }
    */

    //Outro tipo de construtor:
    public function __construct($m, $c, $p)
    {
        $this->modelo = $m;
        $this->setModelo($m);

        $this->cor = $c;
        $this->setCor($c);
        
        $this->ponta = $p;
        $this->setPonta($p);

        $this->tampada = true;
        $this->setTampada(1);
        $this->tampar();

    }

    public function getModelo()
    {
        return $this->modelo;
    }
    public function setModelo($m)
    {
        $this->modelo = $m;
    }

    public function getCor()
    {
        return $this->cor;
    }
    public function setCor($c)
    {
        $this->cor = $c;
    }

    public function getPonta()
    {
        return $this->ponta;
    }
    public function setPonta($p)
    {
        $this->ponta = $p;
    }

    public function getTampada()
    {
        return $this->tampada;
    }
    public function setTampada($t)
    {
        $this->tampada = $t;
    }
      public function tampar()
    {
        $this->tampada = true;
    }

}