<?php
interface IRepositorioProduto {
    public function salvar($produto);
    public function buscarPorNome($nome);
    public function listarTodos();
}
