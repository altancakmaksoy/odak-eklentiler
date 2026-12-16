<?php
/* Tek sayfalık ilan kataloğu (A4). Tarayıcının "PDF olarak kaydet" özelliğiyle indirilir. */
if ( ! defined( 'ABSPATH' ) && ! defined( 'ODAK_TEST' ) ) { exit; }

function odak_katalog_html( $d ) {
	$e = function ( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); };
	ob_start(); ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?php echo $e( $d['baslik'] ); ?> | Katalog</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,400..900&family=Manrope:wght@400;600&display=swap">
<style>
@page{size:A4;margin:0}
*{box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{margin:0;background:#E9EBF1;font-family:"Manrope","Segoe UI",Arial,sans-serif;color:#070C2B}
.bar{max-width:210mm;margin:16px auto;display:flex;gap:12px;align-items:center;justify-content:space-between;padding:0 4px;font-size:14px}
.bar button{background:#060B29;color:#fff;border:0;padding:12px 22px;font:600 13px "Manrope",Arial,sans-serif;letter-spacing:.12em;text-transform:uppercase;cursor:pointer}
.sayfa{width:210mm;height:297mm;margin:0 auto 24px;background:#fff;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 10px 40px rgba(6,11,41,.18)}
.ust{background:#060B29;color:#fff;height:30mm;padding:0 12mm;display:flex;align-items:center;justify-content:space-between;flex:none}
.ust img{height:24mm;width:auto;display:block}
.ust .marka{font-family:"Bodoni Moda",serif;font-size:20pt;letter-spacing:.1em}
.ust .no{text-align:right;font-size:8pt;letter-spacing:.2em;text-transform:uppercase;color:#AEB4D0}
.ust .no b{display:block;font-family:"Bodoni Moda",serif;font-weight:700;font-variation-settings:"opsz" 8;font-size:17pt;letter-spacing:.02em;color:#fff}
.kapak{height:90mm;flex:none;background:#0B1238 linear-gradient(140deg,#060B29,#141D52) center/cover no-repeat;position:relative}
.kapak span{position:absolute;left:12mm;bottom:8mm;background:#060B29;color:#fff;font-size:7.5pt;letter-spacing:.2em;text-transform:uppercase;font-weight:600;padding:2.4mm 4mm}
.govde{flex:1;min-height:0;overflow:hidden;padding:8mm 12mm 7mm;display:flex;flex-direction:column;gap:4.5mm}
.bas{display:flex;justify-content:space-between;align-items:flex-end;gap:10mm}
.bas .k{font-size:7.5pt;letter-spacing:.2em;text-transform:uppercase;font-weight:600;color:#7E6230;margin-bottom:2mm}
h1{font-family:"Bodoni Moda",serif;font-weight:500;font-variation-settings:"opsz" 18;font-size:21pt;line-height:1.12;margin:0}
.tl{font-family:"Manrope",Arial,sans-serif;font-size:.78em;font-weight:700}
.fiyat{font-family:"Bodoni Moda",serif;font-weight:700;font-variation-settings:"opsz" 8;font-size:21pt;white-space:nowrap;line-height:1.1}
.oz{display:grid;grid-template-columns:repeat(4,1fr);border-top:.3mm solid #D5D9E5;border-left:.3mm solid #D5D9E5}
.oz div{border-right:.3mm solid #D5D9E5;border-bottom:.3mm solid #D5D9E5;padding:2.6mm 3.2mm}
.oz span{display:block;font-size:6.3pt;letter-spacing:.16em;text-transform:uppercase;color:#565C78;font-weight:600}
.oz b{font-size:9.5pt;font-weight:600}
.ac{font-size:9pt;line-height:1.55;color:#33395A;margin:0;flex:none;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
.et{font-size:8pt;color:#565C78;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.et b{color:#070C2B}
.foto{display:grid;grid-template-columns:repeat(3,1fr);gap:3mm;flex:none;height:40mm;margin-top:auto}
.foto div{background:#0B1238 linear-gradient(140deg,#060B29,#141D52) center/cover no-repeat;height:40mm}
.bas,.oz,.et{flex:none}
h1{display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.alt{background:#060B29;color:#fff;height:26mm;flex:none;padding:0 12mm;display:flex;align-items:center;justify-content:space-between;gap:8mm}
.alt .d{display:flex;align-items:center;gap:4mm}
.alt .d i{width:15mm;height:15mm;border-radius:50%;background:#141D52 center/cover no-repeat;flex:none}
.alt small{display:block;font-size:6.5pt;letter-spacing:.2em;text-transform:uppercase;color:#B9975B;font-weight:600}
.alt b{font-family:"Bodoni Moda",serif;font-weight:600;font-variation-settings:"opsz" 8;font-size:13pt}
.alt p{margin:0;font-size:8.5pt;color:#AEB4D0;text-align:right;line-height:1.5}
.alt p strong{color:#fff;font-weight:600}
@media print{body{background:#fff}.bar{display:none}.sayfa{margin:0;box-shadow:none}}
@media screen and (max-width:820px){.sayfa{zoom:.45}.bar{flex-direction:column;align-items:stretch}}
</style>
</head>
<body>
<div class="bar"><span>Kataloğu indirmek için: <b>Yazdır</b> → hedef olarak <b>PDF olarak kaydet</b>.</span><button type="button" onclick="window.print()">Yazdır / PDF kaydet</button></div>
<div class="sayfa">
	<div class="ust">
		<?php echo $d['logo'] ? '<img src="' . $e( $d['logo'] ) . '" alt="Odak Emlak Danışmanlık">' : '<span class="marka">ODAK</span>'; ?>
		<div class="no">İlan no<b><?php echo $e( $d['no'] ); ?></b></div>
	</div>
	<div class="kapak"<?php echo $d['gorseller'] ? ' style="background-image:url(\'' . $e( $d['gorseller'][0] ) . '\')"' : ''; ?>><?php echo $d['islem'] ? '<span>' . $e( $d['islem'] ) . '</span>' : ''; ?></div>
	<div class="govde">
		<div class="bas"><div><div class="k"><?php echo $e( $d['konum'] ); ?></div><h1><?php echo $e( $d['baslik'] ); ?></h1></div><div class="fiyat"><?php echo str_replace( ' ₺', '&nbsp;<span class="tl">₺</span>', $e( $d['fiyat'] ) ); ?></div></div>
		<?php if ( $d['ozet'] ) : ?><div class="oz"><?php foreach ( array_slice( $d['ozet'], 0, 8, true ) as $l => $v ) { echo '<div><span>' . $e( $l ) . '</span><b>' . $e( $v ) . '</b></div>'; } ?></div><?php endif; ?>
		<?php if ( $d['aciklama'] ) : ?><p class="ac"><?php echo $e( $d['aciklama'] ); ?></p><?php endif; ?>
		<?php if ( $d['etiketler'] ) : ?><p class="et"><b>Öne çıkanlar:</b> <?php echo $e( implode( ' · ', $d['etiketler'] ) ); ?></p><?php endif; ?>
		<?php $kucuk = array_slice( $d['gorseller'], 1, 3 ); if ( $kucuk ) : ?><div class="foto"><?php foreach ( $kucuk as $g ) { echo '<div style="background-image:url(\'' . $e( $g ) . '\')"></div>'; } ?></div><?php endif; ?>
	</div>
	<div class="alt">
		<div class="d"><?php if ( $d['danisman'] ) : ?><?php echo $d['danisman_foto'] ? '<i style="background-image:url(\'' . $e( $d['danisman_foto'] ) . '\')"></i>' : ''; ?><div><small><?php echo $e( $d['unvan'] ? $d['unvan'] : 'Danışman' ); ?></small><b><?php echo $e( $d['danisman'] ); ?></b></div><?php endif; ?></div>
		<p><?php foreach ( array_filter( array( $d['telefon'], $d['eposta'] ) ) as $s ) { echo '<strong>' . $e( $s ) . '</strong><br>'; } echo $e( $d['site'] ); ?></p>
	</div>
</div>
</body>
</html>
<?php
	return ob_get_clean();
}

if ( defined( 'ODAK_TEST' ) ) { return; }

/* Katalog açıklaması: ilan metninin sonundaki genel ofis notu ("Tüm ilanlarımız günceldir..." ile başlayan bölüm) alınmaz. */
function odak_katalog_metni( $icerik ) {
	$m = preg_replace( '#<(br|/p|/div|/li)[^>]*>#i', "\n", (string) $icerik );
	$m = html_entity_decode( wp_strip_all_tags( $m ), ENT_QUOTES, 'UTF-8' );
	$m = str_replace( "\xc2\xa0", ' ', $m );
	$kes = apply_filters( 'odak_katalog_kes', array( '---', 'TÜM İLANLARIMIZ', 'TÜM ILANLARIMIZ', 'Tüm ilanlarımız', 'tüm ilanlarımız', 'GAYRİMENKULLERİNİZİN', 'Taşınmaz Ticareti Yetki Belge' ) );
	$en = mb_strlen( $m );
	foreach ( $kes as $isaret ) {
		$p = mb_stripos( $m, $isaret );
		if ( false !== $p && $p < $en ) { $en = $p; }
	}
	$m = mb_substr( $m, 0, $en );
	$m = preg_replace( '/[\s\*]+$/u', '', $m );
	return trim( preg_replace( '/\s+/u', ' ', $m ) );
}
function odak_katalog_url( $id ) { return add_query_arg( 'katalog', '1', get_permalink( $id ) ); }

add_action( 'template_redirect', function () {
	if ( ! is_singular( 'ilan' ) || ! isset( $_GET['katalog'] ) ) { return; }
	$id = get_queried_object_id();
	$m  = function ( $k ) use ( $id ) { return get_post_meta( $id, $k, true ); };
	$gor = array();
	// Katalogda filigransız kopya kullanılır; damgasız dosyalar yalnızca oturum açmış kullanıcıya verilir.
	foreach ( odak_gorseller( $id ) as $g ) {
		$u = function_exists( 'odak_fk_temiz_url' ) ? odak_fk_temiz_url( $g, 1600 ) : wp_get_attachment_image_url( $g, 'large' );
		if ( $u ) { $gor[] = $u; }
	}
	$ozet = odak_ozet( $id );
	unset( $ozet['İlan no'], $ozet['Konum'] );
	$et = array();
	foreach ( array( 'manzara', 'konut_tipi', 'cephe', 'ic', 'dis', 'ulasim' ) as $k ) { $et = array_merge( $et, array_filter( (array) $m( $k ) ) ); }
	$did  = (int) $m( 'danisman_id' );
	$logo = get_template_directory() . '/assets/logo.png';
	nocache_headers();
	echo odak_katalog_html( array(
		'baslik' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ), 'no' => $m( 'ilan_no' ), 'islem' => $m( 'islem' ), 'fiyat' => odak_fiyat( $id ),
		'konum' => implode( ' · ', array_filter( array( $m( 'bolge' ), $m( 'mahalle' ), $m( 'ilce' ) ) ) ),
		'ozet' => $ozet, 'aciklama' => odak_katalog_metni( get_post_field( 'post_content', $id ) ), 'etiketler' => array_slice( $et, 0, 14 ),
		'gorseller' => $gor, 'logo' => file_exists( $logo ) ? get_template_directory_uri() . '/assets/logo.png' : '',
		'danisman' => $did ? html_entity_decode( get_the_title( $did ), ENT_QUOTES, 'UTF-8' ) : '', 'unvan' => $did ? get_post_meta( $did, 'unvan', true ) : '',
		'telefon' => $did ? get_post_meta( $did, 'telefon', true ) : '', 'eposta' => $did ? get_post_meta( $did, 'eposta', true ) : '',
		'danisman_foto' => ( $did && has_post_thumbnail( $did ) ) ? get_the_post_thumbnail_url( $did, 'thumbnail' ) : '',
		'site' => preg_replace( '#^https?://#', '', untrailingslashit( home_url() ) ),
	) );
	exit;
} );
/* Yönetim panelinde katalog bağlantıları */
add_filter( 'post_row_actions', function ( $a, $post ) {
	if ( 'ilan' === $post->post_type && 'publish' === $post->post_status ) { $a['katalog'] = '<a href="' . esc_url( odak_katalog_url( $post->ID ) ) . '" target="_blank">Katalog</a>'; }
	return $a;
}, 10, 2 );
add_action( 'post_submitbox_misc_actions', function ( $post ) {
	if ( 'ilan' === $post->post_type && 'publish' === $post->post_status ) { echo '<div class="misc-pub-section"><a class="button" href="' . esc_url( odak_katalog_url( $post->ID ) ) . '" target="_blank">Kataloğu aç (PDF)</a></div>'; }
} );
