<?php
// view/page/nfce.php — Página do sistema ABCS NFC-e (nav/footer vêm do layoutModel)
// Usa o mesmo CSS do Premium (css/premium.css, escopo .prm).
$dot = isset($dot) ? $dot : '';

// Caminho da imagem relativo à raiz pública do site (pasta onde fica "img/")
$logo_rel = '/img/LogoNFCeGrande.png';

// Raiz no disco
$raiz = dirname(__DIR__, 2);

// Caminho físico do arquivo e verificação
$logo_arquivo = $raiz . $logo_rel;
$tem_logo     = file_exists($logo_arquivo);

$link_demo = $dot . '/contato/' . rawurlencode('Quero o NFC-e em minha empresa');

$funcionalidades = [
    ['fa-file-text-o', 'Emissão', 'Gere a nota na venda.'],
    ['fa-files-o', 'Notas emitidas', 'Consulte e acompanhe o histórico.'],
    ['fa-shopping-basket', 'Produtos', 'Mantenha o cadastro organizado.'],
    ['fa-line-chart', 'Relatórios', 'Veja os produtos mais vendidos.'],
    ['fa-users', 'Clientes', 'Organize os cadastros.'],
];
$grid_cls = (count($funcionalidades) === 4) ? ' prm-grid--2' : '';
?>
<main class="prm">

    <!-- HERO -->
    <section class="prm-hero">
        <div class="prm-container prm-hero__grid">
            <div class="prm-hero__texto">
                <span class="prm-badge">Emissor de Nota Fiscal de Consumidor Eletrônica (NFC-e)</span>
                <h1>ABCS NFC-e</h1>
                <p>Para o comércio que vende ao consumidor final e precisa emitir a nota no momento da venda. A empresa precisa de certificado digital.</p>
                <div class="prm-hero__acoes">
                    <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
                </div>
            </div>
            <div class="prm-hero__logo">
                <?php if ($tem_logo): ?>
                    <img src="<?= $dot . $logo_rel ?>" alt="Logo ABCS NFC-e">
                <?php else: ?>
                    <span class="prm-hero__icone"><i class="fa fa-shopping-bag" aria-hidden="true"></i></span>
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
                <h2>Quer emitir NFC-e na sua empresa?</h2>
                <p>Fale com a nossa equipe e solicite uma demonstração do ABCS NFC-e.</p>
                <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
            </div>
        </div>
    </section>

</main>
