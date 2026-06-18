<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Mim — Stellarune</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php
    $nome = "Stellarune";

    // Puxa o arquivo com os arrays e funções
    require 'includes/dados.php';
    require 'includes/header.php';
?>

    <section class="hero">
        <div class="container">
            <div class="preview">
                <div class="preview-image">
                    <i class="bi bi-person-circle"></i>
                </div>
            </div>
            <div class="hero-content">
                <span>SOBRE MIM</span>

                <!-- Array $artista: pegando o nome e profissão -->
                <h1><?= $artista['nome'] ?></h1>
                <p><?= $artista['profissao'] ?></p>

                <!-- IF: verifica se a artista está disponível para comissões -->
                <?php if ($artista['disponivel']): ?>
                    <!-- Bootstrap: badge de disponibilidade -->
                    <span class="badge" style="background: #75CBD1; color: #0C0D45; font-size: 0.85rem; padding: 0.5rem 1rem;">
                        ✦ Disponível para comissões!
                    </span>
                <?php else: ?>
                    <!-- Bootstrap: badge de indisponível -->
                    <span class="badge bg-danger" style="font-size: 0.85rem; padding: 0.5rem 1rem;">
                        ✦ Indisponível no momento.
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="products">
        <div class="container">

            <div class="section-title">
                <span>QUEM SOU EU</span>
                <h2>Um pouco sobre mim</h2>
            </div>

            <!-- Bootstrap: row e col para dividir bio, habilidades e softwares -->
            <div class="row g-4">

                <!-- BIO: Array $artista campos bio e bio2 -->
                <div class="col-12 col-md-6">
                    <div class="product-card h-100">
                        <div class="product-content">
                            <span class="category">Bio</span>
                            <p><?= $artista['bio'] ?></p>
                            <p class="mt-2"><?= $artista['bio2'] ?></p>
                        </div>
                    </div>
                </div>

                <!-- HABILIDADES: FOREACH no array $artista['habilidades'] -->
                <div class="col-12 col-md-3">
                    <div class="product-card h-100">
                        <div class="product-content">
                            <span class="category">Habilidades</span>
                            <!-- Bootstrap: d-flex e badge para cada habilidade -->
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <?php foreach ($artista['habilidades'] as $hab): ?>
                                    <span class="badge" style="background: var(--accent-glow); color: var(--accent); border: 1px solid var(--border); font-size: 0.8rem; padding: 0.4rem 0.8rem;">
                                        <?= $hab ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SOFTWARES: FOREACH no array $artista['softwares'] -->
                <div class="col-12 col-md-3">
                    <div class="product-card h-100">
                        <div class="product-content">
                            <span class="category">Softwares</span>
                            <!-- Bootstrap: d-flex e badge para cada software -->
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <?php foreach ($artista['softwares'] as $sw): ?>
                                    <span class="badge" style="background: var(--accent2-glow); color: var(--text-secondary); border: 1px solid var(--border); font-size: 0.8rem; padding: 0.4rem 0.8rem;">
                                        <?= $sw ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- REDES SOCIAIS: Array $artista['redes'] -->
            <div class="section-title mt-5">
                <span>ME ENCONTRE</span>
                <h2>Redes Sociais</h2>
            </div>

            <!-- Bootstrap: d-flex e justify-content-center nos botões -->
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="<?= $artista['redes']['twitter'] ?>" class="btn btn-secondary">Twitter / X</a>
                <a href="<?= $artista['redes']['instagram'] ?>" class="btn btn-secondary">Instagram</a>
                <a href="<?= $artista['redes']['ko-fi'] ?>" class="btn btn-primary">Ko-fi ☕</a>
            </div>

        </div>
    </section>

    <!-- Bootstrap JS ! -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require 'includes/footer.php'; ?>

</body>
</html>