<?php
// view/page/sysin.php — Página do sistema ABCS SysIn (nav/footer vêm do layoutModel)
// Usa o mesmo CSS do Premium (css/premium.css, escopo .prm).
$dot = isset($dot) ? $dot : '';

// Caminho da imagem relativo à raiz pública do site (pasta onde fica "img/")
$logo_rel = '/img/sistemas/sysin.png';

// Raiz no disco
$raiz = dirname(__DIR__, 2);

// Caminho físico do arquivo e verificação
$logo_arquivo = $raiz . $logo_rel;
$tem_logo     = file_exists($logo_arquivo);

$link_demo = $dot . '/contato/' . rawurlencode('Quero o SysIn em meu hotel');

$funcionalidades = [
    ['fa-bed', 'Ocupação', 'Veja a situação de cada quarto.'],
    ['fa-calculator', 'Estadia e consumo', 'O sistema calcula os valores automaticamente.'],
    ['fa-money', 'Preços', 'Defina valores por dia e horário de check-in.'],
    ['fa-clock-o', 'Turnos', 'Organize os horários de trabalho.'],
    ['fa-files-o', 'Relatórios', 'Use relatórios personalizados para o hotel.'],
];
$grid_cls = (count($funcionalidades) === 4) ? ' prm-grid--2' : '';
?>
<main class="prm">

    <!-- HERO -->
    <section class="prm-hero">
        <div class="prm-container prm-hero__grid">
            <div class="prm-hero__texto">
                <span class="prm-badge">Sistema de gestão para hotéis</span>
                <h1>ABCS SysIn</h1>
                <p>O ABCS SysIn ajuda a acompanhar a ocupação, calcular os valores da hospedagem e organizar a equipe.</p>
                <div class="prm-hero__acoes">
                    <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
                </div>
            </div>
            <div class="prm-hero__logo">
                <?php if ($tem_logo): ?>
                    <img src="<?= $dot . $logo_rel ?>" alt="Logo ABCS SysIn">
                <?php else: ?>
                    <span class="prm-hero__icone"><i class="fa fa-building-o" aria-hidden="true"></i></span>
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
                <h2>Quer usar o ABCS SysIn no seu hotel?</h2>
                <p>Fale com a nossa equipe e solicite uma demonstração do ABCS SysIn.</p>
                <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
            </div>
        </div>
    </section>

</main>
