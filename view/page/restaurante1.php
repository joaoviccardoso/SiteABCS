<?php
// view/page/restaurante1.php — Página do sistema ABCS Restaurante (nav/footer vêm do layoutModel)
// Usa o mesmo CSS do Premium (css/premium.css, escopo .prm).
$dot = isset($dot) ? $dot : '';

// Caminho da imagem relativo à raiz pública do site (pasta onde fica "img/")
$logo_rel = '/img/ÍconeAzulDoRestauranteABCS2.png';

// Raiz no disco
$raiz = dirname(__DIR__, 2);

// Caminho físico do arquivo e verificação
$logo_arquivo = $raiz . $logo_rel;
$tem_logo     = file_exists($logo_arquivo);

$link_demo = $dot . '/contato/' . rawurlencode('Quero o Restaurante em meu restaurante');

$funcionalidades = [
    ['fa-th-large', 'Mesas', 'Veja a situação de cada mesa do salão.'],
    ['fa-list-alt', 'Pedidos', 'Registre os pedidos de forma organizada.'],
    ['fa-shopping-basket', 'Consumo', 'Acompanhe os itens consumidos por mesa.'],
    ['fa-file-text-o', 'Cupons fiscais', 'Emita pelo próprio sistema.'],
];
$grid_cls = (count($funcionalidades) === 4) ? ' prm-grid--2' : '';
?>
<main class="prm">

    <!-- HERO -->
    <section class="prm-hero">
        <div class="prm-container prm-hero__grid">
            <div class="prm-hero__texto">
                <span class="prm-badge">Sistema para organizar mesas, pedidos e consumo</span>
                <h1>ABCS Restaurante</h1>
                <p>O ABCS Restaurante ajuda a equipe a registrar o que cada mesa pede e a acompanhar o consumo até o fechamento.</p>
                <div class="prm-hero__acoes">
                    <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
                </div>
            </div>
            <div class="prm-hero__logo">
                <?php if ($tem_logo): ?>
                    <img src="<?= $dot . $logo_rel ?>" alt="Logo ABCS Restaurante">
                <?php else: ?>
                    <span class="prm-hero__icone"><i class="fa fa-cutlery" aria-hidden="true"></i></span>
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
                <h2>Quer organizar o atendimento do seu restaurante?</h2>
                <p>Fale com a nossa equipe e solicite uma demonstração do ABCS Restaurante.</p>
                <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
            </div>
        </div>
    </section>

</main>
