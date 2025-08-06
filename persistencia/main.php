<?php
require_once __DIR__ . '/../persistencia/RepositorioProdutoMySQL.php';
$repositorio = new RepositorioProdutoMySQL();


$repositorio = new RepositorioProdutoMemoria();
$servico = new ServicoEstoque($repositorio);

echo "\n===== SIMULAÇÃO DE CONTROLE DE ESTOQUE =====\n";

try {
    echo "\nCadastrando produtos...\n";
    $servico->cadastrarProduto("Camiseta", 10, 29.90);
    $servico->cadastrarProduto("Tênis", 20, 149.90);

    echo "\nRegistrando entrada de estoque...\n";
    $servico->registrarEntrada("Camiseta", 5);

    echo "\nRegistrando saída de estoque...\n";
    $servico->registrarSaida("Camiseta", 8);
    $servico->registrarSaida("Tênis", 5);

} catch (Exception $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}

echo "\nProdutos em estoque:\n";
foreach ($servico->listarProdutos() as $p) {
    echo "- {$p->nome}: {$p->quantidade} unidades | Preço: R$ " . number_format($p->preco, 2, ',', '.') . "\n";
}

echo "\n===== FIM DA EXECUÇÃO =====\n";
