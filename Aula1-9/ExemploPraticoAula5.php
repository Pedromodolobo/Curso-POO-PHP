<?php


class ContaBanco
{
    public $numConta;
    protected $tipo;
    private $dono;
    private $saldo;
    private $status;

    public function __construct()
    {
        $this->status = false;
        $this->saldo = 0;
    }

    public function abrirConta($tipoConta)
    {
        $this->setStatus(true);

        if ($tipoConta == "cc") {
            $this->setTipo("cc");
            $this->depositar(50);
        } else {
            $this->setTipo("cp");
            $this->depositar(150);
        }

    }

    public function fecharConta()
    {
        if ($this->getSaldo() != 0) {
            if ($this->getSaldo() < 0) {
                echo "Não é possivel fechar a conta pois há débito em conta.";
            } else {
                echo "Não é possivel fechar a conta pois há saldo em conta.";
            }
        } else {
            $this->setStatus(false);
        }
    }

    public function depositar($deposito)
    {
        if ($this->getStatus() == false) {
            echo "Não é possivel fazer um deposito, pois a conta esta desativada.";
        } else {
            $this->saldo += $deposito;
            echo "Depósito bem sucedido!";
        }
    }

    public function sacar($saque)
    {
        if ($this->getStatus() == false) {
            echo "Não é possivel fazer um saque, pois a conta esta desativada.";
        } else {
            if ($this->getSaldo() < $saque) {
                echo "Saldo insuficiente.";
            } else {
                $this->saldo -= $saque;
                echo "Saque bem sucedido!";
            }
        }
    }

    public function pagarMensal()
    {
        if ($this->getTipo() == "cc") {
            $this->saldo -= 12;
        } else {
            $this->saldo -= 20;
        }
    }

    //Métodos Especiais

    public function getNumConta()
    {
        return $this->conta;
    }

    public function setNumConta($numConta)
    {
        $this->numConta = $numConta;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {   
        $this->tipo = $tipo;
    }

    public function getDono()
    {
        return $this->dono;
    }

    public function setDono($dono)
    {
        $this->dono = $dono;
    }

    public function getSaldo()
    {
        return $this->saldo;
    }

    public function setSaldo($saldo)
    {
        $this->saldo = $saldo;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }

}