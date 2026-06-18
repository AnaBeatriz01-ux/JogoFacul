<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politica de Privacidade — Stellarune</title>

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

    $topicos = [
        [
            'titulo' => 'Quais dados coletamos?',
            'texto'  => 'Coletamos apenas os dados que você nos fornece diretamente pelo formulário de contato: nome, e-mail e mensagem. Não coletamos dados automaticamente de navegação.'
        ],
        [
            'titulo' => 'Como usamos seus dados?',
            'texto'  => 'Seus dados são usados exclusivamente para responder às suas mensagens e processar comissões. Nunca compartilhamos suas informações com terceiros.'
        ],
        [
            'titulo' => 'Por quanto tempo guardamos?',
            'texto'  => 'As mensagens são mantidas apenas pelo tempo necessário para concluir o atendimento. Após isso, são deletadas.'
        ],
        [
            'titulo' => 'Seus direitos',
            'texto'  => 'Você pode solicitar a exclusão dos seus dados a qualquer momento entrando em contato conosco pela página de Contato.'
        ],
        [
            'titulo' => 'Cookies',
            'texto'  => 'Este site não utiliza cookies de rastreamento. O único cookie armazenado é o de preferência de tema (claro/escuro), salvo localmente no seu navegador.'
        ],
    ];
?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span>LEGAL</span>
                <h1>Política de Privacidade</h1>
                <p>Última atualização: junho de 2026.</p>
            </div>
        </div>
    </section>

    <section class="products">
        <div class="container">
            <div class="product-grid">
                <?php foreach ($topicos as $topico): ?>
                <div class="product-card">
                    <div class="product-content">
                        <span class="category">Privacidade</span>
                        <h3><?= htmlspecialchars($topico['titulo']) ?></h3>
                        <p><?= htmlspecialchars($topico['texto']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require 'includes/footer.php'; ?>

</body>
</html>