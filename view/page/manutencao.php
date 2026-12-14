<?php
// view/page/manutencao.php — conteúdo da página (nav/footer vêm do layoutModel)
$dot = isset($dot) ? $dot : '';

$whatsapp = '551938661100'; // TROCAR: DDI + DDD + número
$link_atendimento = 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Olá! Gostaria de solicitar atendimento de manutenção. Equipamento e modelo: ');

$tipos = [
    [
        'icone'  => 'fa-shield-halved',
        'titulo' => 'Manutenção preventiva',
        'texto'  => 'Revisão feita antes do problema aparecer, para reduzir o risco de paradas.',
    ],
    [
        'icone'  => 'fa-screwdriver-wrench',
        'titulo' => 'Manutenção corretiva',
        'texto'  => 'Conserto do equipamento que já apresenta falha.',
    ],
];

$servicos = [
    [
        'icone'  => 'fa-desktop',
        'titulo' => 'Computadores',
        'texto'  => 'Fazemos o diagnóstico para identificar a causa do problema e indicar o reparo. Também realizamos revisões preventivas, que ajudam a manter o desempenho e a aumentar a vida útil do equipamento.',
    ],
    [
        'icone'  => 'fa-print',
        'titulo' => 'Impressoras',
        'texto'  => 'Revisamos, limpamos, ajustamos e trocamos peças. O cuidado preventivo ajuda a evitar paradas e gastos maiores com consertos.',
    ],
    [
        'icone'  => 'fa-microchip',
        'titulo' => 'Upgrade de componentes',
        'texto'  => 'Instalamos SSD, memória RAM e outras peças para melhorar o desempenho do computador. Antes da troca, avaliamos o que faz sentido para o equipamento e para o seu uso.',
    ],
];

/*Os arquivos ficam em img/galeria/. Os itens abaixo são exemplos: troque pelos reais. */
$galeria = [
    ['tipo' => 'imagem', 'arquivo' => 'novasPecas.jpg',
     'titulo' => 'Instalação de novas peças',
     'texto'  => 'Troca e instalação de componentes para renovar o desempenho do computador.',
     'alt'    => 'Computador aberto com novas peças instaladas'],

    ['tipo' => 'imagem', 'arquivo' => 'ComputadorAzul.jpg',
     'titulo' => 'Montagem de computador azul',
     'texto'  => 'Montagem personalizada, com peças bem encaixadas e cabos organizados.',
     'alt'    => 'Computador azul montado pela equipe'],

    ['tipo' => 'imagem', 'arquivo' => 'ImpressoraFuncionando.jpg',
     'titulo' => 'Impressora funcionando',
     'texto'  => 'Equipamento revisado, testado e entregue em pleno funcionamento.',
     'alt'    => 'Impressora em funcionamento após a manutenção'],

    ['tipo' => 'imagem', 'arquivo' => 'PCBranco.jpg',
     'titulo' => 'Montagem de PC branco',
     'texto'  => 'Computador montado com gabinete branco, peças ajustadas e acabamento limpo.',
     'alt'    => 'Computador com gabinete branco montado'],
];
?>

