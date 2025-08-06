<?php
class Conexao {
    private static $pdo;

    public static function getInstance() {
        if (!isset(self::$pdo)) {
            self::$pdo = new PDO(
                'mysql:host=localhost;dbname=controle_estoque;charset=utf8',
                'root', // usuário padrão do XAMPP
                ''      // senha padrão do XAMPP (vazio)
            );
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$pdo;
    }
}
