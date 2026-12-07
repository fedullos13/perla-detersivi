/**
 * Perla — bolle e perle di profumo
 * Bolle di sapone e perline fluttuano su più profondità e si muovono con lo scroll
 * (parallasse + rotazione), come le foglie di ederapositano.com.
 *
 * Markup richiesto: <main class="relative"> con dentro <div data-scent-layer>.
 * Su WordPress: enqueue dopo gsap + ScrollTrigger (dipendenze).
 */
(function () {
  'use strict';
  if (!window.gsap || !window.ScrollTrigger) return;
  gsap.registerPlugin(ScrollTrigger);

  var layer = document.querySelector('[data-scent-layer]');
  if (!layer) return;
  var host = layer.parentElement;
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var NS = 'http://www.w3.org/2000/svg';

  var PEARL_COLORS = ['#E2508F', '#7C4FD0', '#2D5BD6', '#1FB08E', '#F6D58A'];

  var floaters = [], floatTrigger;

  function el(name, attrs) {
    var n = document.createElementNS(NS, name);
    for (var k in attrs) n.setAttribute(k, attrs[k]);
    return n;
  }

  function makeFloaters(W, H) {
    floaters.forEach(function (f) { f.remove(); });
    floaters = [];
    var mobile = W < 768;
    // niente fluttuanti sopra il banner della hero
    var hero = host.querySelector('#hero');
    var startY = hero ? hero.offsetHeight : 0;
    var n = Math.round((H - startY) / (mobile ? 420 : 260));
    var seed = 11;
    function rnd() { seed = (seed * 9301 + 49297) % 233280; return seed / 233280; }
    for (var i = 0; i < n; i++) {
      // bolle di sapone (come nei cataloghi) e qualche perla; le foglioline/petali sono stati tolti (05/12)
      var r = rnd();
      var kind = r < 0.68 ? 'bubble' : 'pearl';
      var depth = 0.3 + rnd() * 1.1; // più profondo = più grande e più veloce
      var size = kind === 'bubble' ? 16 + depth * 40 : 8 + depth * 14;
      var edgeBias = rnd() < 0.8;
      var x = edgeBias ? (rnd() < 0.5 ? rnd() * 12 : 88 + rnd() * 11) : 15 + rnd() * 70;
      var y = startY + (i / n) * (H - startY) + rnd() * 200;
      var node;
      if (kind === 'bubble') {
        node = document.createElement('span');
        node.className = 'bubble';
      } else {
        node = document.createElement('span');
        node.className = 'pearl';
        node.style.setProperty('--c', PEARL_COLORS[Math.floor(rnd() * PEARL_COLORS.length)]);
      }
      node.classList.add('petal'); // classe di posizionamento comune a tutti i fluttuanti
      node.style.width = node.style.height = size.toFixed(0) + 'px';
      node.style.left = x.toFixed(2) + '%';
      node.style.top = y.toFixed(0) + 'px';
      node.style.opacity = kind === 'bubble' ? '1' : (0.45 + depth * 0.4).toFixed(2);
      if (depth < 0.6) node.style.filter = 'blur(1.5px)';
      node.dataset.depth = depth.toFixed(2);
      node.dataset.spin = kind === 'bubble' ? '0' : ((rnd() - 0.5) * 540).toFixed(0); // la bolla non ruota: il riflesso resta in alto
      node.dataset.sway = ((rnd() - 0.5) * 60).toFixed(0);
      layer.appendChild(node);
      floaters.push(node);
    }
  }

  function build() {
    makeFloaters(host.clientWidth, host.scrollHeight);
    if (floatTrigger) floatTrigger.kill();
    if (reduced) return;

    var items = floaters.map(function (f) {
      return { node: f, depth: +f.dataset.depth, spin: +f.dataset.spin, sway: +f.dataset.sway };
    });
    floatTrigger = ScrollTrigger.create({
      trigger: host,
      start: 'top top',
      end: 'bottom bottom',
      onUpdate: function (self) {
        var y = window.scrollY;
        for (var i = 0; i < items.length; i++) {
          var s = items[i];
          var dy = -y * (s.depth - 0.5) * 0.35;
          var dx = Math.sin(y / 420 + i) * s.sway;
          s.node.style.transform = 'translate3d(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px,0) rotate(' + (self.progress * s.spin).toFixed(1) + 'deg)';
        }
      }
    });
  }

  var t;
  function rebuild() { clearTimeout(t); t = setTimeout(function () { build(); ScrollTrigger.refresh(); }, 180); }

  window.addEventListener('load', function () { build(); ScrollTrigger.refresh(); });
  var lastW = window.innerWidth;
  window.addEventListener('resize', function () {
    if (Math.abs(window.innerWidth - lastW) < 2) return; // ignora la barra mobile che appare/scompare
    lastW = window.innerWidth;
    rebuild();
  });
})();
