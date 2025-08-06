<?php
class Produto {
    public $nome;
    public $quantidade;
    public $preco;

    public function __construct($nome, $quantidade, $preco) {
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->preco = $preco;
    }

    public function entrada($quantidade) {
        if ($quantidade <= 0) throw new Exception("A quantidade de entrada deve ser positiva.");
        $this->quantidade += $quantidade;
    }

    public function saida($quantidade) {
        if ($quantidade <= 0) throw new Exception("A quantidade de saída deve ser positiva.");
        if ($quantidade > $this->quantidade) throw new Exception("Estoque insuficiente.");
        $this->quantidade -= $quantidade;
    }
}
