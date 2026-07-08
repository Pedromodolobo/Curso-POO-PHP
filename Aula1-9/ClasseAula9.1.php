<?php

require_once("ClasseAula9.0.php");
require_once("InterfaceAula9.php");

class Livro implements Publicacao
{
    private $titulo;
    private $autor;
    private $totPaginas;
    private $pagAtual;
    private $aberto;
    private $leitor;

    public function __construct($titulo, $autor, $totPaginas, Pessoa $leitor)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->totPaginas = $totPaginas;
        $this->aberto = false;
        $this->pagAtual = 0;
        $this->leitor = $leitor;
    }

    public function detalhes()
    {
        echo "\nO titulo do lévro é: {$this->getTitulo()}".
        "\nO autor é: {$this->getAutor()}".
        "\nO livro possúi um total de {$this->getTotPaginas()}".
        "\nVocê esta atualmente na página: {$this->getPagAtual()}".
        "\nO livro está atualmente: ". (($this->getAberto() == 1) ? "Aberto":"Fechado").
        "\nO leitor atual é: {$this->leitor->getNome()}\n";
    }

    public function abrir()
    {
        $this->aberto = true;
    }

    public function fechar()
    {
        $this->aberto = false;
    }

    public function folhear($p)
    {
        if ($p > $this->getTotPaginas() || $p < 0) {
            echo "O número da página solicitada é inválida!";
            $this->pagAtual = 0;
        } else {
            $this->pagAtual = $p;
        }
    }

    public function avancarPagina()
    {
        $this->pagAtual += 1;
    }

    public function voltarPagina()
    {
        if ($this->pagAtual != 0) {
            $this->pagAtual -= 1;
        } else {
            echo "Você já esta na pagina 0!";
        }
    }


    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function getAutor()
    {
        return $this->autor;
    }

    public function setAutor($autor)
    {
        $this->autor = $autor;
    }

    public function getTotPaginas()
    {
        return $this->totPaginas;
    }

    public function setTotPaginas($totPaginas)
    {
        $this->totPaginas = $totPaginas;
    }

    public function getPagAtual()
    {
        return $this->pagAtual;
    }

    public function setPagAtual($pagAtual)
    {
        $this->pagAtual = $pagatual;
    }

    public function getAberto()
    {
        return $this->aberto;
    }

    public function setAberto($aberto)
    {
        $this->aberto = $aberto;
    }

    public function getLeitor()
    {
        return $this->leitor;
    }

    public function setLeitor($leitor)
    {
        $this->leitor = $leitor;
    }
}