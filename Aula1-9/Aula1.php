<?php

class Teclado
{
    public $cor;
    public $marca;
    public $tamanho;
    public $qnteclas;
    public $led;

    public function teclar($frase)
    {
        echo "Você digitou: $frase! Parabéns!";
    }

    public function ligarLed()
    {
        $this->led = true;
    }

    public function desligarLed()
    {   
        $this->led = false;
    }

}

$k1 = new Teclado;

$k1->cor = "preto";
$k1->marca = "logitech";
$k1->tamanho = 100;
$k1->qntteclas = 360;
$k1->led = true;

$k1->desligarLed();

print_r($k1);

echo "\n";

$k1->ligarLed();

print_r($k1);

echo "\n";

$frase = "Agora eu entendi, agora eu saquei, agora todas as peças se encaixaram";

$k1->teclar($frase);