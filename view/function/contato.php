<?php
/* View de Contato — ABCS Informática. Navbar e footer continuam no layout do projeto. */

$wa = isset($linkWhatsApp) ? $linkWhatsApp : 'https://wa.me/551938661100';
$dotP = isset($dot) ? $dot : '';

// Assunto pré-selecionado: aproveita o valor que $this->assunto() já devolvia (ex.: value="Suporte")
$pre = '';
$raw = (string) $this->assunto();
if (preg_match('/value\s*=\s*["\']([^"\']*)["\']/i', $raw, $m)) $pre = trim($m[1]);

$assuntos = array('Sistemas', 'ABCS Pay', 'Suporte', 'Manutenção', 'Certificado digital', 'Equipamentos e insumos', 'Consultoria', 'Outro');
?>
<link rel="stylesheet" href="/css/contato.css">
<link rel="stylesheet" href="/css/contato-adicoes.css">

<section class="abcs-hero" aria-labelledby="abcs-hero-title">
  <div class="abcs-wrap-hero">
    <h1 id="abcs-hero-title">Fale com a ABCS</h1>
    <p>Tire dúvidas, peça um orçamento ou solicite atendimento. Escolha o canal que preferir.</p>
    <a class="abcs-hero-btn" href="<?php echo $wa; ?>" target="_blank" rel="noopener">
      <i class="fa fa-whatsapp" aria-hidden="true"></i> Falar no WhatsApp
    </a>
  </div>
</section>

<main class="abcs-wrap abcs-grid" id="pagina5">
  <div class="abcs-col">
    <section class="abcs-card abcs-info" aria-labelledby="abcs-info-title">
      <h2 id="abcs-info-title">Canais de atendimento</h2>
      <ul>
        <li>
          <span class="abcs-ico" aria-hidden="true"><i class="fa fa-phone"></i></span>
          <span><small>WhatsApp e telefone</small>
            <a href="tel:+551938661100">(19) 3866-1100</a></span>
        </li>
        <li>
          <span class="abcs-ico" aria-hidden="true"><i class="fa fa-envelope"></i></span>
          <span><small>E-mail</small>
            <a href="mailto:contato@abcsinformatica.com.br">contato@abcsinformatica.com.br</a></span>
        </li>
        <li>
          <span class="abcs-ico" aria-hidden="true"><i class="fa fa-map-marker"></i></span>
          <span><small>Endereço</small>
            R. das Angélicas, 622, Centro, Conchal, SP, 13835-000</span>
        </li>
        <li>
          <span class="abcs-ico" aria-hidden="true"><i class="fa fa-instagram"></i></span>
          <span><small>Instagram</small>
            <a href="https://www.instagram.com/abcsinformatica/" target="_blank" rel="noopener">@abcsinformatica</a></span>
        </li>
        <li>
          <span class="abcs-ico" aria-hidden="true"><i class="fa fa-clock-o"></i></span>
          <span><small>Horário</small>
            De segunda a sexta-feira, das 8h às 18h</span>
        </li>
      </ul>
    </section>

    <!-- O iframe do Google só é criado após consentimento (ver script abaixo) -->
    <div class="abcs-visual" id="abcs-map" data-src="https://www.google.com/maps?q=R.+das+Ang%C3%A9licas,+622+-+Centro,+Conchal+-+SP&amp;z=16&amp;output=embed">
      <div class="abcs-map-ph" id="abcs-map-ph">
        <p>O mapa é fornecido pelo Google, que pode coletar dados do seu navegador.</p>
        <button type="button" class="abcs-btn-ghost" id="abcs-map-load">Carregar mapa</button>
      </div>
      <div class="abcs-loc">
        <strong>Visite nossa loja em Conchal</strong>
        <span>R. das Angélicas, 622 - Centro</span>
        <a class="abcs-loc-btn" target="_blank" rel="noopener"
           href="https://www.google.com/maps/dir/?api=1&amp;destination=R.+das+Ang%C3%A9licas,+622+-+Centro,+Conchal+-+SP">
          <i class="fa fa-location-arrow" aria-hidden="true"></i> Como chegar
        </a>
      </div>
    </div>
  </div>

  <section class="abcs-card abcs-form-card" aria-labelledby="abcs-form-title">
    <h2 id="abcs-form-title">Envie uma mensagem</h2>
    <p class="abcs-sub">Preencha os campos e nossa equipe responde em até 24 horas úteis.</p>

    <form action="./contatoRealizado" method="post" id="contact_form" novalidate>
      <div class="abcs-row">
        <div class="abcs-field">
          <label for="nome">Nome</label>
          <input id="nome" name="nome" type="text" autocomplete="name" required>
          <span class="abcs-err" data-for="nome"></span>
        </div>
        <div class="abcs-field">
          <label for="empresa">Empresa <span class="abcs-opt">(opcional)</span></label>
          <input id="empresa" name="empresa" type="text" autocomplete="organization">
        </div>
      </div>

      <div class="abcs-row">
        <div class="abcs-field">
          <label for="telefone">Telefone ou WhatsApp</label>
          <input id="telefone" name="telefone" type="tel" placeholder="(19) 91234-5678" autocomplete="tel" required>
          <span class="abcs-err" data-for="telefone"></span>
        </div>
        <div class="abcs-field">
          <label for="email">E-mail</label>
          <input id="email" name="email" type="email" autocomplete="email" required>
          <span class="abcs-err" data-for="email"></span>
        </div>
      </div>

      <div class="abcs-field">
        <label for="assunto">Assunto</label>
        <select id="assunto" name="assunto" required>
          <option value="">Selecione o assunto</option>
          <?php foreach ($assuntos as $a): ?>
            <option value="<?php echo $a; ?>"<?php echo (mb_strtolower($a) === mb_strtolower($pre)) ? ' selected' : ''; ?>><?php echo $a; ?></option>
          <?php endforeach; ?>
        </select>
        <span class="abcs-err" data-for="assunto"></span>
      </div>

      <div class="abcs-field">
        <label for="mensagem">Como podemos ajudar?</label>
        <textarea id="mensagem" name="mensagem" rows="6" required></textarea>
        <span class="abcs-err" data-for="mensagem"></span>
      </div>

      <div class="abcs-field abcs-check">
        <label for="consentimento">
          <input id="consentimento" name="consentimento" type="checkbox" value="1" required>
          <span>Usaremos seus dados para responder a este contato. Consulte nossa
            <a href="<?php echo $dotP; ?>/privacidade" target="_blank" rel="noopener">Política de Privacidade</a>.</span>
        </label>
        <span class="abcs-err" data-for="consentimento"></span>
      </div>

      <p class="abcs-status" id="abcs-status" role="status" aria-live="polite"></p>

      <button type="submit" class="abcs-btn" id="abcs-submit">
        <i class="fa fa-paper-plane" aria-hidden="true"></i>
        <span>Enviar mensagem</span>
      </button>
    </form>
  </section>
