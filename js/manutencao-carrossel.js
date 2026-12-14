// js/manutencao-carrossel.js
document.querySelectorAll('[data-carrossel]').forEach(function (raiz) {
  var trilho = raiz.querySelector('.mnt-carrossel__trilho');
  var slides = trilho.children;
  var anterior = raiz.querySelector('.mnt-seta--ant');
  var proximo = raiz.querySelector('.mnt-seta--prox');
  var dots = raiz.querySelector('.mnt-dots');
  var suave = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
  if (!slides.length) return;

  // distância entre um slide e o próximo (largura + espaço)
  function passo() {
    return slides.length > 1 ? slides[1].offsetLeft - slides[0].offsetLeft : trilho.clientWidth;
  }
  function ultimo() {
    return Math.max(0, Math.round((trilho.scrollWidth - trilho.clientWidth) / passo()));
  }
  function atual() {
    return Math.round(trilho.scrollLeft / passo());
  }
  function irPara(i) {
    i = Math.max(0, Math.min(i, ultimo()));
    trilho.scrollTo({ left: i * passo(), behavior: suave });
  }

  function atualizar() {
    var i = atual();
    anterior.disabled = i <= 0;
    proximo.disabled = i >= ultimo();
    Array.prototype.forEach.call(dots.children, function (d, n) {
      d.setAttribute('aria-current', n === i);
    });
  }

  // um dot para cada posição possível (muda conforme a largura da tela)
  function montarDots() {
    var total = ultimo();
    dots.innerHTML = '';
    anterior.hidden = proximo.hidden = total === 0;
    for (var n = 0; total > 0 && n <= total; n++) {
      var d = document.createElement('button');
      d.type = 'button';
      d.className = 'mnt-dot';
      d.setAttribute('aria-label', 'Ir para a posição ' + (n + 1));
      d.addEventListener('click', irPara.bind(null, n));
      dots.appendChild(d);
    }
    atualizar();
  }

  anterior.addEventListener('click', function () { irPara(atual() - 1); });
  proximo.addEventListener('click', function () { irPara(atual() + 1); });
  trilho.addEventListener('scroll', atualizar, { passive: true });
  window.addEventListener('resize', montarDots);

  trilho.addEventListener('keydown', function (e) {
    if (e.target !== trilho || (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight')) return;
    e.preventDefault();
    irPara(atual() + (e.key === 'ArrowRight' ? 1 : -1));
  });

  // arrastar com o mouse (no toque, o navegador já faz o swipe)
  var inicioX = null, inicioScroll = 0, inicioIndice = 0, espera;
  trilho.addEventListener('pointerdown', function (e) {
    if (e.pointerType !== 'mouse' || e.button !== 0 || e.target.closest('video')) return;
    clearTimeout(espera);
    inicioX = e.clientX;
    inicioScroll = trilho.scrollLeft;
    inicioIndice = atual();
    trilho.classList.add('is-arrastando');
    trilho.setPointerCapture(e.pointerId);
  });
  trilho.addEventListener('pointermove', function (e) {
    if (inicioX !== null) trilho.scrollLeft = inicioScroll - (e.clientX - inicioX);
  });
  function soltar(e) {
    if (inicioX === null) return;
    var dx = e.clientX - inicioX;
    var destino = atual();
    if (destino === inicioIndice && Math.abs(dx) > 50) destino += dx < 0 ? 1 : -1;
    inicioX = null;
    irPara(destino);
    espera = setTimeout(function () { trilho.classList.remove('is-arrastando'); }, 450);
  }
  trilho.addEventListener('pointerup', soltar);
  trilho.addEventListener('pointercancel', soltar);

  // só um vídeo toca por vez, e pausa ao sair da tela
  var videos = raiz.querySelectorAll('video');
  videos.forEach(function (v) {
    v.addEventListener('play', function () {
      videos.forEach(function (outro) { if (outro !== v) outro.pause(); });
    });
  });
  if ('IntersectionObserver' in window) {
    var observador = new IntersectionObserver(function (itens) {
      itens.forEach(function (item) {
        if (item.intersectionRatio < 0.5 && !document.fullscreenElement) item.target.pause();
      });
    }, { threshold: 0.5 });
    videos.forEach(function (v) { observador.observe(v); });
  }

  montarDots();
});