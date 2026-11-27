/* Vértice Motors — interações do site */
(function () {
  'use strict';

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

  /* Armazenamento local com proteção (pode estar bloqueado no navegador) */
  function ler(chave) {
    try { return JSON.parse(localStorage.getItem(chave)) || []; } catch (e) { return []; }
  }
  function salvar(chave, valor) {
    try { localStorage.setItem(chave, JSON.stringify(valor)); } catch (e) { /* sem armazenamento */ }
  }

  /* ---------- Menu no celular ---------- */
  var botaoMenu = $('.menu-botao');
  var menu = $('#menu');
  if (botaoMenu && menu) {
    botaoMenu.addEventListener('click', function () {
      var aberto = menu.classList.toggle('aberto');
      botaoMenu.setAttribute('aria-expanded', String(aberto));
      botaoMenu.setAttribute('aria-label', aberto ? 'Fechar menu' : 'Abrir menu');
    });
    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' && menu.classList.contains('aberto')) botaoMenu.click();
    });
  }

  /* ---------- Favoritos ---------- */
  var FAV = 'vertice_favoritos';
  function atualizarFavoritos() {
    var favs = ler(FAV);
    $$('[data-fav]').forEach(function (b) {
      var ativo = favs.indexOf(Number(b.dataset.fav)) !== -1;
      b.setAttribute('aria-pressed', String(ativo));
      var rotulo = $('[data-fav-rotulo]', b);
      if (rotulo) rotulo.textContent = ativo ? 'Nos favoritos' : 'Favoritar';
    });
    $$('[data-fav-count]').forEach(function (c) { c.textContent = favs.length; });
  }
  function filtrarFavoritos() {
    var favs = ler(FAV);
    var lista = $('[data-lista]');
    if (!lista) return;
    var visiveis = 0;
    $$('[data-carro]', lista).forEach(function (card) {
      var mostrar = favs.indexOf(Number(card.dataset.carro)) !== -1;
      card.hidden = !mostrar;
      if (mostrar) visiveis++;
    });
    var vazio = $('[data-sem-favoritos]');
    if (vazio) vazio.hidden = visiveis > 0;
    var total = $('[data-total]');
    if (total) total.textContent = visiveis;
  }
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-fav]');
    if (!b) return;
    var id = Number(b.dataset.fav);
    var favs = ler(FAV);
    var i = favs.indexOf(id);
    if (i === -1) favs.push(id); else favs.splice(i, 1);
    salvar(FAV, favs);
    atualizarFavoritos();
    if (document.body.classList.contains('so-favoritos')) filtrarFavoritos();
  });
  if (/[?&]favoritos=1/.test(location.search)) {
    document.body.classList.add('so-favoritos');
    filtrarFavoritos();
  }
  atualizarFavoritos();

  /* ---------- Comparar (até 3 carros) ---------- */
  var CMP = 'vertice_comparar';
  var barra = $('[data-barra-comparar]');
  function atualizarComparar() {
    var ids = ler(CMP);
    $$('[data-comparar]').forEach(function (c) {
      var marcado = ids.indexOf(Number(c.dataset.comparar)) !== -1;
      c.checked = marcado;
      c.disabled = !marcado && ids.length >= 3;
    });
    if (!barra) return;
    barra.hidden = ids.length === 0;
    $('[data-comparar-total]', barra).textContent = ids.length;
    var link = $('[data-comparar-link]', barra);
    link.href = 'comparar.php?ids=' + ids.join(',');
    link.classList.toggle('desabilitado', ids.length < 2);
    link.setAttribute('aria-disabled', String(ids.length < 2));
  }
  document.addEventListener('change', function (ev) {
    var c = ev.target.closest('[data-comparar]');
    if (!c) return;
    var id = Number(c.dataset.comparar);
    var ids = ler(CMP);
    var i = ids.indexOf(id);
    if (c.checked && i === -1 && ids.length < 3) ids.push(id);
    if (!c.checked && i !== -1) ids.splice(i, 1);
    salvar(CMP, ids);
    atualizarComparar();
  });
  if (barra) {
    $('[data-comparar-limpar]', barra).addEventListener('click', function () {
      salvar(CMP, []);
      atualizarComparar();
    });
    $('[data-comparar-link]', barra).addEventListener('click', function (ev) {
      if (ler(CMP).length < 2) ev.preventDefault();
    });
  }
  atualizarComparar();
  // Em comparar.php sem ids na URL, usa os carros que o visitante já marcou
  if (/comparar\.php/.test(location.pathname) && !/[?&]ids=/.test(location.search) && ler(CMP).length >= 2) {
    location.replace('comparar.php?ids=' + ler(CMP).join(','));
  }

  /* ---------- Vitrine rotativa (hero) ---------- */
  $$('[data-slider]').forEach(function (vitrine) {
    var slides = $$('.vitrine__slide', vitrine);
    var pontos = $$('[data-ponto]', vitrine);
    var atual = 0;
    var timer = null;
    var reduzir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function ir(n) {
      atual = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) {
        var ativo = i === atual;
        s.hidden = !ativo;
        s.classList.toggle('ativo', ativo);
      });
      pontos.forEach(function (p, i) {
        if (i === atual) p.setAttribute('aria-current', 'true'); else p.removeAttribute('aria-current');
      });
    }
    function iniciar() {
      if (reduzir || timer) return;
      timer = setInterval(function () { ir(atual + 1); }, 6000);
    }
    function parar() { clearInterval(timer); timer = null; }

    $('[data-anterior]', vitrine).addEventListener('click', function () { ir(atual - 1); });
    $('[data-proximo]', vitrine).addEventListener('click', function () { ir(atual + 1); });
    pontos.forEach(function (p) {
      p.addEventListener('click', function () { ir(Number(p.dataset.ponto)); });
    });
    vitrine.addEventListener('mouseenter', parar);
    vitrine.addEventListener('mouseleave', iniciar);
    vitrine.addEventListener('focusin', parar);
    vitrine.addEventListener('focusout', iniciar);
    document.addEventListener('visibilitychange', function () { if (document.hidden) parar(); else iniciar(); });
    iniciar();
  });

  /* ---------- Galeria do carro ---------- */
  $$('[data-galeria]').forEach(function (g) {
    var img = $('[data-galeria-img]', g);
    $$('[data-foto]', g).forEach(function (b) {
      b.addEventListener('click', function () {
        img.src = b.dataset.foto;
        img.alt = b.dataset.alt;
        $$('[data-foto]', g).forEach(function (o) { o.removeAttribute('aria-current'); });
        b.setAttribute('aria-current', 'true');
      });
    });
  });

  /* ---------- Compartilhar ---------- */
  $$('[data-compartilhar]').forEach(function (b) {
    b.addEventListener('click', function () {
      var rotulo = $('[data-compartilhar-rotulo]', b);
      var dados = { title: b.dataset.titulo, url: location.href };
      if (navigator.share) {
        navigator.share(dados).catch(function () { /* cancelado */ });
        return;
      }
      var avisar = function (txt) {
        rotulo.textContent = txt;
        setTimeout(function () { rotulo.textContent = 'Compartilhar'; }, 2200);
      };
      if (navigator.clipboard) {
        navigator.clipboard.writeText(location.href).then(function () { avisar('Link copiado'); }, function () { avisar('Copie pelo endereço'); });
      } else {
        avisar('Copie pelo endereço');
      }
    });
  });

  /* ---------- Simulador de financiamento ---------- */
  var reais = function (v) {
    return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL', maximumFractionDigits: 0 });
  };
  $$('[data-simulador]').forEach(function (sim) {
    var entrada = $('[data-entrada]', sim);
    var parcelas = $('[data-parcelas]', sim);
    var saidaEntrada = $('[data-saida-entrada]', sim);
    var resultado = $('[data-resultado]', sim);
    var detalhe = $('[data-detalhe]', sim);
    var campoValor = $('[data-valor]', sim);
    var seletorCarro = $('[data-carro-select]', sim);
    var seletorTaxa = $('[data-taxa]', sim);
    var tabela = $('[data-tabela]');

    function preco() {
      return campoValor ? Number(campoValor.value) || 0 : Number(sim.dataset.preco);
    }
    function taxa() {
      return (seletorTaxa ? Number(seletorTaxa.value) : 1.49) / 100;
    }
    // Tabela Price: PMT = PV * i / (1 - (1 + i)^-n)
    function pmt(financiado, n) {
      return financiado * taxa() / (1 - Math.pow(1 + taxa(), -n));
    }
    function calcular() {
      var valor = preco();
      var pct = Number(entrada.value);
      var n = Number(parcelas.value);
      var valorEntrada = valor * pct / 100;
      var financiado = valor - valorEntrada;
      saidaEntrada.textContent = pct + '% (' + reais(valorEntrada) + ')';
      if (financiado <= 0 || !valor) {
        resultado.textContent = valor ? 'À vista' : '—';
        detalhe.textContent = '';
        if (tabela) tabela.innerHTML = '';
        return;
      }
      var p = pmt(financiado, n);
      resultado.textContent = n + 'x de ' + reais(p);
      detalhe.textContent = 'Total financiado: ' + reais(p * n) + ' + entrada de ' + reais(valorEntrada);
      if (tabela) {
        tabela.innerHTML = [12, 24, 36, 48, 60].map(function (m) {
          var pm = pmt(financiado, m);
          return '<tr><th scope="row">' + m + 'x</th><td>' + reais(pm) + '</td><td>' + reais(pm * m + valorEntrada) + '</td></tr>';
        }).join('');
      }
    }
    if (seletorCarro && campoValor) {
      var sincronizar = function () {
        var opt = seletorCarro.options[seletorCarro.selectedIndex];
        var p = Number(opt.dataset.preco);
        if (p) campoValor.value = p;
        campoValor.readOnly = !!p;
        calcular();
      };
      seletorCarro.addEventListener('change', sincronizar);
      sincronizar();
    }
    [entrada, parcelas, seletorTaxa, campoValor].forEach(function (el) {
      if (el) el.addEventListener(el === entrada || el === campoValor ? 'input' : 'change', calcular);
    });
    calcular();
  });

  /* ---------- Máscara de telefone ---------- */
  $$('input[type="tel"]').forEach(function (campo) {
    campo.addEventListener('input', function () {
      var d = campo.value.replace(/\D/g, '').slice(0, 11);
      var t = d;
      if (d.length > 10) t = '(' + d.slice(0, 2) + ') ' + d.slice(2, 7) + '-' + d.slice(7);
      else if (d.length > 6) t = '(' + d.slice(0, 2) + ') ' + d.slice(2, 6) + '-' + d.slice(6);
      else if (d.length > 2) t = '(' + d.slice(0, 2) + ') ' + d.slice(2);
      else if (d.length) t = '(' + d;
      campo.value = t;
    });
  });

  /* ---------- Filtros do estoque no celular ---------- */
  var caixa = $('.filtros-caixa');
  if (caixa && window.matchMedia('(max-width: 860px)').matches) caixa.removeAttribute('open');

  /* ---------- Aviso de cookies ---------- */
  var avisoCookies = $('[data-cookies]');
  if (avisoCookies && ler('vertice_cookies').length === 0) {
    avisoCookies.hidden = false;
    $('[data-cookies-ok]', avisoCookies).addEventListener('click', function () {
      salvar('vertice_cookies', [1]);
      avisoCookies.hidden = true;
    });
  }
})();
