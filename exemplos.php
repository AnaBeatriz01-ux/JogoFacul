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

    $exemplos = [
        ['id' => 1, 'nome' => 'Ilustração',  'categoria' => 'Ilustração', 'descricao' => 'Ilustrações completas e personalizadas do seu personagem.', 'preco' => 150.00, 'thumb' => 'thumb-3'],
        ['id' => 2, 'nome' => 'Chibi',        'categoria' => 'Chibi',       'descricao' => 'Versão fofa e compacta do seu personagem no estilo chibi.', 'preco' => 50.00,  'thumb' => 'thumb-2'],
        ['id' => 3, 'nome' => 'Splash Art',   'categoria' => 'Splash Art',  'descricao' => 'Arte de impacto com composição dramática e fundo elaborado.', 'preco' => 100.00, 'thumb' => 'thumb-1'],
    ];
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
            <div class="product-grid">

                <?php foreach ($exemplos as $item): ?>
                <a href="produto.php?id=<?= $item['id'] ?>" style="text-decoration: none;">
                    <div class="product-card">
                        <div class="product-thumb <?= $item['thumb'] ?>"></div>
                        <div class="product-content">
                            <span class="category"><?= $item['categoria'] ?></span>
                            <h3><?= $item['nome'] ?></h3>
                            <p><?= $item['descricao'] ?></p>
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