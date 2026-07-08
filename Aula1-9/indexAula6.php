<?php

require_once "ClasseAula6.php";

$c = new ControleRemoto();

$c->maisVolume();

$c->abrirMenu();

class GatewayPagamento 
{
    public function fazerPagamento() 
    {
        // mercado pago...
    }
}

class Venda 
{
    public function pagar(GatewayPagamentoInterface $gateway)
    {
        $gateway->fazerPagamento();
        // Vai no banco de dados e add
        // Linha na tabela pagamento.
        
    }
}
