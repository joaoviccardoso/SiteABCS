<?php
// Contato do suporte via WhatsApp (número com DDI 55 + DDD + número, sem espaços)
$linkSuporte = 'https://wa.me/551938661100?text=' . rawurlencode('Olá! Preciso de ajuda para gerar a senha do meu sistema ABCS.');

if (!function_exists('h')) {
  function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
  }
}

$serial = isset($_POST['serial']) ? trim($_POST['serial']) : ($serial ?? '');
?>
<section class="servico" id="pagina4">
  <div class="servico__grid">
    <div class="servico__conteudo">
      <p class="sis-badge">Área do cliente</p>
      <h1>Gere a senha do seu sistema ABCS</h1>
      <p class="servico__texto">Digite o número de série (serial) do sistema para gerar ou recuperar sua senha de acesso.</p>

      <form class="servico__form" method="POST" action="/senha">
        <label for="serial">Número de série (serial)</label>
        <input type="text" name="serial" id="serial" placeholder="Digite o serial"
               style="text-transform: uppercase;"
               value="<?php echo h($serial); ?>" />
        <button class="servico__btn" type="submit">Gerar senha</button>
      </form>

      <?php if ($_POST) { ?>
        <div class="servico__resultado">
          <?php if ($serial === '') { ?>
            <p class="servico__erro">Digite o número de série para continuar.</p>
          <?php } else { ?>
            <?php echo $this->retornoSite($obj); ?>
          <?php } ?>
        </div>
      <?php } ?>

      <details class="servico__ajudabox">
        <summary>Como utilizar</summary>
        <div class="servico__ajudabox-conteudo">
          <h2>Como funciona</h2>
          <ol>
            <!-- TODO: preencher os trechos entre colchetes antes de publicar -->
            <li><strong>Localize o serial:</strong> encontre o número serial exibido na tela de proteção do sistema.</li>
            <li><strong>Digite o número:</strong> confira se está igual ao exibido.</li>
            <li><strong>Gere a senha:</strong> clique no botão.</li>
            <li><strong>Use no sistema:</strong> insira a senha recebida no campo indicado e clique em OK.</li>
          </ol>

          <figure class="servico__exemplo">
            <img src="/img/SerialExemplo.jpeg" alt="Exemplo da tela do sistema ABCS mostrando onde fica o número de série (serial)" loading="lazy" />
            <figcaption>Exemplo: o serial aparece na tela do sistema, como mostrado acima.</figcaption>
          </figure>

          <hr />

          <h2>Precisa de ajuda?</h2>
          <p>Não encontrou o serial ou a senha não funcionou? Fale com o nosso suporte. Tenha em mãos o nome da empresa e o sistema que você usa.</p>
          <a class="servico__btn servico__btn--ajuda" href="<?php echo h($linkSuporte); ?>" target="_blank" rel="noopener">Falar com o suporte</a>
        </div>
      </details>
    </div>

    <div class="servico__foto">
      <img src="/img/GerarSenha.png" alt="Pessoa usando celular com cadeado de segurança diante de um notebook" />
    </div>
  </div>
</section>