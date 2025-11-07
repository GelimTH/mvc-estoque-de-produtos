<?php
require_once __DIR__ . '/../config/Database.php';

class ProdutoModel {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->connect();
    }

    public function salvarProduto($data) {
        $sql = "INSERT INTO produtos 
            (cod, nome, categoria, validade, quantidade, preco_unitario, preco_pacote, imagem) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['codProduto'],
            $data['nomeProduto'],
            $data['categoria'],
            $data['validade'],
            $data['quantidade'],
            $data['precoUnitario'],
            $data['precoPacote'],
            $data['imagem']
        ]);
    }

    public function buscarTodos() {
        $res = $this->pdo->query("SELECT * FROM produtos ORDER BY nome ASC");
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function editarProduto($data) {
        $sql = "UPDATE produtos SET 
            cod = ?, nome = ?, categoria = ?, validade = ?, quantidade = ?, 
            preco_unitario = ?, preco_pacote = ?, imagem = ?
            WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['cod'],
            $data['nome'],
            $data['categoria'],
            $data['validade'],
            $data['quantidade'],
            $data['preco_unitario'],
            $data['preco_pacote'],
            $data['imagem'], 
            $data['id']
        ]);
    }
    
    public function buscarPdv($termo) {
        $termo = "%$termo%";
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE nome LIKE ? OR cod LIKE ?");
        $stmt->execute([$termo, $termo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function venderProduto($id, $quantidadeVendida) {
        $produto = $this->buscarPorId($id);
        if (!$produto || $produto['quantidade'] < $quantidadeVendida) {
            return false;
        }
        $novaQuantidade = $produto['quantidade'] - $quantidadeVendida;
        $stmt = $this->pdo->prepare("UPDATE produtos SET quantidade = ? WHERE id = ?");
        return $stmt->execute([$novaQuantidade, $id]);
    }

    public function excluirProduto($id) {
        $stmt = $this->pdo->prepare("DELETE FROM produtos WHERE id = ?");
        return $stmt->execute([$id]);
    }
}