<?php 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'nav.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center mb-4">📚 Inventário de Produtos</h1>
        
        <?php if (empty($produtos)): ?>
             <div class="alert alert-warning text-center" role="alert">
                Nenhum produto cadastrado no banco de dados.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Cód</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Validade</th>
                            <th>Qtd</th>
                            <th>Preço Unitário</th>
                            <th>Preço Pacote</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= $produto['id'] ?></td>
                                <td><?= $produto['cod'] ?></td>
                                <td><strong><?= $produto['nome'] ?></strong></td>
                                <td><?= $produto['categoria'] ?></td>
                                <td><?= date('d/m/Y', strtotime($produto['validade'])) ?></td>
                                <td><span class="badge bg-primary"><?= $produto['quantidade'] ?></span></td>
                                <td>R$ <?= number_format($produto['preco_unitario'], 2, ',', '.') ?></td>
                                <td>R$ <?= number_format($produto['preco_pacote'], 2, ',', '.') ?></td>
                                <td>
                                    <a href="index.php?action=editar&id=<?= $produto['id'] ?>" class="btn btn-warning btn-sm" title="Editar">✏️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>