<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ops! — Stellarune</title>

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
?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span>ERRO</span>
                <h1>Oops, sentimos muito, mas parece que não tem nada aqui!</h1>
                <p>A página que você procurou não existe ou foi movida.</p>
                <a href="exemplos.php" class="btn btn-primary mt-3">← Voltar para Exemplos</a>
            </div>
        </div>
    </section>

<?php require 'includes/footer.php'; ?>

</body>
</html>