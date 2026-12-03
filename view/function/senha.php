<?php
// Contato do suporte (ajustar para o canal definitivo: WhatsApp, e-mail ou página de contato)
$linkSuporte = 'tel:+551938661100';

$serial = isset($_POST['serial']) ? trim($_POST['serial']) : ($serial ?? '');
?>
<style>
  .servico__passos { margin: 28px 0 0; }
  .servico__passos h2,
  .servico__ajuda h2 { font-size: 1.1rem; margin: 0 0 10px; }
  .servico__passos ol { margin: 0; padding-left: 1.3em; line-height: 1.6; }
  .servico__ajuda { margin-top: 28px; }
  .servico__ajuda p { margin: 0 0 14px; line-height: 1.6; }
  .servico__btn--ajuda { display: inline-block; text-decoration: none; text-align: center; }
</style>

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
               value="<?php echo htmlspecialchars($serial, ENT_QUOTES, 'UTF-8'); ?>" />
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

      <div class="servico__passos">
        <h2>Como funciona</h2>
        <ol>
          <!-- TODO: preencher os trechos entre colchetes antes de publicar -->
          <li><strong>Localize o serial:</strong> [informar onde ele aparece no sistema].</li>
          <li><strong>Digite o número:</strong> confira se está igual ao exibido.</li>
          <li><strong>Gere a senha:</strong> clique no botão.</li>
          <li><strong>Use no sistema:</strong> [informar em qual tela a senha deve ser digitada].</li>
        </ol>
      </div>

      <div class="servico__ajuda">
        <h2>Precisa de ajuda?</h2>
        <p>Não encontrou o serial ou a senha não funcionou? Fale com o nosso suporte. Tenha em mãos o nome da empresa e o sistema que você usa.</p>
        <a class="servico__btn servico__btn--ajuda" href="<?php echo $linkSuporte; ?>">Falar com o suporte</a>
      </div>
    </div>

    <div class="servico__foto">
      <img src="/img/GerarSenha.png" alt="Pessoa usando celular com cadeado de segurança diante de um notebook" />
    </div>
  </div>
</section>