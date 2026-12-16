<?php
/**
 * Plugin Name: Odak İlan Düzeni
 * Description: İlan sayfasını sahibinden düzenine getirir: solda galeri, sağda fiyat ve özellikler, tam ekran fotoğraf görüntüleyici, küçük resim okları. Kapatılınca sayfa temanın eski düzenine döner.
 * Version: 1.6.0
 * Author: Odak Emlak Danışmanlık
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* İlan sayfalarında Jetpack "İlgili" bölümünü kapat (altta "Benzer ilanlar" zaten var). */
add_filter(
	'jetpack_relatedposts_filter_enabled_for_request',
	function ( $enabled ) {
		return is_singular( 'ilan' ) ? false : $enabled;
	}
);

/* Fotoğraf ek sayfaları (ör. /dsc00206/) içeriksiz sayfalardır: ait olduğu ilana/yazıya, yoksa dosyanın kendisine 301 yönlendir. */
add_action(
	'template_redirect',
	function () {
		if ( ! is_attachment() ) {
			return;
		}
		$id     = get_queried_object_id();
		$parent = (int) wp_get_post_parent_id( $id );
		$hedef  = ( $parent && 'publish' === get_post_status( $parent ) ) ? get_permalink( $parent ) : wp_get_attachment_url( $id );
		if ( $hedef ) {
			wp_safe_redirect( $hedef, 301 );
			exit;
		}
	},
	1
);

/* Besleme (feed) adresleri Google'da listelenmesin. */
add_action(
	'template_redirect',
	function () {
		if ( is_feed() && ! headers_sent() ) {
			header( 'X-Robots-Tag: noindex, follow', true );
		}
	},
	1
);

/* Fotoğraf ekleri için besleme bağlantısı üretme. */
add_filter(
	'post_comments_feed_link',
	function ( $url ) {
		return ( is_attachment() ) ? '' : $url;
	}
);

/* Portföy sayfası: başlık ve boşluklar küçültülür, ilanlar ilk ekranda görünür. */
add_action(
	'wp_head',
	function () {
		if ( ! is_post_type_archive( 'ilan' ) ) {
			return;
		}
		echo '<style id="odak-portfoy-css">'
			. 'body.post-type-archive-ilan main>.sec:first-child{padding-top:36px!important;padding-bottom:64px!important}'
			. 'body.post-type-archive-ilan main>.sec:first-child .sec-head{margin-bottom:18px!important}'
			. 'body.post-type-archive-ilan main>.sec:first-child .sec-head .eyebrow{margin-bottom:6px!important}'
			. 'body.post-type-archive-ilan main>.sec:first-child .sec-head h1{font-size:clamp(28px,3vw,40px)!important;line-height:1.15!important}'
			. 'body.post-type-archive-ilan form.filter{padding:14px 16px!important;margin-bottom:14px!important}'
			. 'body.post-type-archive-ilan p.note{margin-bottom:14px!important}'
			. '@media (max-width:700px){body.post-type-archive-ilan main>.sec:first-child{padding-top:24px!important}}'
			. '</style>';
	}
);

/* Portföy sayfası başlığı: kelimelerin ilk harfi büyük. */
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || ! ( is_post_type_archive( 'ilan' ) || is_page( 'portfoy' ) ) ) {
			return;
		}
		ob_start(
			function ( $html ) {
				return str_replace( '>Satılık ve kiralık daireler<', '>Satılık ve Kiralık Daireler<', $html );
			}
		);
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! is_singular( 'ilan' ) ) {
			return;
		}
		?>
