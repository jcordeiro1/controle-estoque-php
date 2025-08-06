<?php
require_once __DIR__ . '/IRepositorioProduto.php';

class RepositorioProdutoMemoria implements IRepositorioProduto {
    private $produtos = [];

    public function salvar($produto) {
        foreach ($this->produtos as $i => $p) {
            if ($p->nome === $produto->nome) {
                $this->produtos[$i] = $produto;
                return;
            }
        }
        $this->produtos[] = $produto;
    }

    public function buscarPorNome($nome) {
        foreach ($this->produtos as $p) {
            if ($p->nome === $nome) return $p;
        }
        return null;
    }

    public function listarTodos() {
        return $this->produtos;
    }
}