</main>

<script>
/* Validação do formulário de contato. O envio continua sendo o POST nativo para ./contatoRealizado. */
(function () {
  var form = document.getElementById('contact_form');
  if (!form) return;

  var btn = document.getElementById('abcs-submit');
  var status = document.getElementById('abcs-status');
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var sending = false;

  function setError(input, msg) {
    var slot = form.querySelector('.abcs-err[data-for="' + input.name + '"]');
    input.classList.toggle('is-invalid', !!msg);
    input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (slot) slot.textContent = msg || '';
  }

  function check(input) {
    var msg = '';
    if (input.type === 'checkbox') {
      if (!input.checked) msg = 'Marque esta opção para continuar.';
    } else {
      var v = input.value.trim();
      var digits = v.replace(/\D/g, '');
      if (!v) msg = 'Preencha este campo para continuar.';
      else if (input.name === 'email' && !emailRe.test(v)) msg = 'Informe um e-mail válido.';
      else if (input.name === 'nome' && v.length < 3) msg = 'Informe seu nome.';
      else if (input.name === 'telefone' && (digits.length < 10 || digits.length > 11)) msg = 'Informe um telefone com DDD.';
      else if (input.name === 'mensagem' && v.length < 10) msg = 'Descreva um pouco mais como podemos ajudar.';
    }
    setError(input, msg);
    return !msg;
  }

  var fields = ['nome', 'telefone', 'email', 'assunto', 'mensagem', 'consentimento']
    .map(function (n) { return form.elements[n]; });

  fields.forEach(function (f) {
    var ev = f.type === 'checkbox' ? 'change' : 'blur';
    f.addEventListener(ev, function () { check(f); });
    f.addEventListener('input', function () { if (f.classList.contains('is-invalid')) check(f); });
  });

  form.addEventListener('submit', function (e) {
    if (sending) { e.preventDefault(); return; }

    var ok = fields.map(check).every(Boolean);
    if (!ok) {
      e.preventDefault();
      status.className = 'abcs-status is-error';
      status.textContent = 'Corrija os campos destacados e tente novamente.';
      var first = form.querySelector('.is-invalid');
      if (first) first.focus();
      return;
    }

    sending = true;
    btn.disabled = true;
    btn.querySelector('span').textContent = 'Enviando...';
    status.className = 'abcs-status';
    status.textContent = '';
  });

  window.addEventListener('pageshow', function (ev) {
    if (ev.persisted) {
      sending = false;
      btn.disabled = false;
      btn.querySelector('span').textContent = 'Enviar mensagem';
    }
  });
})();
</script>

<script>
/* Mapa (LGPD): o iframe do Google só é criado se o visitante aceitou os cookies de terceiros
   ou clicou em "Carregar mapa". O iframe tem tamanho interno fixo (560x420) e é escalado para cobrir o card. */
(function () {
  var box = document.getElementById('abcs-map');
  if (!box) return;

  var W = 560, H = 420;

  function fit() {
    var cw = box.clientWidth, ch = box.clientHeight;
    if (!cw || !ch) return;
    var s = Math.max(cw / W, ch / H);
    box.style.setProperty('--map-w', W + 'px');
    box.style.setProperty('--map-h', H + 'px');
    box.style.setProperty('--map-s', s.toFixed(4));
  }

  function carregarMapa() {
    if (box.querySelector('iframe')) return;
    var f = document.createElement('iframe');
    f.title = 'Localização da ABCS Informática no Google Maps';
    f.src = box.getAttribute('data-src');
    f.setAttribute('referrerpolicy', 'no-referrer-when-downgrade');
    f.setAttribute('allowfullscreen', '');
    box.insertBefore(f, box.firstChild);
    var ph = document.getElementById('abcs-map-ph');
    if (ph) ph.style.display = 'none';
    fit();
  }

  function permitido() { return window.abcsConsent && window.abcsConsent.allows(); }

  document.getElementById('abcs-map-load').addEventListener('click', carregarMapa);
  document.addEventListener('abcs:consent', function () { if (permitido()) carregarMapa(); });

  fit();
  if ('ResizeObserver' in window) new ResizeObserver(fit).observe(box);
  else window.addEventListener('resize', fit);
  window.addEventListener('load', function () { fit(); if (permitido()) carregarMapa(); });
})();
</script>