<style id="odak-ilan-duzen-css">
/* Düzen hazırlanırken eski yerleşimin bir an görünmesini engelle (JS çalışmazsa 1,2 sn sonra yine görünür). */
.ilan-sec:not(.duzen) .gallery,.ilan-sec:not(.duzen) .detail{opacity:0;animation:odakGoster 0s 1.2s forwards}
@keyframes odakGoster{to{opacity:1}}
#jp-relatedposts{display:none!important}
.ilan-sec .detail{align-items:start!important}
/* Açıklama kutusu: danışman kartıyla aynı ince çerçeve ve beyaz zemin */
.ilan-sec .detail-main>.stack:first-child{background:#fff;border:1px solid rgb(213,217,229);padding:26px}
.ilan-sec .detail-main>.stack:first-child>h2{text-align:center}
/* Özellik kutucukları beyaz zeminli */
.ilan-sec ul.chips li{background:#fff!important}

/* Üst bölüm: solda galeri, sağda fiyat + özellikler */
.ilan-sec .ust{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:28px;align-items:start;margin-bottom:28px}
.ilan-sec.duzen .detail-head .price{display:none}
.ilan-sec .ust>*{min-width:0;max-width:100%}

.ilan-sec .ust .gallery{margin:0;min-width:0}
.ilan-sec .ust .gallery .main{position:relative;display:block;aspect-ratio:3/2;height:auto;max-height:none;width:100%;background:var(--deep,#060a26);cursor:zoom-in;overflow:hidden}
.ilan-sec .ust .gallery .main img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain}
/* Parmakla kaydırma dikeyde sayfayı kaydırmayı engellemesin */
.ilan-sec .ust .gallery .main{touch-action:pan-y}
.ilan-sec .sayac{position:absolute;right:12px;bottom:12px;background:rgba(6,10,38,.75);color:#fff;font-size:13px;letter-spacing:.04em;padding:5px 10px;pointer-events:none}
.ilan-sec .buyut{position:absolute;left:12px;bottom:12px;background:rgba(6,10,38,.75);color:#fff;font-size:12px;letter-spacing:.06em;text-transform:uppercase;padding:6px 10px;pointer-events:none}

/* Küçük resim şeridi ve okları */
.ilan-sec .seritler{display:flex;align-items:stretch;gap:8px;margin-top:8px}
.ilan-sec .seritler .thumbs{flex:1;min-width:0;margin:0;padding:0;display:grid!important;grid-template-columns:none!important;grid-template-rows:repeat(2,auto);grid-auto-flow:column;grid-auto-columns:calc((var(--tw,520px) - 16px)/3);gap:8px;overflow-x:auto;scrollbar-width:none;scroll-behavior:smooth}
.ilan-sec .seritler .thumbs::-webkit-scrollbar{display:none}
.ilan-sec .seritler .thumbs button{flex:none;width:100%;margin:0}
.ilan-sec .seritler .thumbs .ph{aspect-ratio:3/2;display:block}
.ilan-sec .ok{flex:0 0 34px;border:1px solid #d9dbe3;background:#fff;color:var(--deep,#060a26);font-size:22px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center}
.ilan-sec .ok:hover{background:var(--deep,#060a26);color:#fff;border-color:var(--deep,#060a26)}

/* Sağ sütun: fiyat ve özellik listesi */
.ilan-sec .ozet{border:1px solid #d9dbe3;background:#fff}
.ilan-sec .ozet .fiyat{background:var(--deep,#060a26);color:#fff;padding:10px 20px;display:flex;align-items:baseline;justify-content:space-between;gap:12px}
.ilan-sec .ozet .fiyat small{font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--gold,#c8a96a)}
.ilan-sec .ozet .fiyat strong{font-size:26px;font-weight:500;line-height:1.1;white-space:nowrap}
.ilan-sec .ozet ul.specs{display:block!important;grid-template-columns:none!important;border:0!important;margin:0!important;padding:0!important;gap:0!important;background:none!important}
.ilan-sec .ozet ul.specs li{display:flex!important;flex-direction:row!important;flex-wrap:nowrap!important;justify-content:space-between;align-items:baseline;gap:16px;padding:6px 20px!important;border:0!important;border-bottom:1px solid #eceef3!important;min-height:0!important;background:none!important}
.ilan-sec .ozet ul.specs li:nth-child(even){background:#f6f7fa!important}
.ilan-sec .ozet ul.specs li:last-child{border-bottom:0!important}
.ilan-sec .ozet ul.specs li span{font-size:13px!important;letter-spacing:0!important;text-transform:none!important;color:#5b6070!important;margin:0!important;display:inline!important;flex:0 0 auto}
.ilan-sec .ozet ul.specs li b{font-size:14px!important;font-weight:600!important;text-align:right;margin:0!important;display:inline!important;flex:1 1 auto}
.ilan-sec .ozet ul.specs li:first-child b{color:#b3261e!important}

@media (max-width:980px){
	.ilan-sec .ust{grid-template-columns:minmax(0,1fr);gap:20px}
	.ilan-sec .ozet .fiyat strong{font-size:26px}
}
@media (max-width:600px){
	.ilan-sec .ok{display:none}
	.ilan-sec .seritler .thumbs{grid-auto-columns:calc((var(--tw,300px) - 8px)/2)}
}

/* Tam ekran fotoğraf görüntüleyici */
.odak-lb{position:fixed;inset:0;z-index:99999;background:rgba(4,6,20,.96);display:none;align-items:center;justify-content:center}
.odak-lb.acik{display:flex}
.odak-lb img{max-width:calc(100vw - 160px);max-height:calc(100vh - 110px);object-fit:contain;user-select:none}
.odak-lb button{position:absolute;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center}
.odak-lb button:hover{background:rgba(255,255,255,.2)}
.odak-lb .lb-geri,.odak-lb .lb-ileri{top:50%;transform:translateY(-50%);width:56px;height:80px;font-size:34px}
.odak-lb .lb-geri{left:24px}.odak-lb .lb-ileri{right:24px}
.odak-lb .lb-kapat{top:20px;right:24px;width:46px;height:46px;font-size:26px}
.odak-lb .lb-sayac{position:absolute;top:30px;left:50%;transform:translateX(-50%);color:#fff;font-size:14px;letter-spacing:.08em}
@media (max-width:700px){
	.odak-lb img{max-width:100vw;max-height:calc(100vh - 140px)}
	.odak-lb .lb-geri,.odak-lb .lb-ileri{top:auto;bottom:24px;transform:none;width:64px;height:52px}
	.odak-lb .lb-geri{left:calc(50% - 72px)}.odak-lb .lb-ileri{right:calc(50% - 72px)}
	.odak-lb .lb-kapat{top:14px;right:14px}
}
body.lb-acik{overflow:hidden}
</style>
		<?php
	}
);

add_action(
	'wp_footer',
	function () {
		if ( ! is_singular( 'ilan' ) ) {
			return;
		}
		?>
<script id="odak-ilan-duzen-js">
(function () {
	var sec = document.querySelector('.ilan-sec');
	if (!sec) return;
	try {
		var wrap = sec.querySelector('.wrap');
		var gallery = wrap.querySelector('.gallery');
		var main = gallery && gallery.querySelector('.main');
		var thumbs = gallery && gallery.querySelector('.thumbs');
		var specs = wrap.querySelector('.detail ul.specs');
		var priceEl = wrap.querySelector('.detail-head .price');
		var rel = document.getElementById('jp-relatedposts');
		if (rel) rel.remove();
		if (!gallery || !main) { sec.classList.add('duzen'); return; }

		/* 1) Üst bölüm: galeri solda, özet sağda */
		var ust = document.createElement('div');
		ust.className = 'ust';
		gallery.parentNode.insertBefore(ust, gallery);
		ust.appendChild(gallery);

		var ozet = document.createElement('div');
		ozet.className = 'ozet';
		if (priceEl) {
			var f = document.createElement('div');
			f.className = 'fiyat';
			f.innerHTML = '<small>Fiyat</small><strong></strong>';
			f.querySelector('strong').innerHTML = priceEl.innerHTML;
			ozet.appendChild(f);
		}
		if (specs) ozet.appendChild(specs);

		ust.appendChild(ozet);

		/* m² (Brüt) ve m² (Net) tek satırda */
		if (specs) {
			var lis = Array.prototype.slice.call(specs.querySelectorAll('li'));
			var bul = function (t) { return lis.filter(function (li) { var sp = li.querySelector('span'); return sp && sp.textContent.trim().toLowerCase() === t; })[0]; };
			var brut = bul('m² (brüt)'), net = bul('m² (net)');
			if (brut && net) {
				brut.querySelector('span').textContent = 'm² (Brüt / Net)';
				var bb = brut.querySelector('b'), nb = net.querySelector('b');
				if (bb && nb) bb.textContent = bb.textContent.trim().replace(/\s*m²$/, '') + ' / ' + nb.textContent.trim();
				net.remove();
			}
		}

		/* 2) Fotoğraf listesi */
		var btns = thumbs ? Array.prototype.slice.call(thumbs.querySelectorAll('button')) : [];
		var anaImg = main.querySelector('img');
		var fotolar = btns.map(function (b) {
			var im = b.querySelector('img');
			return b.getAttribute('data-full') || (im && (im.getAttribute('data-orig-file') || im.currentSrc || im.src));
		});
		if (!fotolar.length && anaImg) fotolar = [anaImg.getAttribute('data-orig-file') || anaImg.src];
		var alt = anaImg ? anaImg.getAttribute('alt') || '' : '';

		function aktif() {
			for (var i = 0; i < btns.length; i++) if (btns[i].classList.contains('on')) return i;
			return 0;
		}
		function sec_(i) {
			if (!btns.length) return;
			i = (i + btns.length) % btns.length;
			btns[i].click();
			var b = btns[i];
			thumbs.scrollLeft = b.offsetLeft - thumbs.clientWidth / 2 + b.clientWidth / 2;
			sayacYaz();
		}

		/* Ana fotoğraf üstünde sayaç ve büyütme ipucu */
		var sayac = document.createElement('span');
		sayac.className = 'sayac';
		var buyut = document.createElement('span');
		buyut.className = 'buyut';
		buyut.textContent = 'Büyütmek için tıklayın';
		main.appendChild(sayac);
		main.appendChild(buyut);
		function sayacYaz() {
			if (fotolar.length) sayac.textContent = (aktif() + 1) + ' / ' + fotolar.length;
		}
		btns.forEach(function (b) { b.addEventListener('click', function () { setTimeout(sayacYaz, 0); }); });
		sayacYaz();

		/* Telefonda ana fotoğrafı parmakla kaydırarak gezinme. */
		if (btns.length > 1) {
			var dx0 = null, dy0 = null, kaydi = false;
			main.addEventListener('touchstart', function (e) {
				if (e.touches.length !== 1) { dx0 = null; return; }
				dx0 = e.touches[0].clientX; dy0 = e.touches[0].clientY; kaydi = false;
			}, { passive: true });
			main.addEventListener('touchmove', function (e) {
				if (dx0 === null) return;
				var dx = e.touches[0].clientX - dx0, dy = e.touches[0].clientY - dy0;
				if (Math.abs(dx) > 12 && Math.abs(dx) > Math.abs(dy)) kaydi = true;
			}, { passive: true });
			main.addEventListener('touchend', function (e) {
				if (dx0 === null) return;
				var dx = e.changedTouches[0].clientX - dx0;
				dx0 = null;
				if (Math.abs(dx) > 45) { kaydi = true; sec_(aktif() + (dx < 0 ? 1 : -1)); }
			}, { passive: true });
			/* Kaydırma hareketi tam ekranı açmasın. */
			main.addEventListener('click', function (e) {
				if (kaydi) { kaydi = false; e.stopImmediatePropagation(); e.preventDefault(); }
			}, true);
		}

		/* 3) Küçük resim şeridinin iki yanına oklar */
		if (thumbs && btns.length > 1) {
			var serit = document.createElement('div');
			serit.className = 'seritler';
			thumbs.parentNode.insertBefore(serit, thumbs);
			var geri = document.createElement('button');
			geri.type = 'button'; geri.className = 'ok'; geri.setAttribute('aria-label', 'Önceki fotoğraf'); geri.innerHTML = '&#8249;';
			var ileri = document.createElement('button');
			ileri.type = 'button'; ileri.className = 'ok'; ileri.setAttribute('aria-label', 'Sonraki fotoğraf'); ileri.innerHTML = '&#8250;';
			serit.appendChild(geri); serit.appendChild(thumbs); serit.appendChild(ileri);
			var olc = function () { thumbs.style.setProperty('--tw', thumbs.clientWidth + 'px'); };
			olc();
			window.addEventListener('resize', olc);
			geri.addEventListener('click', function () { sec_(aktif() - 1); });
			ileri.addEventListener('click', function () { sec_(aktif() + 1); });
		}

		/* 4) Tam ekran görüntüleyici */
		var lb = document.createElement('div');
		lb.className = 'odak-lb';
		lb.setAttribute('role', 'dialog');
		lb.setAttribute('aria-modal', 'true');
		lb.innerHTML = '<span class="lb-sayac"></span><img alt=""><button type="button" class="lb-geri" aria-label="Önceki fotoğraf">&#8249;</button><button type="button" class="lb-ileri" aria-label="Sonraki fotoğraf">&#8250;</button><button type="button" class="lb-kapat" aria-label="Kapat">&#215;</button>';
		document.body.appendChild(lb);
		var lbImg = lb.querySelector('img');
		var lbSayac = lb.querySelector('.lb-sayac');
		var n = 0;
		function goster(i) {
			n = (i + fotolar.length) % fotolar.length;
			lbImg.src = fotolar[n];
			lbImg.alt = alt + ' fotoğraf ' + (n + 1);
			lbSayac.textContent = (n + 1) + ' / ' + fotolar.length;
			[n + 1, n - 1].forEach(function (k) { var p = new Image(); p.src = fotolar[(k + fotolar.length) % fotolar.length]; });
		}
		function ac() {
			goster(aktif());
			lb.classList.add('acik');
			document.body.classList.add('lb-acik');
		}
		function kapat() {
			lb.classList.remove('acik');
			document.body.classList.remove('lb-acik');
			if (btns.length && aktif() !== n) sec_(n);
		}
		main.addEventListener('click', ac);
		lb.querySelector('.lb-geri').addEventListener('click', function (e) { e.stopPropagation(); goster(n - 1); });
		lb.querySelector('.lb-ileri').addEventListener('click', function (e) { e.stopPropagation(); goster(n + 1); });
		lb.querySelector('.lb-kapat').addEventListener('click', kapat);
		lb.addEventListener('click', function (e) { if (e.target === lb) kapat(); });
		document.addEventListener('keydown', function (e) {
			if (!lb.classList.contains('acik')) return;
			if (e.key === 'ArrowLeft') goster(n - 1);
			else if (e.key === 'ArrowRight') goster(n + 1);
			else if (e.key === 'Escape') kapat();
		});
		var x0 = null;
		lb.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		lb.addEventListener('touchend', function (e) {
			if (x0 === null) return;
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 40) goster(dx < 0 ? n + 1 : n - 1, dx < 0 ? 1 : -1);
			x0 = null;
		});
	} catch (err) {
		if (window.console) console.error('Odak ilan düzeni:', err);
	}
	sec.classList.add('duzen');
})();
</script>
		<?php
	},
	5
);
