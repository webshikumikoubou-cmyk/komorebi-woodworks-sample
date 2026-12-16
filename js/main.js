(function () {
  var btn = document.querySelector('.menu-btn'), hdr = document.querySelector('.hdr');
  if (btn) btn.addEventListener('click', function () {
    var open = hdr.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
  });
  var onScroll = function () { hdr.classList.toggle('scrolled', window.scrollY > 10); };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  var fbtns = document.querySelectorAll('.filter button');
  fbtns.forEach(function (b) {
    b.addEventListener('click', function () {
      fbtns.forEach(function (x) { x.classList.toggle('on', x === b); });
      document.querySelectorAll('#works [data-cat]').forEach(function (el) {
        el.hidden = !(b.dataset.f === 'all' || el.dataset.cat === b.dataset.f);
      });
    });
  });

  var form = document.querySelector('form.form');
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    var bad = [];
    form.querySelectorAll('[required]').forEach(function (el) {
      var ng = el.type === 'checkbox' ? !el.checked : (!el.value.trim() || (el.type === 'email' && !/^\S+@\S+\.\S+$/.test(el.value)));
      el.classList.toggle('err', ng); if (ng) bad.push(el);
    });
    var msg = form.querySelector('.form-msg');
    if (bad.length) { msg.textContent = '入力されていない項目があります。赤い枠の項目をご確認ください。'; bad[0].focus(); }
    else { msg.textContent = 'サンプルサイトのため、送信はされません。'; }
  });

  if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } }); }, { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.sec-head, .problems li, .reasons article, .case, .case-row, .flow li, .svc, .voices figure').forEach(function (el) { el.classList.add('rv'); io.observe(el); });
  }
})();
