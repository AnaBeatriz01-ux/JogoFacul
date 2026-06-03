<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato — Stellarune</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body>

<?php
    $nome = "Stellarune";
    require 'includes/dados.php';
    require 'includes/header.php';

    $sucesso = false;
    $erros   = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $erros = validarContato($_POST);

        if (empty($erros)) {
            $sucesso = true;
        }
    }
?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span>FALE COMIGO</span>
                <h1>Contato</h1>
                <p>Tem uma ideia? Me conta! Respondo em até 48h.</p>
            </div>
        </div>
    </section>

    <section class="products">
        <div class="container">

            <div class="product-grid">

                <!-- FORMULÁRIO -->
                <div class="product-card" style="grid-column: span 2;">
                    <div class="product-content">
                        <span class="category">Enviar Mensagem</span>

                        <?php if ($sucesso): ?>
                            <p style="color: #75CBD1; font-weight: 700; margin-top: 1rem;">✦ Mensagem enviada com sucesso! Entrarei em contato em breve.</p>
                        <?php endif; ?>

                        <?php if (!empty($erros)): ?>
                            <?php foreach ($erros as $erro): ?>
                                <p style="color: #c2286b; font-weight: 600;">✦ <?= htmlspecialchars($erro) ?></p>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <form method="POST" style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1rem;">
                            <input type="text" name="nome" placeholder="Seu nome"
                                value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                                style="padding: 0.7rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--border); background: var(--bg-secondary); color: var(--text-primary); font-family: 'Nunito', sans-serif;">

                            <input type="email" name="email" placeholder="Seu e-mail"
                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                style="padding: 0.7rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--border); background: var(--bg-secondary); color: var(--text-primary); font-family: 'Nunito', sans-serif;">

                            <textarea name="mensagem" placeholder="Sua mensagem" rows="5"
                                style="padding: 0.7rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--border); background: var(--bg-secondary); color: var(--text-primary); font-family: 'Nunito', sans-serif; resize: vertical;"><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>

                            <button type="submit" class="btn btn-primary" style="align-self: flex-start;">Enviar Mensagem</button>
                        </form>
                    </div>
                </div>

                <!-- FAQ -->
                <?php foreach ($faq as $item): ?>
                <div class="product-card">
                    <div class="product-content">
                        <span class="category">FAQ</span>
                        <h3><?= htmlspecialchars($item['pergunta']) ?></h3>
                        <p><?= htmlspecialchars($item['resposta']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

        </div>
    </section>

<?php require 'includes/footer.php'; ?>

</body>
</html>