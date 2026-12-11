<?php
// view/page/pay.php — Página do sistema ABCS Pay (nav/footer vêm do layoutModel)
// Usa o mesmo CSS do Premium (css/premium.css, escopo .prm).
$dot = isset($dot) ? $dot : '';

$logo_rel     = '/img/TotemdePagamentoABCSPayNeon2.png';   // ajuste para o caminho real
$raiz         = dirname(__DIR__, 2);
$logo_arquivo = $raiz . $logo_rel;
$tem_logo     = file_exists($logo_arquivo);

$link_demo = $dot . '/contato/' . rawurlencode('Quero uma demonstração do ABCS Pay');

// CONFERIR: número do WhatsApp com DDI + DDD, só dígitos (ex.: 5519999999999)
$whatsapp  = '551938661100';
$link_whats = 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Quero oferecer autoatendimento na minha empresa com o ABCS Pay');

$passos = [
    ['fa-id-card-o', '1. Identificação', 'Informa o CPF ou CNPJ.'],
    ['fa-search', '2. Consulta', 'Vê os valores em aberto.'],
    ['fa-hand-pointer-o', '3. Escolha', 'Seleciona a cobrança e a forma de pagamento.'],
    ['fa-credit-card', '4. Pagamento', 'Paga por PIX, débito ou crédito, inclusive por aproximação no cartão.'],
    ['fa-print', '5. Comprovante', 'Imprime o comprovante no totem.'],
];

$ganhos = [
    ['fa-user', 'Mais autonomia no atendimento', 'O cliente consulta e paga sem depender do balcão.'],
    ['fa-clock-o', 'Equipe com mais tempo', 'Menos tarefas repetitivas de consulta e emissão de boletos.'],
    ['fa-plug', 'Integração com o sistema atual', 'Conexão com seu sistema de gestão ou cobrança, sem cobrança pela integração.'],
    ['fa-line-chart', 'Acompanhamento', 'Recebimentos, meios de pagamento e volume por totem ou unidade.'],
    ['fa-history', 'Histórico', 'Consultas, tentativas e pagamentos aprovados registrados.'],
    ['fa-paint-brush', 'Sua marca na tela', 'Logo, cores, imagem promocional e telas personalizadas.'],
    ['fa-map-marker', 'Outros pontos de atendimento', 'O totem também pode ser levado a outros pontos comerciais.'],
];
?>
<main class="prm">

    <!-- HERO -->
    <section class="prm-hero">
        <div class="prm-container prm-hero__grid">
            <div class="prm-hero__texto">
                <span class="prm-badge">Totem de autoatendimento</span>
                <h1>ABCS PAY</h1>
                <p>Totem de autoatendimento para consulta e pagamento de contas. Com o ABCS Pay, seu cliente resolve pendências com o estabelecimento de forma rápida e prática. Sua empresa ganha mais uma forma de atender e receber.</p>
                <div class="prm-hero__acoes">
                    <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
                </div>
            </div>
            <div class="prm-hero__logo">
                <?php if ($tem_logo): ?>
                    <img src="<?= $dot . $logo_rel ?>" alt="Logo ABCS Pay">
                <?php else: ?>
                    <span class="prm-hero__icone"><i class="fa fa-desktop" aria-hidden="true"></i></span>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- COMO O CLIENTE USA -->
    <section class="prm-func" id="como-funciona">
        <div class="prm-container">
            <h2 class="prm-titulo">Como o cliente usa</h2>
            <div class="prm-grid">
                <?php foreach ($passos as $p): ?>
                    <article class="prm-card">
                        <span class="prm-card__icone"><i class="fa <?= $p[0] ?>" aria-hidden="true"></i></span>
                        <h3><?= htmlspecialchars($p[1]) ?></h3>
                        <p><?= htmlspecialchars($p[2]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <p style="text-align:center;margin-top:24px;">Se preferir, o cliente imprime o boleto e paga depois, no banco ou na lotérica.</p>
        </div>
    </section>

    <!-- O QUE SUA EMPRESA GANHA -->
    <section class="prm-func" id="funcionalidades">
        <div class="prm-container">
            <h2 class="prm-titulo">O que sua empresa ganha</h2>
            <div class="prm-grid">
                <?php foreach ($ganhos as $g): ?>
                    <article class="prm-card">
                        <span class="prm-card__icone"><i class="fa <?= $g[0] ?>" aria-hidden="true"></i></span>
                        <h3><?= htmlspecialchars($g[1]) ?></h3>
                        <p><?= htmlspecialchars($g[2]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="prm-cta">
        <div class="prm-container">
            <div class="prm-cta__box">
                <h2>Quer oferecer autoatendimento na sua empresa?</h2>
                <p>Fale com a nossa equipe e veja se o ABCS Pay se conecta ao seu sistema.</p>
                <a class="prm-btn" href="<?= htmlspecialchars($link_whats) ?>" target="_blank" rel="noopener">Falar no WhatsApp</a>
            </div>
        </div>
    </section>

</main>
