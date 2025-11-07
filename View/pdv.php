<?php 
$status = $_GET['status'] ?? null; 
$busca = $_GET['busca'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ponto de Venda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'nav.php'; ?>
    
    <div class="container mt-5">
        <h1 class="text-center mb-4">🛒 Ponto de Venda (PDV)</h1>
        
        <?php if ($status === 'venda_sucesso'): ?>
            <div class="alert alert-success text-center" role="alert">Venda realizada com sucesso!</div>
        <?php elseif ($status === 'venda_erro'): ?>
            <div class="alert alert-danger text-center" role="alert">Erro na venda ou estoque insuficiente!</div>
        <?php elseif ($status === 'exclusao_sucesso'): ?>
            <div class="alert alert-warning text-center" role="alert">Produto excluído com sucesso!</div>
        <?php endif; ?>
        
        <div class="card p-4 shadow-sm mb-4">
            <form action="index.php" method="GET">
                <input type="hidden" name="action" value="pdv">
                <div class="mb-3">
                    <label for="busca" class="form-label">Buscar Produto</label>
                    <input type="text" class="form-control form-control-lg" id="busca" name="busca" 
                           placeholder="Digite o nome ou código do produto" value="<?= htmlspecialchars($busca) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">🔍 Buscar</button>
            </form>
        </div>

        <?php if (!empty($produtos)): ?>
            <h2 class="mt-4">Resultados da Busca:</h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Imagem</th>
                            <th>Cód</th>
                            <th>Nome</th>
                            <th>Estoque</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><img src="public/imagens/<?= $produto['imagem'] ?>" alt="<?= $produto['nome'] ?>" width="60" class="img-thumbnail"></td>
                                <td><?= $produto['cod'] ?></td>
                                <td><strong><?= $produto['nome'] ?></strong></td>
                                <td><span class="badge bg-info text-dark"><?= $produto['quantidade'] ?></span></td>
                                <td>
                                    <form action="index.php?action=pdv" method="POST" class="d-inline-block me-2">
                                        <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                        <input type="hidden" name="busca" value="<?= htmlspecialchars($busca) ?>">
                                        <input type="hidden" name="action" value="pdv">
                                        <div class="input-group">
                                            <input type="number" name="quantidadeVendida" class="form-control form-control-sm" min="1" max="<?= $produto['quantidade'] ?>" placeholder="Qtd" style="width: 70px;">
                                            <button type="submit" name="vender" class="btn btn-success btn-sm" <?= $produto['quantidade'] == 0 ? 'disabled' : '' ?>>Vender</button>
                                        </div>
                                    </form>
                                    
                                    <a href="index.php?action=editar&id=<?= $produto['id'] ?>" class="btn btn-warning btn-sm me-2" title="Editar">✏️</a>
                                    <form action="index.php?action=pdv" method="POST" class="d-inline-block">
                                        <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                        <input type="hidden" name="busca" value="<?= htmlspecialchars($busca) ?>">
                                        <input type="hidden" name="action" value="pdv">
                                        <button type="submit" name="excluir" class="btn btn-danger btn-sm" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir o produto <?= $produto['nome'] ?>?');">❌</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif(isset($_GET['busca'])): ?>
            <div class="alert alert-info text-center" role="alert">
                Nenhum produto encontrado com o termo "<?= htmlspecialchars($busca) ?>".
            </div>
        <?php else: ?>
            <div class="alert alert-secondary text-center" role="alert">
                Utilize o campo de busca acima para encontrar produtos.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>