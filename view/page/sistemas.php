
<?php
// view/page/sistemas.php — Página "Sistemas"
// Nav e footer são carregados pelo layoutModel.

$dot = isset($dot) ? $dot : '';

$whatsapp = '551938661100';

$link_contato = 'https://wa.me/' . $whatsapp . '?text=' .
    rawurlencode('Olá! Gostaria de conhecer os sistemas da ABCS Informática.');

// Configure aqui a rota do ABCS Pay quando estiver disponível.
$link_abcs_pay = $dot . '/abcs-pay';

// Pasta física da raiz do projeto.
$raiz = dirname(__DIR__, 2);

$pastaImg = '/img';

// Sistemas disponíveis na página.
$sistemas = [

    [
        'span' => 7,
        'rota' => 'premium',
        'logo' => 'LogoPremium',
        'icone' => 'fa-shopping-cart',
        'destaque' => false,
        'titulo' => 'ABCS Premium - Gerenciador Comercial',
        'texto' => 'Para pequenas e médias empresas que querem acompanhar vendas, estoque e finanças em um só sistema. As informações ajudam a conferir o que entra, o que sai e o que precisa de reposição.'
    ],

    [
        'span' => 5,
        'rota' => 'restaurante1',
        'logo' => 'LogoRestaurante',
        'icone' => 'fa-cutlery',
        'destaque' => true,
        'titulo' => 'ABCS Restaurante - Gestão do Salão e dos Pedidos',
        'texto' => 'Para restaurantes que precisam organizar o atendimento do pedido ao fechamento da conta. A equipe acompanha cada mesa e o que foi consumido.'
    ],

    [
        'span' => 4,
        'rota' => 'sysin',
        'logo' => 'sysin',
        'icone' => 'fa-building-o',
        'destaque' => false,
        'titulo' => 'ABCS SysIn - Gestão para Hotéis',
        'texto' => 'Para organizar a rotina da hospedagem, com visão da ocupação e cálculo do que cada cliente deve pagar.'
    ],

    [
        'span' => 8,
        'rota' => 'mosaico',
        'logo' => 'LogoMosaico',
        'icone' => 'fa-bed',
        'destaque' => true,
        'titulo' => 'ABCS Mosaico - Automação para Motéis',
        'texto' => 'Para acompanhar as suítes e automatizar tarefas da operação, da entrada à cobrança.'
    ],

    [
        'span' => 5,
        'rota' => 'citrus',
        'logo' => 'LogoCiturs',
        'icone' => 'fa-leaf',
        'destaque' => false,
        'foto' => 'citrus-campo.png',
        'titulo' => 'ABCS Citrus - Gestão de Fazendas',
        'texto' => 'Desenvolvido com foco em citricultores, reúne o controle administrativo e financeiro da propriedade.'
    ],

    [
        'span' => 7,
        'rota' => 'nfe',
        'logo' => 'LogoNFe',
        'icone' => 'fa-file-text-o',
        'destaque' => true,
        'titulo' => 'ABCS NF-e',
        'texto' => 'Para empresas que precisam emitir Nota Fiscal Eletrônica e manter os cadastros organizados.'
    ],

    [
        'span' => 4,
        'rota' => 'sat',
        'logo' => 'LogoNFCe',
        'icone' => 'fa-barcode',
        'destaque' => false,
        'titulo' => 'ABCS NFC-e',
        'texto' => 'Para o comércio que emite nota na venda ao consumidor final, com mais agilidade no atendimento.'
    ],

    [
        'span' => 4,
        'rota' => 'cte',
        'logo' => 'cte',
        'icone' => 'fa-truck',
        'destaque' => false,
        'titulo' => 'ABCS CT-e',
        'texto' => 'Para transportadoras emitirem o Conhecimento de Transporte Eletrônico, documento que registra o serviço de frete.'
    ],

    [
        'span' => 4,
        'rota' => 'mdfe',
        'logo' => 'mdfe',
        'icone' => 'fa-list-alt',
        'destaque' => false,
        'titulo' => 'ABCS MDF-e',
        'texto' => 'Para emitir o Manifesto Eletrônico, que reúne os documentos fiscais de uma viagem.'
    ],

];

?>

