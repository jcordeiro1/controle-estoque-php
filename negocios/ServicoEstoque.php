<?php
require_once __DIR__ . '/Produto.php';
require_once __DIR__ . '/../persistencia/IRepositorioProduto.php';

class ServicoEstoque {
    private $repositorio;

    public function __construct(IRepositorioProduto $repositorio) {
        $this->repositorio = $repositorio;
    }

    public function cadastrarProduto($nome, $quantidade, $preco) {
        if ($this->repositorio->buscarPorNome($nome)) {
            throw new Exception("Produto já existe!");
        }
        $produto = new Produto($nome, $quantidade, $preco);
        $this->repositorio->salvar($produto);
    }

    public function registrarEntrada($nome, $quantidade) {
        $produto = $this->repositorio->buscarPorNome($nome);
        if (!$produto) throw new Exception("Produto não encontrado!");
        $produto->entrada($quantidade);
        $this->repositorio->salvar($produto);
    }

    public function registrarSaida($nome, $quantidade) {
        $produto = $this->repositorio->buscarPorNome($nome);
        if (!$produto) throw new Exception("Produto não encontrado!");
        $produto->saida($quantidade);
        $this->repositorio->salvar($produto);
    }

    public function listarProdutos() {
        return $this->repositorio->listarTodos();
    }
}
