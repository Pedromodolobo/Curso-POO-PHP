<?php

class Lutador
{
    private $nome;
    private $nacionalidade;
    private $idade;
    private $altura;
    private $peso;
    private $categoria;
    private $vitorias;
    private $derrotas;
    private $empates;

    public function apresentar()
    {
        echo "Lutador: ". $this->getNome();
        echo "\nOrigem: ". $this->getNacionalidade();
        echo "\n". $this->getIdade(). " anos";
        echo "\n". $this->getAltura(). " M de altura";
        echo "\nPesando ". $this->getPeso(). " Kg";
        echo "\nGanhou: ". $this->getVitorias();
        echo "\nPedeu: ". $this->getDerrotas();
        echo "\nEmpatou: ". $this->getEmpates(). "\n";
    }

    public function status()
    {
        echo $this->getNome().
        "\né um peso ". $this->getCategoria().
        "\n". $this->getVitorias(). " Vitórias\n".
        $this->getDerrotas(). "Derrotas\n".
        $this->getEmpates(). "Empates\n";
    }

    public function ganhouLuta()
    {
        $this->setVitorias($this->getVitorias() + 1);
    }

    public function perdeuLuta()
    {
        $this->setDerrotas($this->getDerrotas() + 1);
    }

    public function empatouLuta()
    {
        $this->setEmpates($this->getEmpates() + 1);
    }

    public function __construct($nome, $nacionalidade, $idade, $altura, $peso, $vitorias, $derrotas, $empates)
    {
        $this->setNome($nome);
        $this->setNacionalidade($nacionalidade);
        $this->setIdade($idade);
        $this->setAltura($altura);
        $this->setPeso($peso);
        $this->setVitorias($vitorias);
        $this->setDerrotas($derrotas);
        $this->setEmpates($empates);
    }
    
    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getNacionalidade()
    {
        return $this->nacionalidade;
    }

    public function setNacionalidade($nacionalidade)
    {
        $this->nacionalidade = $nacionalidade;
    }

    public function getIdade()
    {
        return $this->idade;
    }

    public function setIdade($idade)
    {
        $this->idade = $idade;
    }

    public function getAltura()
    {
        return $this->altura;
    }   

    public function setAltura($altura)
    {
        $this->altura = $altura;
    }

    public function getPeso()
    {
        return $this->peso;
    }

    public function setPeso($peso)
    {   
        $this->peso = $peso;

        $this->setCategoria($peso);

    }

    public function getCategoria()
    {
        return $this->categoria;
    }

    public function setCategoria($peso) 
    {
        if ($peso < 52.2 ) {
            $this->categoria = "Inválido";
        } else if ($peso <= 70.3) {
            $this->categoria = "Leve";
        } else if ($peso <= 83.9) {
            $this->categoria = "Médio";
        } else if ($peso <= 120.2) {
            $this->categoria = "Pesado";
        } else {
            $this->categoria = "Inválido";
        }
    }

    public function getVitorias()
    {
        return $this->vitorias;
    }

    public function setVitorias($vitorias)
    {
        $this->vitorias = $vitorias;
    }

    public function getDerrotas()
    {
        return $this->derrotas;
    }

    public function setDerrotas($derrotas)
    {
        $this->derrotas = $derrotas;
    }

    public function getEmpates()
    {
        return $this->empates;
    }

    public function setEmpates($empates)
    {
        $this->empates = $empates;
    }

}