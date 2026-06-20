<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stellarune</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php
        $nome = "Stellarune";
        require 'includes/config.php';
        require 'includes/dados.php';
        require 'includes/header.php';

        // Mostra só os 3 primeiros como destaque
        $destaques = array_slice($produtos, 0, 3);
    ?>

    <!-- HERO -->

    <section class="hero">

        <div class="container">

            <!-- ÍCONE / AVATAR DO ARTISTA -->

            <div class="preview">

                <div class="preview-image">
                    <i class="bi bi-person-circle"></i>
                </div>

            </div>

            <!-- CONTEÚDO TEXTUAL — secondary focus -->

            <div class="hero-content">

                <span>STELLARUNE COMMISSIONS !!</span>

                <h1>
                    Transforme suas ideias
                    em arte personalizada
                    do seu jeitinho!
                </h1>

                <p>
                    Artes feitas especificamente para você
                    por uma artista apaixonada. Dê vida ao seu
                    universo com apenas um toque.
                </p>

                <div class="buttons">
                    <a href="exemplos.php" class="btn btn-primary">Explorar Catálogo</a>
                    <a href="exemplos.php" class="btn btn-secondary">Categorias</a>
                </div>

            </div>

        </div>

    </section>

    <!-- PRODUTOS -->

    <section class="products">

        <div class="container">

            <div class="section-title">
                <span>CATÁLOGO</span>
                <h2>Exemplos</h2>
            </div>

            <div class="product-grid">

                <!-- FOREACH: percorre os destaques vindos do banco de dados -->
                <?php foreach ($destaques as $item): ?>
                <?php $linkProduto = ($item['categoria'] === 'Splash Art') ? 'erro.php' : 'produto.php?id=' . $item['id']; ?>
                <div class="product-card">
                    <?php if (!empty($item['imagem'])): ?>
                        <div class="product-thumb" style="background-image: url('<?= htmlspecialchars($item['imagem']) ?>'); background-size: cover; background-position: top center;"></div>
                    <?php else: ?>
                        <div class="product-thumb <?= $item['thumb'] ?>"></div>
                    <?php endif; ?>
                    <div class="product-content">
                        <span class="category"><?= htmlspecialchars($item['categoria']) ?></span>
                        <h3><?= htmlspecialchars($item['nome']) ?></h3>
                        <p><?= htmlspecialchars($item['descricao']) ?></p>
                        <div class="price">
                            <strong><?= formatarPreco($item['preco']) ?></strong>
                            <a href="<?= $linkProduto ?>" class="btn btn-primary">Ver</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <?php require 'includes/footer.php'; ?>

</body>
</html>