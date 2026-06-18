<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stellarune</title>

    <!-- Bootstrap CSS ! -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons ! -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">

  
</head>

<body>

<?php
    $nome = "Stellarune";

    // Puxa o arquivo com os arrays e funções
    require 'includes/dados.php';
    require 'includes/header.php';

    // Array com os 3 tipos de comissão disponíveis nessa página
    $exemplos = [
        ['id' => 1, 'nome' => 'Ilustração',  'categoria' => 'Ilustração', 'descricao' => 'Ilustrações completas e personalizadas do seu personagem favorito, com fundo detalhado e iluminação cuidadosa. Ideal para presentear ou usar como arte oficial do seu OC.', 'preco' => 150.00, 'thumb' => 'thumb-3'],
        ['id' => 2, 'nome' => 'Chibi',        'categoria' => 'Chibi',       'descricao' => 'Versão fofa e compacta do seu personagem no estilo chibi. Perfeito para emojis, adesivos e redes sociais!', 'preco' => 50.00,  'thumb' => 'thumb-2'],
        ['id' => 3, 'nome' => 'Splash Art',   'categoria' => 'Splash Art',  'descricao' => 'Arte de impacto com composição dramática, iluminação intensa e fundo elaborado. Ideal para capas e banners.', 'preco' => 100.00, 'thumb' => 'thumb-1'],
    ];

    // Pega o ID que veio na URL (?id=1) e converte para número inteiro
    $id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $produto = null;

    // FOREACH: percorre o array $exemplos para achar o produto com o ID correto
    foreach ($exemplos as $item) {
        if ($item['id'] === $id) {
            $produto = $item;
            break; // Achou, pode parar o loop
        }
    }

    // IF: se não encontrou nenhum produto, manda de volta para exemplos
    if (!$produto) {
        header('Location: /projeto3/exemplos.php');
        exit;
    }

    // Monta o link do WhatsApp com mensagem automática
    $whatsapp = '5500000000000'; // Troque pelo seu número!
    $msg      = urlencode("Olá! Tenho interesse em uma comissão de {$produto['nome']}. Pode me passar mais informações?");
    $linkWpp  = "https://wa.me/{$whatsapp}?text={$msg}";
?>

    <section style="position: relative; z-index: 1; padding: 4rem 0;">
        <div class="container">

            <!-- Bootstrap: row e col para dividir imagem e infos lado a lado -->
            <div class="row g-4 align-items-center">

                <!-- IMAGEM -->
                <div class="col-12 col-md-5">
                    <div class="produto-imagem <?= $produto['thumb'] ?>"></div>
                </div>

                <!-- INFOS: dados do array $produto -->
                <div class="col-12 col-md-7">
                    <div class="d-flex flex-column gap-3">

                        <span class="category"><?= $produto['categoria'] ?></span>

                        <h1 style="color: var(--text-primary); font-family: 'Cinzel', serif;">
                            <?= $produto['nome'] ?>
                        </h1>

                        <p style="color: var(--text-secondary); line-height: 1.8;">
                            <?= $produto['descricao'] ?>
                        </p>

                        <!-- Bootstrap: badge no preço | Função formatarPreco() do dados.php -->
                        <div>
                            <span class="badge" style="background: var(--accent-glow); color: var(--accent); border: 1px solid var(--border); font-size: 1rem; padding: 0.5rem 1rem;">
                                Preço inicial: <?= formatarPreco($produto['preco']) ?>
                            </span>
                            <p class="mt-2" style="font-size: 0.8rem; color: var(--text-muted);">
                                Pode variar conforme a complexidade do pedido.
                            </p>
                        </div>

                        <a href="<?= $linkWpp ?>" target="_blank" class="btn-whatsapp">
                            <!-- Bootstrap Icons: ícone do WhatsApp -->
                            <i class="bi bi-whatsapp"></i> Encomendar pelo WhatsApp
                        </a>

                        <a href="/projeto3/exemplos.php" style="color: var(--text-muted); font-size: 0.9rem;">
                            ← Voltar para Exemplos
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bootstrap JS ! -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require 'includes/footer.php'; ?>

</body>
</html>