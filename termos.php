<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos de Uso — Stellarune</title>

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

    $termos = [
        [
            'titulo' => 'Uso das Artes',
            'texto'  => 'As artes comissionadas são de uso exclusivo do cliente para o fim informado no pedido. Redistribuição, revenda ou alteração sem autorização é proibida.'
        ],
        [
            'titulo' => 'Direitos da Artista',
            'texto'  => 'A artista mantém o direito de exibir as artes no portfólio e redes sociais, salvo acordo de confidencialidade previamente estabelecido.'
        ],
        [
            'titulo' => 'Pagamento',
            'texto'  => '50% do valor é cobrado antes de iniciar a arte e 50% na entrega. O não pagamento da segunda parcela implica na retenção da arte.'
        ],
        [
            'titulo' => 'Revisões',
            'texto'  => 'Estão incluídas até 2 revisões por comissão. Revisões adicionais podem ter custo extra dependendo da complexidade.'
        ],
        [
            'titulo' => 'Cancelamento',
            'texto'  => 'Cancelamentos antes do início têm reembolso total. Após o início, o reembolso é parcial e proporcional ao progresso da arte.'
        ],
        [
            'titulo' => 'Conteúdo Proibido',
            'texto'  => 'Não são aceitas comissões de conteúdo ilegal, odioso ou que viole direitos de terceiros. A artista reserva o direito de recusar qualquer pedido.'
        ],
    ];
?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span>LEGAL</span>
                <h1>Termos de Uso</h1>
                <p>Ao encomendar uma arte, você concorda com os termos abaixo.</p>
            </div>
        </div>
    </section>

    <section class="products">
        <div class="container">
            <div class="product-grid">
                <?php foreach ($termos as $termo): ?>
                <div class="product-card">
                    <div class="product-content">
                        <span class="category">Termos</span>
                        <h3><?= htmlspecialchars($termo['titulo']) ?></h3>
                        <p><?= htmlspecialchars($termo['texto']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require 'includes/footer.php'; ?>

</body>
</html>