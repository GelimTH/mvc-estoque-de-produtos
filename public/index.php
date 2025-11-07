<?php
require_once __DIR__ . '/../Controller/ProdutoController.php';

$controller = new ProdutoController();

$action = $_GET['action'] ?? 'cadastro';

switch ($action) {
    case 'cadastro':
        $controller->cadastrarProduto();
        break;
    case 'visualizar':
        $controller->visualizarProdutos();
        break;
    case 'editar':
        $controller->editarProduto();
        break;
    case 'pdv':
        $controller->pdv();
        break;
    default:
        $controller->cadastrarProduto();
        break;
}