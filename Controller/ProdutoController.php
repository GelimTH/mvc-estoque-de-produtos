<?php
require_once __DIR__ . '/../Model/ProdutoModel.php';

class ProdutoController {
    private $model;

    public function __construct() {
        $this->model = new ProdutoModel();
    }
    
    public function cadastrarProduto() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $data['imagem'] = $this->handleImageUpload();

            if ($this->model->salvarProduto($data)) {
                header("Location: index.php?action=cadastro&status=sucesso");
            } else {
                header("Location: index.php?action=cadastro&status=erro");
            }
            exit;
        }
        $status = $_GET['status'] ?? null;
        require_once __DIR__ . '/../View/cadastro.php';
    }
    
    public function visualizarProdutos() {
        $produtos = $this->model->buscarTodos();
        require_once __DIR__ . '/../View/visualizar.php';
    }

    public function editarProduto() {
        $id = $_GET['id'] ?? null;
        $status = $_GET['status'] ?? null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $produtoAtual = $this->model->buscarPorId($data['id']);
            $data['imagem'] = $this->handleImageUpload() ?? $produtoAtual['imagem']; 
            if ($this->model->editarProduto($data)) {
                $status = 'sucesso';
            } else {
                $status = 'erro';
            }
            header("Location: index.php?action=editar&id={$data['id']}&status={$status}");
            exit;
        }

        $produto = $this->model->buscarPorId($id);
        if (!$produto) die("Produto não encontrado.");
        
        require_once __DIR__ . '/../View/editar.php';
    }
    
    public function pdv() {
        $produtos = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $busca = $_POST['busca'] ?? '';
            
            if (isset($_POST['vender'])) {
                $status = $this->model->venderProduto($_POST['id'], (int)$_POST['quantidadeVendida']) ? 'venda_sucesso' : 'venda_erro';
            } elseif (isset($_POST['excluir'])) {
                 $status = $this->model->excluirProduto($_POST['id']) ? 'exclusao_sucesso' : 'exclusao_erro';
            }
            header("Location: index.php?action=pdv&status={$status}&busca=" . urlencode($busca));
            exit;
            
        } elseif (isset($_GET['busca'])) {
            $produtos = $this->model->buscarPdv($_GET['busca']);
        }

        require_once __DIR__ . '/../View/pdv.php';
    }

    private function handleImageUpload() {
        if (!isset($_FILES['imagemProduto']) || $_FILES['imagemProduto']['error'] !== UPLOAD_ERR_OK) {
            return null; 
        }

        $nomeTemporario = $_FILES['imagemProduto']['tmp_name'];
        $nomeOriginal = basename($_FILES['imagemProduto']['name']);
        
        $uploadDir = __DIR__ . '/../public/imagens/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
        $nomeUnico = md5(uniqid(rand(), true)) . '.' . $extensao;
        $caminhoDestino = $uploadDir . $nomeUnico;
        
        if (move_uploaded_file($nomeTemporario, $caminhoDestino)) {
            return $nomeUnico;
        }
        return null;
    }
}