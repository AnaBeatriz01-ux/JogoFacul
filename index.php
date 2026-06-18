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
        require 'includes/header.php';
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
                    <a href="#" class="btn btn-primary">Explorar Catálogo</a>
                    <a href="#" class="btn btn-secondary">Categorias</a>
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

                <!-- CARD 1 -->
                <div class="product-card">
                    <div class="product-thumb thumb-1"></div>
                    <div class="product-content">
                        <span class="category">Splash Art</span>
                        <h3>Splash Art de Personagem</h3>
                        <p>Splash Arts feitas para uso privado ou comercial.</p>
                        <div class="price">
                            <strong>R$ 100,00</strong>
                            <a href="#" class="btn btn-primary">Ver</a>
                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                <div class="product-card">
                    <div class="product-thumb thumb-2"></div>
                    <div class="product-content">
                        <span class="category">Chibi</span>
                        <h3>Chibi Personalizado do seu personagem favorito</h3>
                        <p>Chibis feitos para uso privado ou comercial.</p>
                        <div class="price">
                            <strong>R$ 50,00</strong>
                            <a href="#" class="btn btn-primary">Ver</a>
                        </div>
                    </div>
                </div>

                <!-- CARD 3 -->
                <div class="product-card">
                    <div class="product-thumb thumb-3"></div>
                    <div class="product-content">
                        <span class="category">Ilustração</span>
                        <h3>Ilustração Personalizada do seu personagem favorito</h3>
                        <p>Ilustrações feitas para uso privado ou comercial.</p>
                        <div class="price">
                            <strong>R$ 150,00</strong>
                            <a href="#" class="btn btn-primary">Ver</a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <?php require 'includes/footer.php'; ?>

</body>
</html>