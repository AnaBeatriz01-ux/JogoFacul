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

    // Puxa o arquivo com os arrays e funções (fonte única de $produtos)
    require 'includes/dados.php';
    require 'includes/header.php';

    // Pega o ID que veio na URL (?id=1) e converte para número inteiro
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    // Usa a função buscarPorId() do dados.php em vez de duplicar o array aqui
    $produto = buscarPorId($produtos, $id);

    // Se não encontrou nenhum produto, mostra uma mensagem em vez de tentar
    // redirecionar (header() não funciona aqui pois já enviamos HTML acima)
    if (!$produto):
?>
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span>OPS</span>
                <h1>Produto não encontrado</h1>
                <p>Esse item não existe ou foi removido.</p>
                <a href="exemplos.php" class="btn btn-primary mt-3">← Voltar para Exemplos</a>
            </div>
        </div>
    </section>
<?php
        require 'includes/footer.php';
        exit;
    endif;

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

                        <span class="category"><?= htmlspecialchars($produto['categoria']) ?></span>

                        <h1 style="color: var(--text-primary); font-family: 'Cinzel', serif;">
                            <?= htmlspecialchars($produto['nome']) ?>
                        </h1>

                        <p style="color: var(--text-secondary); line-height: 1.8;">
                            <?= htmlspecialchars($produto['descricao']) ?>
                        </p>

                        <!-- Bootstrap: badge no preço e no prazo | Função formatarPreco() do dados.php -->
                        <div>
                            <span class="badge" style="background: var(--accent-glow); color: var(--accent); border: 1px solid var(--border); font-size: 1rem; padding: 0.5rem 1rem;">
                                Preço inicial: <?= formatarPreco($produto['preco']) ?>
                            </span>
                            <span class="badge" style="background: var(--accent2-glow); color: var(--text-secondary); border: 1px solid var(--border); font-size: 1rem; padding: 0.5rem 1rem;">
                                <i class="bi bi-clock"></i> Prazo: <?= $produto['prazo'] ?> semana<?= $produto['prazo'] > 1 ? 's' : '' ?>
                            </span>
                            <p class="mt-2" style="font-size: 0.8rem; color: var(--text-muted);">
                                Pode variar conforme a complexidade do pedido.
                            </p>
                        </div>

                        <?php if (!empty($produto['exemplos'])): ?>
                        <div class="mt-2">
                            <span class="category">Exemplos dessa categoria</span>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <?php foreach ($produto['exemplos'] as $ex): ?>
                                    <span class="badge" style="background: var(--accent2-glow); color: var(--text-secondary); border: 1px solid var(--border); font-size: 0.8rem; padding: 0.4rem 0.8rem;">
                                        <?= htmlspecialchars($ex['titulo']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <a href="<?= $linkWpp ?>" target="_blank" class="btn-whatsapp">
                            <!-- Bootstrap Icons: ícone do WhatsApp -->
                            <i class="bi bi-whatsapp"></i> Encomendar pelo WhatsApp
                        </a>

                        <a href="exemplos.php" style="color: var(--text-muted); font-size: 0.9rem;">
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