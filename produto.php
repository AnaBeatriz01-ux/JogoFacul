<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stellarune</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .produto-wrap {
            display: flex;
            gap: 2rem;
            align-items: flex-start;
            padding: 4rem 0;
        }
        .produto-imagem {
            width: 45%;
            flex-shrink: 0;
            height: 420px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
        }
        .produto-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .produto-info h1 {
            color: var(--text-primary);
        }
        .produto-info p {
            color: var(--text-secondary);
            line-height: 1.8;
        }
        .produto-preco {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--accent);
        }
        .produto-preco small {
            display: block;
            font-size: 0.8rem;
            font-weight: 400;
            color: var(--text-muted);
            margin-top: 0.2rem;
        }
        .btn-whatsapp {
            background: #25D366;
            color: #fff;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.6rem;
            border-radius: var(--radius-xl);
            font-weight: 700;
            font-family: 'Nunito', sans-serif;
            font-size: 0.95rem;
            width: fit-content;
            transition: background 0.3s;
        }
        .btn-whatsapp:hover {
            background: #1ebe5d;
            color: #fff;
        }
        @media (max-width: 768px) {
            .produto-wrap { flex-direction: column; }
            .produto-imagem { width: 100%; height: 250px; }
        }
    </style>
</head>

<body>

<?php
    $nome = "Stellarune";
    require 'includes/dados.php';
    require 'includes/header.php';

    // Produtos disponíveis nessa página
    $exemplos = [
        ['id' => 1, 'nome' => 'Ilustração',  'categoria' => 'Ilustração', 'descricao' => 'Ilustrações completas e personalizadas do seu personagem favorito, com fundo detalhado e iluminação cuidadosa. Ideal para presentear ou usar como arte oficial do seu OC.', 'preco' => 150.00, 'thumb' => 'thumb-3'],
        ['id' => 2, 'nome' => 'Chibi',        'categoria' => 'Chibi',       'descricao' => 'Versão fofa e compacta do seu personagem no estilo chibi. Perfeito para emojis, adesivos e redes sociais!', 'preco' => 50.00,  'thumb' => 'thumb-2'],
        ['id' => 3, 'nome' => 'Splash Art',   'categoria' => 'Splash Art',  'descricao' => 'Arte de impacto com composição dramática, iluminação intensa e fundo elaborado. Ideal para capas e banners.', 'preco' => 100.00, 'thumb' => 'thumb-1'],
    ];

    // Pega o ID da URL (?id=1) e busca o produto
    $id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $produto = null;

    foreach ($exemplos as $item) {
        if ($item['id'] === $id) {
            $produto = $item;
            break;
        }
    }

    // Se não encontrou, volta para exemplos
    if (!$produto) {
        header('Location: exemplos.php');
        exit;
    }

    $whatsapp = '5500000000000'; // Troque pelo seu número
    $msg      = urlencode("Olá! Tenho interesse em uma comissão de {$produto['nome']}. Pode me passar mais informações?");
    $linkWpp  = "https://wa.me/{$whatsapp}?text={$msg}";
?>

    <section style="position: relative; z-index: 1;">
        <div class="container">

            <div class="produto-wrap">

                <!-- IMAGEM -->
                <div class="produto-imagem <?= $produto['thumb'] ?>"></div>

                <!-- INFOS -->
                <div class="produto-info">
                    <span class="category"><?= $produto['categoria'] ?></span>
                    <h1><?= $produto['nome'] ?></h1>
                    <p><?= $produto['descricao'] ?></p>

                    <div class="produto-preco">
                        <?= formatarPreco($produto['preco']) ?>
                        <small>Preço inicial — pode variar conforme a complexidade</small>
                    </div>

                    <a href="<?= $linkWpp ?>" target="_blank" class="btn-whatsapp">
                        <i class="bi bi-whatsapp"></i> Encomendar pelo WhatsApp
                    </a>

                    <a href="exemplos.php" style="color: var(--text-muted); font-size: 0.9rem;">← Voltar para Exemplos</a>
                </div>

            </div>

        </div>
    </section>

<?php require 'includes/footer.php'; ?>

</body>
</html>