<main class="mnt">

    <!-- HERO -->
    <section class="mnt-hero" style="background-image:linear-gradient(180deg,rgba(11,23,48,.82),rgba(11,23,48,.92)),url('<?= $dot ?>/img/HeroManutencao.png')">
        <div class="mnt-container" data-aos="zoom-in-right">
            <h1>Manutenção de computadores, impressoras e equipamentos</h1>
            <p>Cuidamos dos equipamentos da sua empresa para prevenir falhas e resolver problemas que atrapalham o trabalho.</p>
            <a class="mnt-btn" href="<?= htmlspecialchars($link_atendimento) ?>" target="_blank" rel="noopener">Solicitar atendimento</a>
        </div>
    </section>

    <!-- PREVENTIVA OU CORRETIVA -->
    <section class="mnt-tipos">
        <div class="mnt-container" data-aos="fade-up">
            <h2>Preventiva ou corretiva?</h2>
            <ul class="mnt-tipos__lista">
                <?php foreach ($tipos as $t): ?>
                    <li class="mnt-tipo">
                        <i class="fa <?= $t['icone'] ?>" aria-hidden="true"></i>
                        <div>
                            <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                            <p><?= htmlspecialchars($t['texto']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- SERVIÇOS -->
    <section class="mnt-servicos">
        <div class="mnt-container mnt-grid">
            <div class="mnt-servicos__texto">
                <span class="mnt-badge"><i class="fa fa-wrench"></i> Serviço técnico</span>
                <h2>Nossos serviços</h2>

                <ul class="mnt-cards" data-aos="zoom-in-right">
                    <?php foreach ($servicos as $s): ?>
                        <li class="mnt-card">
                            <i class="fa <?= $s['icone'] ?>" aria-hidden="true"></i>
                            <div>
                                <h3><?= htmlspecialchars($s['titulo']) ?></h3>
                                <p><?= htmlspecialchars($s['texto']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="mnt-servicos__img" data-aos="zoom-in-left">
                <img src="<?= $dot ?>/img/TecnicoEmManutencaoDeNotebookDell.png" alt="Técnico realizando manutenção em placa de computador" loading="lazy">
            </div>
        </div>
    </section>

    <!-- PARTE 2: cole entre a seção SERVIÇOS e a seção CTA -->
    <!-- GALERIA -->
    <section class="mnt-galeria" aria-labelledby="mnt-galeria-titulo">
        <div class="mnt-container" data-aos="fade-up">
            <h2 id="mnt-galeria-titulo">Trabalhos realizados</h2>
            <p class="mnt-galeria__lead">Fotos e vídeos de manutenções e montagens feitas pela nossa equipe.</p>

            <div class="mnt-carrossel" data-carrossel>
                <div class="mnt-carrossel__area">
                    <ul class="mnt-carrossel__trilho" tabindex="0" aria-label="Galeria de trabalhos">
                        <?php foreach ($galeria as $g): ?>
                            <li class="mnt-slide">
                                <figure>
                                    <div class="mnt-slide__midia">
                                        <?php if ($g['tipo'] === 'video'): ?>
                                            <video controls muted playsinline preload="none"
                                                   poster="<?= $dot ?>/img/galeria/<?= htmlspecialchars($g['capa']) ?>"
                                                   aria-label="<?= htmlspecialchars($g['titulo']) ?>">
                                                <source src="<?= $dot ?>/img/galeria/<?= htmlspecialchars($g['arquivo']) ?>" type="video/mp4">
                                            </video>
                                        <?php else: ?>
                                            <img src="<?= $dot ?>/img/galeria/<?= htmlspecialchars($g['arquivo']) ?>"
                                                 alt="<?= htmlspecialchars($g['alt']) ?>" loading="lazy" draggable="false">
                                        <?php endif; ?>
                                    </div>
                                    <figcaption>
                                        <h3><?= htmlspecialchars($g['titulo']) ?></h3>
                                        <p><?= htmlspecialchars($g['texto']) ?></p>
                                    </figcaption>
                                </figure>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <button type="button" class="mnt-seta mnt-seta--ant" aria-label="Anterior"><i class="fa fa-chevron-left" aria-hidden="true"></i></button>
                    <button type="button" class="mnt-seta mnt-seta--prox" aria-label="Próximo"><i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                </div>
                <div class="mnt-dots"></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="mnt-cta">
        <div class="mnt-container" data-aos="zoom-in-up">
            <h2>Algum equipamento está com problema?</h2>
            <p>Conte o que está acontecendo, informe o modelo e fale com a nossa equipe.</p>
            <a class="mnt-btn" href="<?= htmlspecialchars($link_atendimento) ?>" target="_blank" rel="noopener">Solicitar atendimento pelo WhatsApp</a>
        </div>
    </section>

</main>