<?php

interface Controlador 
{
    public function ligar();
    public function desligar();
    public function abrirMenu();
    public function fecharMenu();
    public function maisVolume();
    public function menosVolume();
    public function ligarMudo();
    public function desligarMudo();
    public function play();
    public function pause();
}



interface GatewayInterface
{
    public function fazerPagamento();
}

class MercadoPagoAPI implements GatewayInterface
{
    public function fazerPagamento() {
        // Usar o mercado pago ...
    }
}

class UolPagamentoAPI implements GatewayInterface
{
    public function fazerPagamento() {
        // Usar o uol ...
    }
}

class FakeAPI implements GatewayInterface
{
    public function fazerPagamento() {
        // Finjindo que fez
    }
}

class Venda 
{
    public function pagar(GatewayInterface $gateway)
    {
        $gateway->fazerPagamento();
        // Vai no banco de dados e add
        // Linha na tabela pagamento.
        
    }
}

$venda = new Venda();
$venda->pagar(new UolPagamentoAPI());

// Testes automatizados
$venda = new Venda();
$venda->pagar(new FakeAPI());

$db->buscoPagamento();

// Ve se não existir não funciona.