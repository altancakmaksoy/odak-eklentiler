jQuery(function ($) {
  // İl / ilçe / mahalle
  var A = (window.ODAK && ODAK.adres) || {}, box = $('.odak-adres'), il = $('#odak_il'), ilce = $('#odak_ilce'), mah = $('#odak_mahalle');
  function doldur(sel, list, val) {
    sel.empty().append($('<option>').val('').text('Seçiniz'));
    $.each(list, function (i, v) { sel.append($('<option>').val(v).text(v)); });
    if (val && $.inArray(val, list) > -1) { sel.val(val); }
  }
  function ilceler() { doldur(ilce, Object.keys(A[il.val()] || {}), box.data('ilce')); mahalleler(); }
  function mahalleler() { doldur(mah, (A[il.val()] || {})[ilce.val()] || [], box.data('mahalle')); }
  if (box.length) { doldur(il, Object.keys(A), box.data('il')); ilceler(); il.on('change', ilceler); ilce.on('change', mahalleler); }

  // Harita ve pin
  if (window.L && $('#odak_harita').length) {
    var lat = parseFloat($('#odak_lat').val()), lng = parseFloat($('#odak_lng').val()), var_ = !isNaN(lat) && !isNaN(lng);
    var map = L.map('odak_harita').setView(var_ ? [lat, lng] : [40.9797, 29.0256], var_ ? 16 : 14), pin = null;
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(map);
    function koy(ll) {
      if (!pin) { pin = L.marker(ll, { draggable: true, icon: L.divIcon({ className: '', html: '<span class="odak-pin"></span>', iconSize: [26, 26], iconAnchor: [13, 30] }) }).addTo(map); pin.on('dragend', function () { yaz(pin.getLatLng()); }); } else { pin.setLatLng(ll); }
      yaz(ll);
    }
    function yaz(ll) { $('#odak_lat').val(ll.lat.toFixed(6)); $('#odak_lng').val(ll.lng.toFixed(6)); }
    if (var_) { koy(L.latLng(lat, lng)); }
    map.on('click', function (e) { koy(e.latlng); });
    $('#odak_pin_sil').on('click', function () { if (pin) { map.removeLayer(pin); pin = null; } $('#odak_lat,#odak_lng').val(''); });
    setTimeout(function () { map.invalidateSize(); }, 400);
    mah.on('change', function () {
      if (!mah.val()) { return; }
      var yer = ilce.val() + ', ' + il.val();
      function ara(q) { return $.getJSON('https://nominatim.openstreetmap.org/search', { format: 'json', limit: 1, countrycodes: 'tr', 'accept-language': 'tr', q: q }); }
      ara(mah.val() + ' Mahallesi, ' + yer).then(function (j) { return j && j[0] ? j : ara(mah.val() + ', ' + yer); }).then(function (j) {
        if (!j || !j[0]) { return; }
        var b = j[0].boundingbox.map(Number);
        map.fitBounds([[b[0], b[2]], [b[1], b[3]]], { maxZoom: 16, padding: [20, 20] });
        if (!pin) { koy(L.latLng(+j[0].lat, +j[0].lon)); }
      });
    });
  }

  // Fotoğraf galerisi
  var liste = $('#odak_galeri_liste'), alan = $('#odak_galeri'), cerceve;
  function esitle() { alan.val(liste.children().map(function () { return $(this).data('id'); }).get().join(',')); }
  $('#odak_galeri_sec').on('click', function () {
    if (!cerceve) {
      cerceve = wp.media({ title: 'Fotoğrafları seçin', button: { text: 'İlana ekle' }, library: { type: 'image' }, multiple: true });
      cerceve.on('select', function () {
        cerceve.state().get('selection').each(function (a) {
          var j = a.toJSON(), src = (j.sizes && j.sizes.thumbnail ? j.sizes.thumbnail.url : j.url);
          if (!liste.children('[data-id="' + j.id + '"]').length) {
            liste.append($('<span>').attr('data-id', j.id).append($('<img>').attr('src', src)).append('<button type="button" aria-label="Fotoğrafı kaldır">×</button>'));
          }
        });
        esitle();
      });
    }
    cerceve.open();
  });
  liste.on('click', 'button', function () { $(this).parent().remove(); esitle(); });
  if (liste.sortable) { liste.sortable({ update: esitle }); }
});