<main class="sis">

    <!-- HERO -->
    <section class="sis-hero">

        <div class="sis-container sis-hero__grid">

            <div class="sis-hero__texto" data-aos="fade-up-right">

                <span class="sis-badge">
                    Soluções para sua empresa
                </span>

                <h1>
                    Sistemas para a rotina do seu negócio
                </h1>

                <p>
                    Soluções para vendas, atendimento, notas fiscais,
                    transporte e cobrança.
                </p>

                <a
                    class="sis-btn"
                    href="<?= htmlspecialchars($link_contato) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Falar no WhatsApp
                </a>

            </div>

            <div class="sis-hero__img" data-aos="fade-up-left">

                <img
                    src="<?= $dot . $pastaImg ?>/DashboarddeGestao.png"
                    alt="Notebook exibindo um sistema de gestão"
                >

            </div>

        </div>

    </section>


    <!-- DESTAQUE ABCS PAY -->
    <section class="sis-pay">

        <div class="sis-container sis-pay__grid">

            <div class="sis-pay__texto" data-aos="fade-up-right">

                <span class="sis-badge">
                    Lançamento ABCS
                </span>

                <h2>
                    Autoatendimento para consultar e pagar contas
                </h2>

                <p>
                    No totem ABCS Pay, o cliente resolve as pendências
                    com o seu estabelecimento de forma rápida e prática.
                </p>

                <ul>

                    <li>
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                        Informa o CPF ou CNPJ e consulta os valores em aberto.
                    </li>

                    <li>
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                        Paga com PIX, cartão de débito ou crédito.
                    </li>

                    <li>
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                        Se preferir, imprime o boleto e paga depois,
                        no banco ou na lotérica.
                    </li>

                </ul>

                <p>
                    O cliente ganha autonomia, o comércio amplia as formas
                    de atendimento e o proprietário pode levar o totem
                    a outros pontos comerciais.
                </p>

                <a
                    class="sis-btn"
                    href="<?= htmlspecialchars($link_abcs_pay) ?>"
                >
                    Conhecer o ABCS Pay
                </a>

            </div>

            <div class="sis-pay__img" data-aos="fade-up-left">

                <!-- Substitua pelo arquivo da imagem do totem ABCS Pay -->
                <img
                    src="<?= $dot . $pastaImg ?>/TotemdePagamentoABCSPayNeon2.png"
                    alt="Totem de autoatendimento ABCS Pay"
                    loading="lazy"
                >

            </div>

        </div>

    </section>


    <!-- SISTEMAS -->
    <section class="sis-lista" id="solucoes">

        <div class="sis-container">

            <h2 class="sis-titulo">
                Nossas Soluções Digitais
            </h2>

            <div class="sis-cards" data-aos="zoom-in-up">

                <?php foreach ($sistemas as $s): ?>

                    <?php

                    $externo = isset($s['link']);

                    $href = $externo
                        ? $s['link']
                        : $dot . '/' . $s['rota'];

                    // Verificação da logo.
                    $logoRel = $pastaImg . '/' . $s['logo'] . '.png';

                    $temLogo = file_exists($raiz . $logoRel);

                    // Verificação da foto opcional.
                    $fotoRel = isset($s['foto'])
                        ? $pastaImg . '/' . $s['foto']
                        : null;

                    $temFoto = $fotoRel && file_exists($raiz . $fotoRel);

                    // Classes originais preservadas.
                    $classes = 'sis-card sis-span-' . $s['span']
                        . ($s['destaque'] ? ' sis-card--escuro' : '')
                        . ($temFoto ? ' sis-card--foto' : '');

                    ?>

                    <a
                        class="<?= htmlspecialchars($classes) ?>"
                        href="<?= htmlspecialchars($href) ?>"
                        <?= $externo ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                    >

                        <div class="sis-card__corpo">

                            <span class="sis-card__logo<?= $temLogo ? '' : ' sis-card__logo--icone' ?>">

                                <?php if ($temLogo): ?>

                                    <img
                                        src="<?= $dot . $logoRel ?>"
                                        alt="Logo <?= htmlspecialchars($s['titulo']) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <i
                                        class="fa <?= htmlspecialchars($s['icone']) ?>"
                                        aria-hidden="true"
                                    ></i>

                                <?php endif; ?>

                            </span>

                            <h3>
                                <?= htmlspecialchars($s['titulo']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($s['texto']) ?>
                            </p>

                            <span class="sis-card__link">
                                Saiba mais
                                <i class="fa fa-angle-right" aria-hidden="true"></i>
                            </span>

                        </div>

                        <?php if ($temFoto): ?>

                            <img
                                class="sis-card__foto"
                                src="<?= $dot . $fotoRel ?>"
                                alt="Imagem ilustrativa do sistema <?= htmlspecialchars($s['titulo']) ?>"
                                loading="lazy"
                            >

                        <?php endif; ?>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- CTA FINAL -->
    <section class="sis-cta">

        <div class="sis-container" data-aos="zoom-in-up">

            <div class="sis-cta__box">

                <h2>
                    Não sabe qual sistema escolher?
                </h2>

                <p>
                    Conte como funciona o seu negócio e nossa equipe
                    indica a solução.
                </p>

                <a
                    class="sis-btn"
                    href="<?= htmlspecialchars($link_contato) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Falar no WhatsApp
                </a>

            </div>

        </div>

    </section>

</main>
