<?php 

if (!isset($produto)) {
    header("Location: index.php?action=visualizar");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - <?= $produto['nome'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'nav.php'; ?>
    
    <div class="container mt-5">
        <h1 class="text-center mb-4">✏️ Editar Produto</h1>
        
        <?php if (isset($status) && $status === 'sucesso'): ?>
            <div class="alert alert-success text-center" role="alert">Produto atualizado com sucesso!</div>
        <?php elseif (isset($status) && $status === 'erro'): ?>
            <div class="alert alert-danger text-center" role="alert">Erro ao atualizar produto.</div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <form action="index.php?action=editar&id=<?= $produto['id'] ?>" method="POST" enctype="multipart/form-data" class="p-4 border rounded shadow-sm">
                    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                    
                    <div class="mb-3">
                        <label for="cod" class="form-label">COD Produto</label>
                        <input type="text" class="form-control" id="cod" name="cod" value="<?= $produto['cod'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome do Produto</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= $produto['nome'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoria</label>
                        <input type="text" class="form-control" id="categoria" name="categoria" value="<?= $produto['categoria'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="validade" class="form-label">Validade</label>
                        <input type="date" class="form-control" id="validade" name="validade" value="<?= $produto['validade'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantidade" class="form-label">Quantidade</label>
                        <input type="number" class="form-control" id="quantidade" name="quantidade" value="<?= $produto['quantidade'] ?>" required>
                    </div>
                    
                    <div class="row">
                         <div class="mb-3 col-md-6">
                            <label for="preco_unitario" class="form-label">Preço Unitário (R$)</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" step="0.01" class="form-control" id="preco_unitario" name="preco_unitario" value="<?= $produto['preco_unitario'] ?>" required>
                            </div>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="preco_pacote" class="form-label">Preço Pacote (R$)</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" step="0.01" class="form-control" id="preco_pacote" name="preco_pacote" value="<?= $produto['preco_pacote'] ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="imagemProduto" class="form-label">Alterar Imagem (Atual: **<?= $produto['imagem'] ?>**)</label>
                        <input type="file" class="form-control" id="imagemProduto" name="imagemProduto">
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg mt-3">💾 Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>