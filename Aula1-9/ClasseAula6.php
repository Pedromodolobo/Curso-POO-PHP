<?php

require_once "InterfaceAula6.php";

class ControleRemoto implements Controlador
{
    private $volume;
    private $ligado;
    private $tocando;

    function __construct() 
    {
        $this->volume = 50;
        $this->ligado = false;
        $this->tocando = false;
    }

    private function getVolume() 
    {
        return $this->volume;
    }

    private function setVolume($volume)
    {
        $this->volume = $volume;
    }

    private function getLigado()
    {
        return $this->ligado;
    }

    private function setLigado($ligado)
    {
        $this->ligado = $ligado;
    }

    private function getTocando()
    {
        return $this->tocando;
    }

    private function settocando($tocando)
    {
        $this->tocando = $tocando;
    }

    public function ligar()
    {
        $this->setLigado(true);
    }

    public function desligar()
    {
        $this->setLigado(false);
    }

    public function abrirMenu()
    {
        echo "Está ligado?: ". ($this->getligado()?"Sim":"Não");
        echo "\nEstã tocando?: ". ($this->getTocando()?"Sim":"Não");
        echo "\nVolume: ". $this->getVolume();
        for ($i=0; $i <= $this->getVolume(); $i+= 10) {
            echo "| ";
        }
        echo "\n";
    }

    public function fecharMenu()
    {
        echo "Fechando Menu...";
    }

    public function maisVolume()
    {
        if ($this->getLigado()) {
            $this->setVolume($this->getVolume() + 10);
        } else {
            echo "Erro! Não posso aumentar o volume!\n";
        }
    }

    public function menosVolume()
    {
        if ($this->getLigado()) {
            $this->setligado($this->getVolume() - 10);
        } else {
            echo "Erro! Não posso abaixar o volume!\n";
        }
    }

    public function ligarMudo()
    {
        if ($this->getLigado() && $this->getVolume() > 0) {
            $this->setVolume(0);
        }
    }

    public function desligarMudo()
    {
        if ($this->getLigado() && $this->getVolume() == 0) {
            $this-setVolume(50);
        }
    }

    public function play()
    {
        if ($this->getligado() && !($this->getTocando())) {
            $this->setTocando(true);
        }
    }

    public function pause()
    {
        if ($this->getLigado() && $this->getTocando()) {
            $this->setTocando(false);
        }
    }


}
