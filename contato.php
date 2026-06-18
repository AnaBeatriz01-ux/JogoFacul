<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato — Stellarune</title>
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php
    $nome = "Stellarune";

    // Puxa o arquivo com os arrays e funções
    require 'includes/dados.php';
    require 'includes/header.php';

    $sucesso = false;

    // Array para guardar os erros de validação do formulário
    $erros = [];

    // Verifica se o formulário foi enviado
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Função de validação (está no dados.php)
        $erros = validarContato($_POST);

        if (empty($erros)) $sucesso = true;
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

            <div class="row g-4 justify-content-center">

                <div class="col-12 col-lg-7">
                    <div class="product-card h-100 p-4" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-card);">
                        <div class="product-content p-0 d-flex flex-column gap-3">
                            <div>
                                <span class="category">Enviar Mensagem</span>
                            </div>

                            <?php if ($sucesso): ?>
                                <div class="alert alert-success m-0 mt-2" role="alert" style="background: var(--accent-glow); color: var(--accent); border-color: var(--border);">
                                    ✦ Mensagem enviada com sucesso! Entrarei em contato em breve.
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($erros)): ?>
                                <div class="alert alert-danger m-0 mt-2" role="alert" style="background: rgba(242, 210, 255, 0.1); color: var(--text-primary); border-color: var(--accent2);">
                                    <?php foreach ($erros as $erro): ?>
                                        <p class="mb-1 text-start" style="color: var(--text-primary);">✦ <?= htmlspecialchars($erro) ?></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" class="d-flex flex-column gap-3 mt-2">

                                <div class="text-start">
                                    <label class="form-label fw-bold mb-2" style="color: var(--text-secondary); font-size: 0.9rem;">Seu nome</label>
                                    <input type="text" name="nome" class="form-control p-2 px-3"
                                        style="background: rgba(0, 0, 0, 0.2); border-color: var(--border); color: var(--text-primary); border-radius: var(--radius-md);"
                                        value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
                                </div>

                                <div class="text-start">
                                    <label class="form-label fw-bold mb-2" style="color: var(--text-secondary); font-size: 0.9rem;">Seu e-mail</label>
                                    <input type="email" name="email" class="form-control p-2 px-3"
                                        style="background: rgba(0, 0, 0, 0.2); border-color: var(--border); color: var(--text-primary); border-radius: var(--radius-md);"
                                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                                </div>

                                <div class="text-start">
                                    <label class="form-label fw-bold mb-2" style="color: var(--text-secondary); font-size: 0.9rem;">Sua mensagem</label>
                                    <textarea name="mensagem" class="form-control p-3" rows="5"
                                        style="background: rgba(0, 0, 0, 0.2); border-color: var(--border); color: var(--text-primary); resize: vertical; border-radius: var(--radius-md);" required><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>
                                </div>

                                <div class="text-start mt-2">
                                    <button type="submit" class="btn btn-primary px-4 py-2">Enviar Mensagem</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="d-flex flex-column gap-4">

                        <?php foreach ($faq as $item): ?>
                        <div class="product-card p-4" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-card);">
                            <div class="product-content p-0 text-start d-flex flex-column gap-2">
                                <div>
                                    <span class="category">FAQ</span>
                                </div>
                                <h3 class="mt-2 mb-1" style="font-family: 'Nunito', sans-serif; font-weight: 700; color: var(--text-primary);"><?= htmlspecialchars($item['pergunta']) ?></h3>
                                <p class="m-0" style="color: var(--text-secondary); line-height: 1.6;"><?= htmlspecialchars($item['resposta']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require 'includes/footer.php'; ?>

</body>
</html>