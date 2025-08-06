<?php
require_once __DIR__ . '/../persistencia/RepositorioProdutoMySQL.php';
require_once __DIR__ . '/../negocios/ServicoEstoque.php';

$repositorio = new RepositorioProdutoMySQL();
$servico = new ServicoEstoque($repositorio);

// Mensagens do fluxo
$status = [];
try {
    $status[] = "<strong>Cadastrando produtos...</strong>";
    $servico->cadastrarProduto("Camiseta", 10, 29.90);
    $servico->cadastrarProduto("Tênis", 20, 149.90);

    $status[] = "<strong>Registrando entrada de estoque...</strong>";
    $servico->registrarEntrada("Camiseta", 5);

    $status[] = "<strong>Registrando saída de estoque...</strong>";
    $servico->registrarSaida("Camiseta", 8);
    $servico->registrarSaida("Tênis", 5);

} catch (Exception $e) {
    $status[] = "<span style='color:red;'>Erro: " . $e->getMessage() . "</span>";
}

// Tabela de produtos
$produtosHtml = "";
foreach ($servico->listarProdutos() as $p) {
    $produtosHtml .= "
        <tr>
            <td>{$p->nome}</td>
            <td>{$p->quantidade}</td>
            <td>R$ " . number_format($p->preco, 2, ',', '.') . "</td>
        </tr>";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Simulação de Controle de Estoque</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Simulação de Controle de Estoque</h1>
    <div class="status">
        <?php echo implode("<br>", $status); ?>
    </div>
    <table>
        <tr>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço</th>
        </tr>
        <?php echo $produtosHtml; ?>
    </table>
    <div class="fim">
        ===== FIM DA EXECUÇÃO =====
    </div>
</div>
</body>
</html>
