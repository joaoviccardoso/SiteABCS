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

    <!-- CTA -->
    <section class="mnt-cta">
        <div class="mnt-container" data-aos="zoom-in-up">
            <h2>Algum equipamento está com problema?</h2>
            <p>Conte o que está acontecendo, informe o modelo e fale com a nossa equipe.</p>
            <a class="mnt-btn" href="<?= htmlspecialchars($link_atendimento) ?>" target="_blank" rel="noopener">Solicitar atendimento pelo WhatsApp</a>
        </div>
    </section>

</main>