<style>
  #egg-copy {
    cursor: default;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
    padding: 0 3px;
  }

  .egg-balao {
    position: absolute;
    z-index: 1001;
    padding: 12px 18px;
    border-radius: 14px;
    background: #fff;
    color: #000066;
    font: 600 15px Montserrat, sans-serif;
    white-space: nowrap;
    box-shadow: 0 6px 18px rgba(0, 0, 0, .3);
    animation: egg-pop .25s ease-out;
  }

  /* pontinha do balão, apontando para o © */
  .egg-balao::after {
    content: "";
    position: absolute;
    top: 100%;
    left: var(--seta);
    margin-left: -8px;
    border: 8px solid transparent;
    border-top-color: #fff;
  }

  @keyframes egg-pop {
    from { opacity: 0; transform: translateY(8px) scale(.9); }
    to   { opacity: 1; transform: none; }
  }

  @media (prefers-reduced-motion: reduce) {
    .egg-balao { animation: none; }
  }
</style>

<script>
  (function () {
    var copy = document.getElementById('egg-copy');
    if (!copy) return;

    var cliques = 0, ultimo = 0, balao = null, timer = null;

    function fechar() {
      clearTimeout(timer);
      if (balao) balao.remove();
      balao = null;
    }

    function abrir() {
      fechar();
      balao = document.createElement('div');
      balao.className = 'egg-balao';
      balao.setAttribute('role', 'status');
      balao.textContent = 'Não tem como.';
      document.body.appendChild(balao);

      // posiciona acima do ©, sem sair da tela
      var r = copy.getBoundingClientRect();
      var centro = r.left + r.width / 2;
      var largura = balao.offsetWidth;
      var maximo = document.documentElement.clientWidth - largura - 8;
      var esquerda = Math.max(8, Math.min(centro - largura / 2, maximo));

      balao.style.left = (esquerda + window.pageXOffset) + 'px';
      balao.style.top = (r.top + window.pageYOffset - balao.offsetHeight - 10) + 'px';
      balao.style.setProperty('--seta', (centro - esquerda) + 'px');

      timer = setTimeout(fechar, 3000); // some após 3 segundos
    }

    copy.addEventListener('click', function () {
      var agora = Date.now();
      // "rápido" = no máximo 500 ms entre um clique e outro
      cliques = (agora - ultimo <= 500) ? cliques + 1 : 1;
      ultimo = agora;

      if (cliques === 3) {
        cliques = 0;
        abrir();
      }
    });

    window.addEventListener('resize', fechar);
  })();
</script>