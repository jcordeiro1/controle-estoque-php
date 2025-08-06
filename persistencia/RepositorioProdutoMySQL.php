<?php
require_once __DIR__ . '/IRepositorioProduto.php';
require_once __DIR__ . '/Conexao.php';
require_once __DIR__ . '/../negocios/Produto.php';

class RepositorioProdutoMySQL implements IRepositorioProduto {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexao::getInstance();
    }

    public function salvar($produto) {
        $existe = $this->buscarPorNome($produto->nome);
        if ($existe) {
            $stmt = $this->pdo->prepare("UPDATE produtos SET quantidade=?, preco=? WHERE nome=?");
            $stmt->execute([$produto->quantidade, $produto->preco, $produto->nome]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO produtos (nome, quantidade, preco) VALUES (?, ?, ?)");
            $stmt->execute([$produto->nome, $produto->quantidade, $produto->preco]);
        }
    }

    public function buscarPorNome($nome) {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE nome = ?");
        $stmt->execute([$nome]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dados) {
            return new Produto($dados['nome'], $dados['quantidade'], $dados['preco']);
        }
        return null;
    }

    public function listarTodos() {
        $stmt = $this->pdo->query("SELECT * FROM produtos");
        $produtos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $produtos[] = new Produto($row['nome'], $row['quantidade'], $row['preco']);
        }
        return $produtos;
    }
}
