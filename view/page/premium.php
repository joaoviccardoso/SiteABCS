<?php
// view/page/premium.php — Página do sistema ABCS Premium (nav/footer vêm do layoutModel)
// Usa o mesmo CSS do Premium (css/premium.css, escopo .prm).
$dot = isset($dot) ? $dot : '';

// Caminho da imagem relativo à raiz pública do site (pasta onde fica "img/")
$logo_rel = '/img/Premium-avatar-quadrado-azul-verde.png';

// Raiz no disco
$raiz = dirname(__DIR__, 2);

// Caminho físico do arquivo e verificação
$logo_arquivo = $raiz . $logo_rel;
$tem_logo     = file_exists($logo_arquivo);

$link_demo = $dot . '/contato/' . rawurlencode('Quero uma demonstração do ABCS Premium');

$funcionalidades = [
    ['fa-archive', 'Estoque', 'Registre entradas e saídas, com atualização automática de reposição e histórico.'],
    ['fa-shopping-cart', 'Compras e vendas', 'Acompanhe o processo do pedido de compra à venda no caixa (PDV).'],
    ['fa-bar-chart', 'Mais de 70 relatórios', 'Consulte informações do negócio em tempo real.'],
    ['fa-university', 'Financeiro', 'Controle contas a pagar e a receber, fluxo de caixa e conciliação bancária.'],
    ['fa-file-text-o', 'Notas e cupons', 'Emita documentos fiscais a partir da rotina de vendas.'],
    ['fa-wrench', 'Ordens de serviço', 'Acompanhe prazos, técnicos e materiais.'],
    ['fa-envelope-o', 'XML e PDF', 'O sistema envia os documentos a clientes e contabilidade.'],
    ['fa-puzzle-piece', 'Módulos personalizados', 'Adapte o sistema às necessidades da empresa.'],
];
$grid_cls = (count($funcionalidades) === 4) ? ' prm-grid--2' : '';
?>
<main class="prm">

    <!-- HERO -->
    <section class="prm-hero">
        <div class="prm-container prm-hero__grid">
            <div class="prm-hero__texto">
                <span class="prm-badge">Gerenciador comercial para pequenas e médias empresas</span>
                <h1>ABCS Premium</h1>
                <p>O ABCS Premium reúne vendas, estoque, finanças e emissão de notas. Com os dados no mesmo sistema, você acompanha a operação e decide com base nos números da empresa.</p>
                <div class="prm-hero__acoes">
                    <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
                </div>
            </div>
            <div class="prm-hero__logo">
                <?php if ($tem_logo): ?>
                    <img src="<?= $dot . $logo_rel ?>" alt="Logo ABCS Premium">
                <?php else: ?>
                    <span class="prm-hero__icone"><i class="fa fa-shopping-cart" aria-hidden="true"></i></span>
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
                <h2>Quer ver o ABCS Premium na rotina da sua empresa?</h2>
                <p>Fale com a nossa equipe e solicite uma demonstração do ABCS Premium.</p>
                <a class="prm-btn" href="<?= htmlspecialchars($link_demo) ?>">Solicitar demonstração</a>
            </div>
        </div>
    </section>

</main>
