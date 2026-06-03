<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Mim — Stellarune</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body>

<?php
    $nome = "Stellarune";
    require 'includes/dados.php';
    require 'includes/header.php';
?>

    <!-- SOBRE -->
    <section class="hero">
        <div class="container">

            <div class="preview">
                <div class="preview-image">
                    <i class="bi bi-person-circle"></i>
                </div>
            </div>

            <div class="hero-content">
                <span>SOBRE MIM</span>
                <h1><?= $artista['nome'] ?></h1>
                <p><?= $artista['profissao'] ?></p>

                <?php if ($artista['disponivel']): ?>
                    <p style="color: #75CBD1; font-weight: 700;">✦ Disponível para comissões!</p>
                <?php else: ?>
                    <p style="color: #c2286b; font-weight: 700;">✦ Indisponível no momento.</p>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- BIO + HABILIDADES -->
    <section class="products">
        <div class="container">

            <div class="section-title">
                <span>QUEM SOU EU</span>
                <h2>Um pouco sobre mim</h2>
            </div>

            <div class="product-grid">

                <!-- BIO -->
                <div class="product-card">
                    <div class="product-content">
                        <span class="category">Bio</span>
                        <p><?= $artista['bio'] ?></p>
                        <p style="margin-top: 0.75rem"><?= $artista['bio2'] ?></p>
                    </div>
                </div>

                <!-- HABILIDADES -->
                <div class="product-card">
                    <div class="product-content">
                        <span class="category">Habilidades</span>
                        <ul style="list-style: none; padding: 0; margin-top: 0.5rem; display: flex; flex-direction: column; gap: 0.4rem;">
                            <?php foreach ($artista['habilidades'] as $hab): ?>
                                <li style="color: var(--text-secondary);">✦ <?= $hab ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- SOFTWARES -->
                <div class="product-card">
                    <div class="product-content">
                        <span class="category">Softwares</span>
                        <ul style="list-style: none; padding: 0; margin-top: 0.5rem; display: flex; flex-direction: column; gap: 0.4rem;">
                            <?php foreach ($artista['softwares'] as $sw): ?>
                                <li style="color: var(--text-secondary);">✦ <?= $sw ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- REDES SOCIAIS -->
            <div class="section-title" style="margin-top: 3rem;">
                <span>ME ENCONTRE</span>
                <h2>Redes Sociais</h2>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?= $artista['redes']['twitter'] ?>" class="btn btn-secondary">Twitter / X</a>
                <a href="<?= $artista['redes']['instagram'] ?>" class="btn btn-secondary">Instagram</a>
                <a href="<?= $artista['redes']['deviantart'] ?>" class="btn btn-secondary">DeviantArt</a>
                <a href="<?= $artista['redes']['ko-fi'] ?>" class="btn btn-primary">Ko-fi ☕</a>
            </div>

        </div>
    </section>

<?php require 'includes/footer.php'; ?>

</body>
</html>