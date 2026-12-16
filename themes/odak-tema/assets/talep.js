(function () {
  var f = document.querySelector('.talep-form:not(.cikis-form)');
  if (!f) { return; }
  f.classList.add('js');
  var adimlar = f.querySelectorAll('.adim'), cizgi = f.querySelectorAll('.talep-adimlar li'),
      giris = document.querySelector('[data-adim-1]'), hata = f.querySelector('.talep-hata'), simdi = 1;

  function goster(n, kaydir) {
    simdi = n;
    adimlar.forEach(function (a) { a.hidden = +a.dataset.adim !== n; });
    cizgi.forEach(function (l, i) { l.classList.toggle('on', i === n - 1); l.classList.toggle('bitti', i < n - 1); });
    if (giris) { giris.hidden = n !== 1; }
    hata.hidden = true;
    if (kaydir) {
      var kutu = document.getElementById('talep'), ust = document.querySelector('.hdr'),
          y = kutu.getBoundingClientRect().top + window.pageYOffset - (ust ? ust.offsetHeight : 0) - 16;
      window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
      var ilk = f.querySelector('.adim[data-adim="' + n + '"] legend');
      if (ilk) { ilk.setAttribute('tabindex', '-1'); ilk.focus({ preventScroll: true }); }
    }
  }

  function kontrol(n) {
    var a = f.querySelector('.adim[data-adim="' + n + '"]'), mesaj = '', ilk = null;
    a.querySelectorAll('[required]').forEach(function (el) {
      var bos = el.type === 'checkbox' ? !el.checked : !el.value.trim(), yanlis = false;
      if (!bos && el.name === 'tel') { yanlis = el.value.replace(/\D/g, '').length < 10; }
      if (!bos && el.type === 'email') { yanlis = !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim()); }
      var kotu = bos || yanlis;
      (el.closest('.alan') || el).classList.toggle('eksik', kotu);
      if (kotu && !ilk) {
        ilk = el;
        mesaj = el.name === 'kvkk' ? 'Devam etmek için KVKK Aydınlatma Metni onay kutusunu işaretleyin.'
          : el.name === 'tel' && !bos ? 'Telefon numaranızı alan koduyla birlikte yazın.'
          : el.type === 'email' && !bos ? 'E-posta adresinizi kontrol edin.'
          : 'Yıldızlı alanları doldurun.';
      }
    });
    if (ilk) { hata.textContent = mesaj; hata.hidden = false; ilk.focus(); return false; }
    hata.hidden = true; return true;
  }

  f.addEventListener('click', function (e) {
    if (e.target.closest('[data-ileri]')) { if (kontrol(simdi)) { goster(simdi + 1, true); } }
    if (e.target.closest('[data-geri]')) { goster(simdi - 1, true); }
  });
  f.addEventListener('input', function (e) {
    var a = e.target.closest('.alan'); if (a) { a.classList.remove('eksik'); }
  });

  // "Diğer" semt seçilince yazı kutusu
  var diger = f.querySelector('input[name="semt[]"][value="Diğer"]'), dk = f.querySelector('.diger');
  function d() { dk.hidden = !diger.checked; if (diger.checked) { dk.focus(); } }
  if (diger && dk) { dk.hidden = true; diger.addEventListener('change', d); }

  // Bütçe: 15000000 -> 15.000.000
  var b = f.querySelector('input[name="butce"]');
  if (b) {
    b.addEventListener('blur', function () {
      var r = b.value.replace(/[^\d]/g, '');
      if (r && /^[\d.\s]*(tl|TL)?\s*$/.test(b.value.trim())) { b.value = r.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
    });
  }

  // Enter tuşu formu erken göndermesin
  f.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.tagName === 'INPUT' && simdi < adimlar.length) {
      e.preventDefault(); if (kontrol(simdi)) { goster(simdi + 1, true); }
    }
  });

  f.addEventListener('submit', function (e) {
    for (var i = 1; i <= adimlar.length; i++) { if (!kontrol(i)) { e.preventDefault(); goster(i, false); kontrol(i); return; } }
    var g = f.querySelector('button[type="submit"]'); g.disabled = true; g.textContent = 'Gönderiliyor…';
  });

  goster(1, false);
})();
