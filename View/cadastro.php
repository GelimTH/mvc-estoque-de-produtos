<?php 
$status = $_GET['status'] ?? null; 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'nav.php'; ?>
    
    <div class="container mt-5">
        <h1 class="text-center mb-4">✨ Cadastro de Produtos</h1>
        
        <?php if ($status === 'sucesso'): ?>
            <div class="alert alert-success text-center" role="alert">Produto cadastrado com sucesso!</div>
        <?php elseif ($status === 'erro'): ?>
            <div class="alert alert-danger text-center" role="alert">Erro ao cadastrar produto. Tente novamente.</div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <form action="index.php?action=cadastro" method="POST" enctype="multipart/form-data" class="p-4 border rounded shadow-sm">
                    
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="codProduto" class="form-label">COD Produto</label>
                            <input type="text" class="form-control" id="codProduto" name="codProduto" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="validade" class="form-label">Validade</label>
                            <input type="date" class="form-control" id="validade" name="validade" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nomeProduto" class="form-label">Nome Produto</label>
                        <input type="text" class="form-control" id="nomeProduto" name="nomeProduto" required>
                    </div>
                    
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="categoria" class="form-label">Categoria</label>
                            <input type="text" class="form-control" id="categoria" name="categoria" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="quantidade" class="form-label">Quantidade</label>
                            <input type="number" class="form-control" id="quantidade" name="quantidade" required min="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="precoUnitario" class="form-label">Preço Unitário (R$)</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" step="0.01" class="form-control" id="precoUnitario" name="precoUnitario" required min="0">
                            </div>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="precoPacote" class="form-label">Preço Pacote (R$)</label>
                             <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" step="0.01" class="form-control" id="precoPacote" name="precoPacote" required min="0">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="imagemProduto" class="form-label">Imagem do Produto</label>
                        <input type="file" class="form-control" id="imagemProduto" name="imagemProduto" required>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg mt-3">✅ Cadastrar Produto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>