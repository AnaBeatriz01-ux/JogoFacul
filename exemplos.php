<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplos — Stellarune</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php
    $nome = "Stellarune";
    require 'includes/dados.php';
    require 'includes/header.php';
    // Filtro de prazo é feito em JavaScript no navegador (ver assets/js/script.js).
    // O PHP só entrega TODOS os produtos com o atributo data-prazo em cada card.
?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span>PORTFÓLIO</span>
                <h1>Exemplos de Artes</h1>
                <p>Clique em um card para ver mais detalhes!</p>
            </div>
        </div>
    </section>

    <section class="products">
        <div class="container">

            <!-- FILTRO POR PRAZO DE ENTREGA (filtragem 100% em JS, sem reload) -->
            <div class="d-flex flex-wrap align-items-center gap-2 justify-content-center mb-4">
                <label for="filtroPrazo" class="fw-bold" style="color: var(--text-secondary);">Filtrar por prazo de entrega:</label>
                <select id="filtroPrazo" class="form-select" style="max-width: 280px; background: rgba(0,0,0,0.2); color: var(--text-primary); border-color: var(--border);">
                    <option value="0">Todos os prazos</option>
                    <option value="1">Até 1 semana</option>
                    <option value="2">Até 2 semanas</option>
                    <option value="3">3 semanas ou mais (todos)</option>
                </select>
            </div>

            <p id="msgVazio" class="text-center" style="color: var(--text-muted); display: none;">
                Nenhuma comissão encontrada para esse prazo.
            </p>

            <div class="product-grid" id="gridProdutos">

                <?php foreach ($produtos as $item): ?>
                <?php $linkProduto = ($item['categoria'] === 'Splash Art') ? 'erro.php' : 'produto.php?id=' . $item['id']; ?>
                <a href="<?= $linkProduto ?>" style="text-decoration: none;" class="produto-link" data-prazo="<?= $item['prazo'] ?>">
                    <div class="product-card">
                        <div class="product-thumb <?= empty($item['imagem']) ? $item['thumb'] : '' ?>">
                            <?php if (!empty($item['imagem'])): ?>
                                <img src="<?= htmlspecialchars($item['imagem']) ?>" alt="<?= htmlspecialchars($item['nome']) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="product-content">
                            <span class="category"><?= htmlspecialchars($item['categoria']) ?></span>
                            <h3><?= htmlspecialchars($item['nome']) ?></h3>
                            <p><?= htmlspecialchars($item['descricao']) ?></p>
                            <p style="font-size:0.8rem; color: var(--text-muted);">
                                <i class="bi bi-clock"></i> Prazo: <?= $item['prazo'] ?> semana<?= $item['prazo'] > 1 ? 's' : '' ?>
                            </p>
                            <div class="price">
                                <strong><?= formatarPreco($item['preco']) ?></strong>
                                <span style="font-size:0.8rem; color: var(--text-muted);">Ver detalhes →</span>
                            </div>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

<?php require 'includes/footer.php'; ?>

</body>
</html>