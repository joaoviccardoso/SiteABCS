<?php
// view/page/citrus.php — Página do sistema ABCS Citrus (nav/footer vêm do layoutModel)
// Usa o mesmo CSS do Premium (css/premium.css, escopo .prm).
$dot = isset($dot) ? $dot : '';

// Caminho da imagem relativo à raiz pública do site (pasta onde fica "img/")
$logo_rel = '/img/LogoCitrusGrande.png';

// Raiz no disco
$raiz = dirname(__DIR__, 2);

// Caminho físico do arquivo e verificação
$logo_arquivo = $raiz . $logo_rel;
$tem_logo     = file_exists($logo_arquivo);

$link_demo = $dot . '/contato/' . rawurlencode('Quero o Citrus em minha fazenda');

$funcionalidades = [
    ['fa-archive', 'Estoque', 'Acompanhe os itens da fazenda.'],
    ['fa-shopping-cart', 'Compras e vendas', 'Registre as movimentações da propriedade.'],
    ['fa-money', 'Financeiro', 'Controle as finanças.'],
    ['fa-file-text-o', 'Nota Fiscal Eletrônica', 'Emita direto do sistema.'],
    ['fa-files-o', 'Relatórios', 'Consulte dados de acordo com a realidade da fazenda.'],
    ['fa-puzzle-piece', 'Módulos personalizados', 'Adapte o sistema ao que a propriedade precisa.'],
];
$grid_cls = (count($funcionalidades) === 4) ? ' prm-grid--2' : '';
?>
<main class="prm">

    <!-- HERO -->
    <section class="prm-hero">
        <div class="prm-container prm-hero__grid">
            <div class="prm-hero__texto">
                <span class="prm-badge">Gestão de fazendas com foco em citricultura</span>
                <h1>ABCS Citrus</h1>
                <p>O ABCS Citrus reúne estoque, compras, vendas e finanças, para o produtor acompanhar a administração da propriedade.</p>
                <div class="prm-hero__acoes">
                    <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
                </div>
            </div>
            <div class="prm-hero__logo">
                <?php if ($tem_logo): ?>
                    <img src="<?= $dot . $logo_rel ?>" alt="Logo ABCS Citrus">
                <?php else: ?>
                    <span class="prm-hero__icone"><i class="fa fa-leaf" aria-hidden="true"></i></span>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FUNCIONALIDADES -->
    <section class="prm-func" id="funcionalidades">
        <div class="prm-container">
            <h2 class="prm-titulo">Funcionalidades e Benefícios</h2>
            <div class="prm-grid<?= $grid_cls ?>">
                <?php foreach ($funcionalidades as $f): ?>
                    <article class="prm-card">
                        <span class="prm-card__icone"><i class="fa <?= $f[0] ?>" aria-hidden="true"></i></span>
                        <h3><?= htmlspecialchars($f[1]) ?></h3>
                        <p><?= htmlspecialchars($f[2]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="prm-cta">
        <div class="prm-container">
            <div class="prm-cta__box">
                <h2>Quer organizar a gestão da sua fazenda?</h2>
                <p>Fale com a nossa equipe e solicite uma demonstração do ABCS Citrus.</p>
                <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
            </div>
        </div>
    </section>

</main>
