<?php
/* Aviso de cookies (LGPD). Inclua UMA vez no layout, logo antes do </body>, FORA do #conteudo:
   <?php include 'cookies.php'; ?>
   Sem backend: a escolha fica em localStorage. Para reabrir: window.abcsConsent.open() */
$dotC = isset($dot) ? $dot : '';
?>
<style>
.abcs-cookie[hidden] { display: none; }
.abcs-cookie {
  position: fixed; left: 16px; right: 16px; bottom: 16px; z-index: 9000;
  display: flex; justify-content: center; pointer-events: none;
  font-family: Montserrat, Arial, sans-serif;
}
.abcs-cookie-box {
  pointer-events: auto; max-width: 720px; width: 100%;
  background: #0e1a33; color: #e8eefb; border-radius: 12px; padding: 18px 20px;
  box-shadow: 0 10px 30px rgba(0,0,0,.35); display: flex; gap: 16px; align-items: center; flex-wrap: wrap;
}
.abcs-cookie-box p { margin: 0; flex: 1 1 320px; font-size: .85rem; line-height: 1.55; }
.abcs-cookie-box a { color: #7cc4ff; font-weight: 600; }
.abcs-cookie-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.abcs-cookie-actions button {
  border-radius: 8px; padding: 10px 16px; font: inherit; font-size: .85rem; font-weight: 700; cursor: pointer;
  border: 1px solid #7cc4ff; background: transparent; color: #fff;
}
.abcs-cookie-actions button.primario { background: #0b5cc7; border-color: #0b5cc7; }
.abcs-cookie-actions button:focus-visible { outline: 3px solid rgba(124,196,255,.6); outline-offset: 2px; }
@media (max-width: 480px) { .abcs-cookie-actions { width: 100%; } .abcs-cookie-actions button { flex: 1; } }
</style>

<div id="abcs-cookie" class="abcs-cookie" role="dialog" aria-label="Aviso de cookies" hidden>
  <div class="abcs-cookie-box">
    <p>Usamos cookies essenciais para o site funcionar e, com a sua permissão, serviços de terceiros, como o Google Maps.
      Saiba mais na <a href="<?php echo $dotC; ?>/privacidade">Política de Privacidade</a>.</p>
    <div class="abcs-cookie-actions">
      <button type="button" id="abcs-cookie-ess">Somente essenciais</button>
      <button type="button" id="abcs-cookie-all" class="primario">Aceitar todos</button>
    </div>
  </div>
</div>

<script>
(function () {
  var KEY = 'abcs_cookie_consent', VER = 1;
  var el = document.getElementById('abcs-cookie');
  if (!el) return;

  function read() {
    try { var d = JSON.parse(localStorage.getItem(KEY)); return d && d.v === VER ? d : null; }
    catch (e) { return null; }
  }
  function save(choice) {
    var d = { v: VER, choice: choice, ts: new Date().toISOString() };
    try { localStorage.setItem(KEY, JSON.stringify(d)); } catch (e) {}
    el.hidden = true;
    document.dispatchEvent(new CustomEvent('abcs:consent', { detail: d }));
  }

  window.abcsConsent = {
    get: read,
    allows: function () { var d = read(); return !!d && d.choice === 'all'; },
    open: function () { el.hidden = false; }
  };

  document.getElementById('abcs-cookie-all').addEventListener('click', function () { save('all'); });
  document.getElementById('abcs-cookie-ess').addEventListener('click', function () { save('essential'); });

  if (!read()) el.hidden = false;
})();
</script>