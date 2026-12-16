(function () {
  var P = window.ODAK_PANEL, $ = function (s) { return document.querySelector(s); };
  document.addEventListener('submit', function (e) {
    var o = e.target.getAttribute('data-onay');
    if (o && !e.target.dataset.tamam) { e.preventDefault(); var b = e.target.querySelector('button'); if (b.dataset.sor) { e.target.dataset.tamam = 1; e.target.submit(); } else { b.dataset.sor = 1; b.textContent = 'Emin misiniz? Tekrar basın'; } }
  });
  if (!P || !$('#ilanForm')) { return; }

  // İl / ilçe / mahalle
  var A = P.adres || {}, kutu = $('.odak-adres'), il = $('#odak_il'), ilce = $('#odak_ilce'), mah = $('#odak_mahalle');
  function doldur(sel, liste, deger) {
    sel.innerHTML = '<option value="">Seçiniz</option>';
    liste.forEach(function (v) { var o = document.createElement('option'); o.value = v; o.textContent = v; sel.appendChild(o); });
    if (deger && liste.indexOf(deger) > -1) { sel.value = deger; }
  }
  function mahalleler() { doldur(mah, (A[il.value] || {})[ilce.value] || [], kutu.dataset.mahalle); }
  function ilceler() { doldur(ilce, Object.keys(A[il.value] || {}), kutu.dataset.ilce); mahalleler(); }
  doldur(il, Object.keys(A), kutu.dataset.il); ilceler();
  il.addEventListener('change', ilceler); ilce.addEventListener('change', mahalleler);

  // Harita ve pin (MapLibre + OpenFreeMap; site haritasiyla ayni lacivert stil)
  if (window.maplibregl) {
    var lat = parseFloat($('#odak_lat').value), lng = parseFloat($('#odak_lng').value), varMi = !isNaN(lat) && !isNaN(lng), pin = null;
    var yolK = function (c, renk, w0, w1, id) {
      return { id: id, type: 'line', source: 'ofm', 'source-layer': 'transportation',
        filter: ['all', ['==', ['geometry-type'], 'LineString'], ['match', ['get', 'class'], c, true, false]],
        layout: { 'line-cap': 'round', 'line-join': 'round' },
        paint: { 'line-color': renk, 'line-width': ['interpolate', ['exponential', 1.5], ['zoom'], 10, w0, 18, w1] } };
    };
    var U = ['railway', 'ferry_terminal', 'harbor'], E = ['school', 'college', 'university'], Y = ['park', 'garden', 'playground'];
    var poiF = ['any', ['match', ['get', 'class'], U, true, false], ['match', ['get', 'class'], E, true, false],
      ['match', ['get', 'class'], Y, true, false], ['all', ['==', ['get', 'class'], 'hospital'], ['==', ['get', 'subclass'], 'hospital']]];
    var poiR = ['case', ['match', ['get', 'class'], U, true, false], '#B9975B', ['match', ['get', 'class'], Y, true, false], '#5E9A7B', '#8FA0D8'];
    var stil = { version: 8, glyphs: 'https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf',
      sources: { ofm: { type: 'vector', url: 'https://tiles.openfreemap.org/planet' } },
      layers: [
        { id: 'zemin', type: 'background', paint: { 'background-color': '#0B1030' } },
        { id: 'park', type: 'fill', source: 'ofm', 'source-layer': 'park', paint: { 'fill-color': '#122058', 'fill-opacity': .85 } },
        { id: 'su', type: 'fill', source: 'ofm', 'source-layer': 'water', paint: { 'fill-color': '#040913' } },
        { id: 'su-k', type: 'line', source: 'ofm', 'source-layer': 'water', paint: { 'line-color': '#2B3A78', 'line-width': 1, 'line-opacity': .9 } },
        { id: 'bina', type: 'fill', source: 'ofm', 'source-layer': 'building', minzoom: 14, paint: { 'fill-color': '#151D4C', 'fill-opacity': ['interpolate', ['linear'], ['zoom'], 14, 0, 16, .9] } },
        yolK(['minor', 'service', 'track'], '#222C64', .4, 6, 'y1'), yolK(['tertiary', 'secondary'], '#31407F', .8, 10, 'y2'),
        yolK(['primary'], '#3F4F99', 1, 13, 'y3'), yolK(['motorway', 'trunk'], '#4D5FB0', 1.2, 16, 'y4'),
        { id: 'poi-n', type: 'circle', source: 'ofm', 'source-layer': 'poi', minzoom: 13.5, filter: poiF,
          paint: { 'circle-radius': ['interpolate', ['linear'], ['zoom'], 14, 2, 17, 3.6], 'circle-color': poiR, 'circle-stroke-color': '#0B1030', 'circle-stroke-width': 1 } },
        { id: 'poi-a', type: 'symbol', source: 'ofm', 'source-layer': 'poi', minzoom: 13.8, filter: poiF,
          layout: { 'text-field': ['get', 'name'], 'text-font': ['Noto Sans Regular'], 'text-size': ['interpolate', ['linear'], ['zoom'], 14, 9.5, 17, 11.5],
            'text-anchor': 'top', 'text-offset': [0, .55], 'text-max-width': 8, 'text-optional': true, 'text-padding': 4 },
          paint: { 'text-color': '#AAB3DA', 'text-halo-color': '#0B1030', 'text-halo-width': 1.3 } },
        { id: 'sokak-ad', type: 'symbol', source: 'ofm', 'source-layer': 'transportation_name', minzoom: 13.5, filter: ['!=', ['get', 'class'], 'ferry'],
          layout: { 'text-field': ['get', 'name'], 'text-font': ['Noto Sans Regular'], 'symbol-placement': 'line', 'text-size': ['interpolate', ['linear'], ['zoom'], 13.5, 9.5, 18, 11.5], 'text-letter-spacing': .06 },
          paint: { 'text-color': '#7E88B8', 'text-halo-color': '#0B1030', 'text-halo-width': 1.2 } },
        { id: 'yer', type: 'symbol', source: 'ofm', 'source-layer': 'place', filter: ['match', ['get', 'class'], ['suburb', 'neighbourhood', 'quarter', 'village', 'town', 'city'], true, false],
          layout: { 'text-field': ['get', 'name'], 'text-font': ['Noto Sans Bold'], 'text-size': ['interpolate', ['linear'], ['zoom'], 11, 10, 16, 14], 'text-letter-spacing': .18, 'text-transform': 'uppercase' },
          paint: { 'text-color': '#B9975B', 'text-halo-color': '#0B1030', 'text-halo-width': 1.4 } }
      ] };
    var map = new maplibregl.Map({ container: 'odak_harita', style: stil,
      center: varMi ? [lng, lat] : [29.0256, 40.9797], zoom: varMi ? 16 : 14 });
    map.addControl(new maplibregl.NavigationControl({ showCompass: false }), 'top-right');
    var igneHTML = '<svg class="odak-pin" viewBox="0 0 30 40" width="30" height="40"><path d="M15 39C15 39 28 23.5 28 14A13 13 0 1 0 2 14c0 9.5 13 25 13 25z" fill="#B9975B" stroke="#fff" stroke-width="2"/><circle cx="15" cy="14" r="5" fill="#060B29"/></svg>';
    var yaz = function (ll) { $('#odak_lat').value = (+ll.lat).toFixed(6); $('#odak_lng').value = (+ll.lng).toFixed(6); };
    var koy = function (ll) {
      if (!pin) {
        var el = document.createElement('div'); el.innerHTML = igneHTML;
        pin = new maplibregl.Marker({ element: el.firstChild, anchor: 'bottom', draggable: true }).setLngLat([ll.lng, ll.lat]).addTo(map);
        pin.on('dragend', function () { yaz(pin.getLngLat()); });
      } else { pin.setLngLat([ll.lng, ll.lat]); }
      yaz(ll);
    };
    if (varMi) { koy({ lat: lat, lng: lng }); }
    map.on('click', function (e) { koy(e.lngLat); });
    // Mahalle secilince haritayi o mahalleye yakinlastir; pin yoksa mahallenin ortasina koy
    var bellek = {};
    try { bellek = JSON.parse(localStorage.getItem('odak_mahalle_konum') || '{}'); } catch (x) {}
    function ara(q) {
      return fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=tr&accept-language=tr&q=' + encodeURIComponent(q))
        .then(function (r) { return r.json(); }).then(function (j) { return j && j[0] ? j[0] : null; });
    }
    function git(k) {
      map.fitBounds([[k.b[2], k.b[0]], [k.b[3], k.b[1]]], { maxZoom: 16, padding: 20 });
      if (!pin) { koy({ lat: k.lat, lng: k.lng }); }
    }
    mah.addEventListener('change', function () {
      if (!mah.value) { return; }
      var anahtar = [il.value, ilce.value, mah.value].join('|');
      if (bellek[anahtar]) { git(bellek[anahtar]); return; }
      var yer = ilce.value + ', ' + il.value;
      ara(mah.value + ' Mahallesi, ' + yer).then(function (r) { return r || ara(mah.value + ', ' + yer); }).then(function (r) {
        if (!r) { return; }
        var k = { lat: +r.lat, lng: +r.lon, b: r.boundingbox.map(Number) };
        bellek[anahtar] = k; try { localStorage.setItem('odak_mahalle_konum', JSON.stringify(bellek)); } catch (x) {}
        git(k);
      }).catch(function () {});
    });
    $('#odak_pin_sil').addEventListener('click', function () { if (pin) { pin.remove(); pin = null; } $('#odak_lat').value = ''; $('#odak_lng').value = ''; });
  }

  // Açıklama düzenleyici
  var ed = $('#editor');
  var secili = null, boyut = $('#edBoyut');
  function sec(img) { if (secili) { secili.classList.remove('secili'); } secili = img; if (img) { img.classList.add('secili'); } boyut.hidden = !img; }
  ed.addEventListener('click', function (e) { sec(e.target.tagName === 'IMG' ? e.target : null); });
  document.querySelectorAll('.arac button[data-k]').forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.dataset.k;
      if (secili && k.indexOf('justify') === 0) {
        secili.style.cssText = 'width:' + (secili.style.width || '50%') + ';' + (k === 'justifyLeft' ? 'float:left;margin:0 16px 10px 0' : k === 'justifyRight' ? 'float:right;margin:0 0 10px 16px' : 'display:block;margin:10px auto');
        return;
      }
      ed.focus(); document.execCommand(k, false, null);
    });
  });
  boyut.addEventListener('click', function (e) {
    var b = e.target.dataset.b; if (!b || !secili) { return; }
    if (b === 'sil') { secili.remove(); sec(null); } else { secili.style.width = b + '%'; }
  });
  $('#edFoto').addEventListener('change', function () {
    var d = this.files[0]; this.value = ''; if (!d) { return; }
    durum.textContent = 'Fotoğraf açıklamaya ekleniyor…';
    gonder(d).then(function (j) {
      var img = document.createElement('img'); img.src = j.buyuk || j.url; img.alt = ''; img.style.cssText = 'width:100%;display:block;margin:10px auto';
      ed.appendChild(img); sec(img); durum.textContent = 'Fotoğraf açıklamaya eklendi.';
    }).catch(function () { durum.textContent = 'Fotoğraf eklenemedi, tekrar deneyin.'; });
  });
  ed.addEventListener('paste', function (e) { e.preventDefault(); document.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain')); });

  // Fotoğraflar
  var fotolar = $('#fotolar'), galeri = $('#galeri'), durum = $('#fotoDurum'), kaydet = $('#kaydetBtn'), bekleyen = 0;
  function esitle() { galeri.value = Array.prototype.map.call(fotolar.children, function (f) { return f.dataset.id; }).join(','); }
  fotolar.addEventListener('click', function (e) {
    var f = e.target.closest('figure'); if (!f) { return; }
    if (e.target.classList.contains('sil')) { f.remove(); esitle(); }
    if (e.target.classList.contains('kapak')) { fotolar.insertBefore(f, fotolar.firstChild); esitle(); }
    var yon = e.target.dataset.yon;
    if (yon === '-1' && f.previousElementSibling) { fotolar.insertBefore(f, f.previousElementSibling); esitle(); }
    if (yon === '1' && f.nextElementSibling) { fotolar.insertBefore(f.nextElementSibling, f); esitle(); }
  });
  // Sürükle bırak ile sıralama
  var suruklenen = null;
  function hazirla(f) { f.draggable = true; }
  Array.prototype.forEach.call(fotolar.children, hazirla);
  fotolar.addEventListener('dragstart', function (e) { var f = e.target.closest('figure'); if (!f) { return; } suruklenen = f; f.classList.add('surukleniyor'); e.dataTransfer.effectAllowed = 'move'; try { e.dataTransfer.setData('text/plain', f.dataset.id); } catch (x) {} });
  fotolar.addEventListener('dragover', function (e) {
    if (!suruklenen) { return; } e.preventDefault();
    var f = e.target.closest('figure'); if (!f || f === suruklenen) { return; }
    var k = f.getBoundingClientRect(), sonra = (e.clientX - k.left) > k.width / 2;
    fotolar.insertBefore(suruklenen, sonra ? f.nextSibling : f);
  });
  fotolar.addEventListener('drop', function (e) { e.preventDefault(); });
  fotolar.addEventListener('dragend', function () { if (suruklenen) { suruklenen.classList.remove('surukleniyor'); suruklenen = null; esitle(); } });
  // Telefonda: fotoğrafa basılı tutun, sonra sürükleyin
  var dokunma = null;
  fotolar.addEventListener('touchstart', function (e) {
    var f = e.target.closest('figure'); if (!f || e.target.closest('button') || e.touches.length > 1) { return; }
    var t = e.touches[0];
    dokunma = { f: f, x: t.clientX, y: t.clientY, aktif: false };
    dokunma.zaman = setTimeout(function () { if (dokunma) { dokunma.aktif = true; f.classList.add('surukleniyor'); if (navigator.vibrate) { navigator.vibrate(15); } } }, 300);
  }, { passive: true });
  fotolar.addEventListener('touchmove', function (e) {
    if (!dokunma) { return; }
    var t = e.touches[0];
    if (!dokunma.aktif) {
      if (Math.abs(t.clientX - dokunma.x) > 8 || Math.abs(t.clientY - dokunma.y) > 8) { clearTimeout(dokunma.zaman); dokunma = null; }
      return;
    }
    e.preventDefault();
    var alt = document.elementFromPoint(t.clientX, t.clientY), f = alt && alt.closest('#fotolar figure');
    if (!f || f === dokunma.f) { return; }
    var k = f.getBoundingClientRect(), sonra = (t.clientX - k.left) > k.width / 2;
    fotolar.insertBefore(dokunma.f, sonra ? f.nextSibling : f);
  }, { passive: false });
  function dokunmaBitti() {
    if (!dokunma) { return; }
    clearTimeout(dokunma.zaman);
    if (dokunma.aktif) { dokunma.f.classList.remove('surukleniyor'); esitle(); }
    dokunma = null;
  }
  fotolar.addEventListener('touchend', dokunmaBitti);
  fotolar.addEventListener('touchcancel', dokunmaBitti);
  function kucult(dosya) {
    if (!window.createImageBitmap) { return Promise.resolve(dosya); }
    return createImageBitmap(dosya).then(function (bmp) {
      var o = Math.min(1, 2400 / Math.max(bmp.width, bmp.height)), c = document.createElement('canvas');
      c.width = Math.round(bmp.width * o); c.height = Math.round(bmp.height * o);
      c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height);
      return new Promise(function (r) { c.toBlob(function (b) { r(b || dosya); }, 'image/jpeg', 0.86); });
    }).catch(function () { return dosya; });
  }
  function gonder(dosya) {
    return kucult(dosya).then(function (blob) {
      var fd = new FormData(); fd.append('t', P.t); fd.append('foto', blob, dosya.name.replace(/\.[^.]+$/, '') + '.jpg');
      return fetch(P.foto, { method: 'POST', body: fd, credentials: 'same-origin' });
    }).then(function (r) { return r.json(); }).then(function (j) { if (!j.id) { throw new Error(j.hata || 'Yüklenemedi'); } return j; });
  }
  function yukle(dosya) {
    return gonder(dosya).then(function (j) {
      var f = document.createElement('figure'); f.dataset.id = j.id;
      f.innerHTML = '<img alt=""><button type="button" class="kapak">Kapak yap</button><button type="button" class="sil" aria-label="Fotoğrafı kaldır">×</button><span class="ok"><button type="button" data-yon="-1" aria-label="Öne al">‹</button><button type="button" data-yon="1" aria-label="Arkaya al">›</button></span>';
      hazirla(f);
      f.querySelector('img').src = j.url; fotolar.appendChild(f); esitle();
    });
  }
  function topluYukle(dosyalar) {
    var liste = Array.prototype.filter.call(dosyalar, function (d) { return /^image\/(jpeg|png|webp)$/.test(d.type); }), toplam = liste.length, biten = 0, hata = 0;
    if (!toplam) { if (dosyalar.length) { durum.textContent = 'Yalnızca JPG, PNG ya da WEBP fotoğraf eklenebilir.'; } return; }
    bekleyen += toplam; kaydet.disabled = true;
    var sira = Promise.resolve();
    liste.forEach(function (d) {
      sira = sira.then(function () { durum.textContent = 'Yükleniyor: ' + (biten + 1) + ' / ' + toplam; return yukle(d); })
        .catch(function () { hata++; }).then(function () { biten++; bekleyen--; });
    });
    sira.then(function () { durum.textContent = hata ? hata + ' fotoğraf yüklenemedi, tekrar deneyin.' : toplam + ' fotoğraf eklendi.'; if (!bekleyen) { kaydet.disabled = false; } });
  }
  $('#fotoSec').addEventListener('change', function () { var d = Array.prototype.slice.call(this.files); this.value = ''; topluYukle(d); });
  var birak = $('#fotoBirak'), sayac = 0;
  function dosyaMi(e) { return e.dataTransfer && Array.prototype.indexOf.call(e.dataTransfer.types || [], 'Files') > -1; }
  // Fotoğraf yanlışlıkla alanın dışına bırakılırsa tarayıcı sayfadan çıkıp fotoğrafı açmasın
  window.addEventListener('dragover', function (e) { if (dosyaMi(e)) { e.preventDefault(); } });
  window.addEventListener('drop', function (e) { if (dosyaMi(e)) { e.preventDefault(); } });
  birak.addEventListener('dragenter', function (e) { if (!dosyaMi(e)) { return; } e.preventDefault(); sayac++; birak.classList.add('uzerinde'); });
  birak.addEventListener('dragleave', function (e) { if (!dosyaMi(e)) { return; } if (--sayac <= 0) { sayac = 0; birak.classList.remove('uzerinde'); } });
  birak.addEventListener('dragover', function (e) { if (dosyaMi(e)) { e.preventDefault(); e.dataTransfer.dropEffect = 'copy'; } });
  birak.addEventListener('drop', function (e) {
    if (!dosyaMi(e)) { return; }
    e.preventDefault(); e.stopPropagation(); sayac = 0; birak.classList.remove('uzerinde');
    topluYukle(e.dataTransfer.files);
  });

  $('#ilanForm').addEventListener('submit', function () { sec(null); ed.querySelectorAll('img').forEach(function (i) { i.removeAttribute('class'); }); $('#aciklama').value = ed.innerHTML; });
})();
