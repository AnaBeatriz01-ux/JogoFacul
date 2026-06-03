<?php

// ============================================================
// DADOS CENTRAIS — Stellarune
// ============================================================


// ARRAY DE PRODUTOS
// Cada produto é um array com os dados da comissão
$produtos = [
    [
        'id'        => 1,
        'nome'      => 'Splash Art de Personagem',
        'categoria' => 'Splash Art',
        'descricao' => 'Splash Arts feitas para uso privado ou comercial.',
        'preco'     => 100.00,
        'thumb'     => 'thumb-1',
        'exemplos'  => [
            ['titulo' => 'Splash Art Fantasia',    'thumb' => 'thumb-1'],
            ['titulo' => 'Splash Art Sci-Fi',       'thumb' => 'thumb-2'],
            ['titulo' => 'Splash Art Contemporâneo','thumb' => 'thumb-3'],
        ]
    ],
    [
        'id'        => 2,
        'nome'      => 'Chibi Personalizado',
        'categoria' => 'Chibi',
        'descricao' => 'Chibis fofos do seu personagem favorito.',
        'preco'     => 50.00,
        'thumb'     => 'thumb-2',
        'exemplos'  => [
            ['titulo' => 'Chibi Casal',      'thumb' => 'thumb-2'],
            ['titulo' => 'Chibi Mascote',    'thumb' => 'thumb-3'],
            ['titulo' => 'Chibi Emoji Pack', 'thumb' => 'thumb-1'],
        ]
    ],
    [
        'id'        => 3,
        'nome'      => 'Ilustração Personalizada',
        'categoria' => 'Ilustração',
        'descricao' => 'Ilustrações completas do seu personagem favorito.',
        'preco'     => 150.00,
        'thumb'     => 'thumb-3',
        'exemplos'  => [
            ['titulo' => 'Ilustração Retrato',    'thumb' => 'thumb-3'],
            ['titulo' => 'Ilustração Cena',       'thumb' => 'thumb-1'],
            ['titulo' => 'Ilustração Conceitual', 'thumb' => 'thumb-2'],
        ]
    ],
    [
        'id'        => 4,
        'nome'      => 'Ícone / Avatar',
        'categoria' => 'Ícone',
        'descricao' => 'Ícones personalizados para redes sociais e streams.',
        'preco'     => 35.00,
        'thumb'     => 'thumb-1',
        'exemplos'  => [
            ['titulo' => 'Avatar Animado', 'thumb' => 'thumb-1'],
            ['titulo' => 'Pack de Ícones', 'thumb' => 'thumb-2'],
            ['titulo' => 'Ícone VTuber',   'thumb' => 'thumb-3'],
        ]
    ],
    [
        'id'        => 5,
        'nome'      => 'Ref Sheet',
        'categoria' => 'Ref Sheet',
        'descricao' => 'Ficha de referência completa do seu personagem.',
        'preco'     => 200.00,
        'thumb'     => 'thumb-2',
        'exemplos'  => [
            ['titulo' => 'Ref Sheet Simples',  'thumb' => 'thumb-2'],
            ['titulo' => 'Ref Sheet Completa', 'thumb' => 'thumb-3'],
            ['titulo' => 'Ref Sheet Fursona',  'thumb' => 'thumb-1'],
        ]
    ],
    [
        'id'        => 6,
        'nome'      => 'Banner / Capa',
        'categoria' => 'Banner',
        'descricao' => 'Banners e capas para canais e redes sociais.',
        'preco'     => 80.00,
        'thumb'     => 'thumb-3',
        'exemplos'  => [
            ['titulo' => 'Banner Twitch', 'thumb' => 'thumb-3'],
            ['titulo' => 'Capa YouTube',  'thumb' => 'thumb-1'],
            ['titulo' => 'Banner Twitter','thumb' => 'thumb-2'],
        ]
    ],
];


// ARRAY DA ARTISTA
$artista = [
    'nome'        => 'Stellarune',
    'profissao'   => 'Artista Digital & Illustradora',
    'bio'         => 'Olá! Sou a Stellarune, artista digital apaixonada por dar vida a personagens e universos únicos. Trabalho com comissões desde 2021.',
    'bio2'        => 'Meu estilo mistura elementos de anime, fantasia e ficção científica. Cada arte é feita com carinho e atenção aos detalhes.',
    'habilidades' => ['Ilustração Digital', 'Character Design', 'Concept Art', 'Chibi', 'Pixel Art'],
    'softwares'   => ['Clip Studio Paint', 'Procreate', 'Adobe Photoshop'],
    'redes'       => [
        'twitter'    => '#',
        'instagram'  => '#',
        'deviantart' => '#',
        'ko-fi'      => '#',
    ],
    'disponivel'  => true,
];


// ARRAY DE FAQ (perguntas frequentes — usado na página de Contato)
$faq = [
    ['pergunta' => 'Quanto tempo leva?',       'resposta' => 'De 3 a 14 dias dependendo da complexidade.'],
    ['pergunta' => 'Como funciona o pagamento?','resposta' => '50% antes de começar e 50% na entrega. Aceito PIX e PayPal.'],
    ['pergunta' => 'Posso usar comercialmente?','resposta' => 'Sim! Basta informar no pedido. Há um acréscimo no valor.'],
    ['pergunta' => 'Vocês fazem reembolso?',   'resposta' => 'Total antes de iniciar. Parcial após o início, conforme o progresso.'],
];


// ============================================================
// FUNÇÕES
// ============================================================

// Formata o preço em Reais
function formatarPreco(float $preco): string {
    return 'R$ ' . number_format($preco, 2, ',', '.');
}

// Aplica um desconto (%) e retorna o novo preço
function aplicarDesconto(float $preco, float $desconto): float {
    return $preco - ($preco * $desconto / 100);
}

// Busca produtos pelo nome ou categoria
function buscarProdutos(array $produtos, string $termo): array {
    if (empty($termo)) return $produtos;

    $resultado = [];
    foreach ($produtos as $p) {
        if (stripos($p['nome'], $termo) !== false || stripos($p['categoria'], $termo) !== false) {
            $resultado[] = $p;
        }
    }
    return $resultado;
}

// Busca um produto pelo ID
function buscarPorId(array $produtos, int $id): ?array {
    foreach ($produtos as $p) {
        if ($p['id'] === $id) return $p;
    }
    return null;
}

// Valida o formulário de contato
function validarContato(array $dados): array {
    $erros = [];

    if (empty(trim($dados['nome'] ?? '')))
        $erros[] = 'O nome é obrigatório.';

    if (empty(trim($dados['email'] ?? '')) || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL))
        $erros[] = 'E-mail inválido.';

    if (empty(trim($dados['mensagem'] ?? '')))
        $erros[] = 'A mensagem não pode estar vazia.';

    return $erros;
}

// Valida se os produtos estão com dados corretos
function validarProdutos(array $produtos): array {
    $erros = [];

    if (empty($produtos)) {
        $erros[] = 'Nenhum produto cadastrado.';
        return $erros;
    }

    foreach ($produtos as $p) {
        if ($p['preco'] <= 0)
            $erros[] = "Produto \"{$p['nome']}\" tem preço inválido.";
    }

    return $erros;
}