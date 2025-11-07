<?php
class Database {
    private static $pdo = null;
    private $dbFile = __DIR__ . "/../data/meuBancoDedados.sqlite"; 

    public function connect() {
        if (self::$pdo === null) {
            try {
                if (!is_dir(__DIR__ . "/../data")) {
                    mkdir(__DIR__ . "/../data", 0777, true);
                }

                self::$pdo = new PDO("sqlite:" . $this->dbFile);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $this->createTable();
                
            } catch (PDOException $e) {
                die("Erro ao conectar ao banco de dados: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }

    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS produtos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            cod TEXT NOT NULL,
            nome TEXT NOT NULL,
            categoria TEXT NOT NULL,
            validade DATE NOT NULL,
            quantidade INTEGER NOT NULL,
            preco_unitario REAL NOT NULL,
            preco_pacote REAL NOT NULL,
            imagem TEXT NOT NULL
        )";
        self::$pdo->exec($sql);
    }
}