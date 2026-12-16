<?php
/**
 * Plugin Name: Odak Site Düzeltmeleri
 * Description: Talep formundaki semt listesi ve ana sayfa ilan slaytının alt kenar çizgisi düzeltmesi.
 * Version: 1.1.0
 * Author: Odak Emlak Danışmanlık
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function odak_talep_semtleri() {
	return array( 'Moda', 'Bahariye', 'Yoğurtçu Parkı', 'Kalamış', 'Fenerbahçe', 'Göztepe', 'Erenköy', 'Suadiye' );
}

/* Ana sayfa slaytı: fotoğrafların altındaki ince açık çizgiyi kaldırır */
add_action( 'wp_head', function () {
	if ( ! is_front_page() ) return;
	echo '<style id="odak-slayt-cizgi">'
		. '.hero-slayt{overflow:hidden;background:var(--deep);isolation:isolate}'
		. '.hero-slayt a{inset:-2px;-webkit-backface-visibility:hidden;backface-visibility:hidden}'
		. '.hero-slayt a>span{bottom:-1px;padding-bottom:23px}'
		. '</style>';
}, 99 );

add_action( 'wp_footer', function () {
	if ( ! is_page( array( 'talep', 'iletisim' ) ) ) return;
	$semtler = wp_json_encode( odak_talep_semtleri(), JSON_UNESCAPED_UNICODE );
	?>
<script>
(function () {
	var SEMTLER = <?php echo $semtler; ?>;
	function uygula() {
		var hedef = null;
		document.querySelectorAll('legend, label, span, div, p').forEach(function (el) {
			if (hedef) return;
			if (el.children.length === 0 && el.textContent.trim() === 'Tercih ettiğiniz semtler') {
				var kap = el.parentElement;
				while (kap && !kap.querySelector('input[type="checkbox"]')) kap = kap.parentElement;
				hedef = kap;
			}
		});
		if (!hedef || hedef.dataset.odakSemt) return;
		var kutular = hedef.querySelectorAll('input[type="checkbox"]');
		if (!kutular.length) return;
		var ilk = kutular[0];
		var secenek = ilk.closest('label') || ilk.parentElement;
		var liste = secenek.parentElement;
		var sablon = secenek.cloneNode(true);
		Array.prototype.slice.call(liste.children).forEach(function (c) {
			if (c.querySelector && c.querySelector('input[type="checkbox"]')) c.remove();
		});
		SEMTLER.forEach(function (ad, i) {
			var yeni = sablon.cloneNode(true);
			var kutu = yeni.querySelector('input[type="checkbox"]');
			kutu.checked = false;
			kutu.value = ad;
			if (kutu.id) {
				var yeniId = kutu.id.replace(/[-_]?\d+$/, '') + '-odak-' + i;
				var lbl = yeni.querySelector('label[for="' + kutu.id + '"]');
				kutu.id = yeniId;
				if (lbl) lbl.setAttribute('for', yeniId);
				if (yeni.getAttribute && yeni.getAttribute('for')) yeni.setAttribute('for', yeniId);
			}
			var w = document.createTreeWalker(yeni, NodeFilter.SHOW_TEXT, null);
			var n, yazildi = false;
			while ((n = w.nextNode())) {
				if (n.nodeValue.trim()) {
					if (!yazildi) { n.nodeValue = n.nodeValue.replace(n.nodeValue.trim(), ad); yazildi = true; }
					else n.nodeValue = '';
				}
			}
			if (!yazildi) yeni.appendChild(document.createTextNode(ad));
			liste.appendChild(yeni);
		});
		hedef.dataset.odakSemt = '1';
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', uygula); else uygula();
})();
</script>
	<?php
}, 99 );
