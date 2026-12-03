<?php
// view/page/nfe.php — Página do sistema ABCS NF-e (nav/footer vêm do layoutModel)
// Usa o mesmo CSS do Premium (css/premium.css, escopo .prm).
$dot = isset($dot) ? $dot : '';

// Caminho da imagem relativo à raiz pública do site (pasta onde fica "img/")
$logo_rel = '/img/LogoNFeGrande.png';

// Raiz no disco
$raiz = dirname(__DIR__, 2);

// Caminho físico do arquivo e verificação
$logo_arquivo = $raiz . $logo_rel;
$tem_logo     = file_exists($logo_arquivo);

$link_demo = $dot . '/contato/' . rawurlencode('Quero o NF-e em minha empresa');

$funcionalidades = [
    ['fa-file-text-o', 'Emissão', 'Gere suas notas pelo sistema.'],
    ['fa-files-o', 'Notas emitidas', 'Consulte e acompanhe o histórico.'],
    ['fa-shopping-basket', 'Produtos', 'Mantenha o cadastro do que você vende.'],
    ['fa-users', 'Clientes', 'Organize os dados de quem compra de você.'],
];
$grid_cls = (count($funcionalidades) === 4) ? ' prm-grid--2' : '';
?>
<main class="prm">

    <!-- HERO -->
    <section class="prm-hero">
        <div class="prm-container prm-hero__grid">
            <div class="prm-hero__texto">
                <span class="prm-badge">Emissor de Nota Fiscal Eletrônica (NF-e)</span>
                <h1>ABCS NF-e</h1>
                <p>Emita notas e mantenha produtos e clientes cadastrados para os próximos lançamentos. Para emitir, a empresa precisa de certificado digital, e a ABCS faz a adesão e a renovação.</p>
                <div class="prm-hero__acoes">
                    <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
                </div>
            </div>
            <div class="prm-hero__logo">
                <?php if ($tem_logo): ?>
                    <img src="<?= $dot . $logo_rel ?>" alt="Logo ABCS NF-e">
                <?php else: ?>
                    <span class="prm-hero__icone"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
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
                <h2>Precisa emitir NF-e?</h2>
                <p>Fale com a nossa equipe.</p>
                <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
            </div>
        </div>
    </section>

</main>
