<?php

require_once("ClasseAula7.php");

class Luta
{
    private $desafiado;
    private $desafiante;
    private $rounds;
    private $aprovada;

    public function marcarLuta(Lutador $l1, Lutador $l2)
    {
        if ($l1->getCategoria() == $l2->getCategoria() && $l1 != $l2) {
            $this->aprovada = true;
            $this->setDesafiado($l1);
            $this->setDesafiante($l2);
        } else {
            $this->setAprovada(false);
            $this->setDesafiado("null");
            $this->setDesafiante("null");
        }
    }

    public function lutar()
    {
        if ($this->getAprovada()) {
            
            $this->desafiado->apresentar();
            echo "\n";
            $this->desafiante->apresentar();
            echo "\n";

            $vencedor = rand(0,2);

            switch ($vencedor) {
                case 0:
                    echo "Empatou\n";
                    $this->desafiado->empatouLuta();
                    $this->desafiante->empatouLuta();
                    break;
                case 1:
                    echo $this->desafiado->getNome(). " Ganhou!\n";
                    $this->desafiado->ganhouLuta();
                    $this->desafiante->perdeuLuta();
                    break;
                case 2:
                    echo $this->desafiante->getNome(). " Ganhou!\n";
                    $this->desafiante->ganhouLuta();
                    $this->desafiado->perdeuLuta();
                    break;        
            } 
        } else {
            echo "Essa luta não pode acontecer!";
        }
    }

    private function getDesafiado()
    {
        return $this->desafiado;
    }

    private function setDesafiado($desafiado)
    {
        $this->desafiado = $desafiado;
    }

    private function getDesafiante()
    {
        return $this->desafiante;
    }

    private function setDesafiante($desafiante)
    {
        $this->desafiante = $desafiante;
    }

    private function getRound()
    {
        return $this->round;
    }

    private function setRound($round)
    {
        $this->round = $round;
    }

    private function getAprovada()
    {
        return $this->aprovada;
    }

    private function setAprovada($aprovada)
    {
        $this->aprovada = $aprovada;
    }


}