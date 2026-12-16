<?php
/* Danışman paneli: sitenin içinde, kullanıcı adı ve şifreyle girilen ilan giriş arayüzü. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'ODAK_PANEL_CEREZ', 'wp-postpass_odakpanel' );

function odak_panel_url( $arg = array() ) { return add_query_arg( $arg, home_url( '/panel/' ) ); }
function odak_panel_imza( $did, $exp ) {
	return hash_hmac( 'sha256', $did . '|' . $exp . '|' . substr( (string) get_post_meta( $did, 'panel_sifre', true ), -16 ), wp_salt( 'auth' ) );
}
function odak_panel_oturum() {
	if ( empty( $_COOKIE[ ODAK_PANEL_CEREZ ] ) ) { return null; }
	$p = explode( '|', sanitize_text_field( wp_unslash( $_COOKIE[ ODAK_PANEL_CEREZ ] ) ) );
	if ( 3 !== count( $p ) ) { return null; }
	$did = (int) $p[0]; $exp = (int) $p[1];
	if ( $exp < time() || 'danisman' !== get_post_type( $did ) || 'publish' !== get_post_status( $did ) || ! get_post_meta( $did, 'panel_sifre', true ) ) { return null; }
	if ( ! hash_equals( odak_panel_imza( $did, $exp ), $p[2] ) ) { return null; }
	return array( 'id' => $did, 'ad' => html_entity_decode( get_the_title( $did ), ENT_QUOTES, 'UTF-8' ), 'jeton' => hash_hmac( 'sha256', 'form|' . $p[2], wp_salt( 'nonce' ) ) );
}
function odak_panel_cerez( $deger, $exp ) {
	setcookie( ODAK_PANEL_CEREZ, $deger, array( 'expires' => $exp, 'path' => '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
}
function odak_panel_git( $arg = array() ) { wp_safe_redirect( odak_panel_url( $arg ) ); exit; }

add_action( 'init', function () { add_rewrite_rule( '^panel/?$', 'index.php?odak_panel=1', 'top' ); }, 6 );
add_filter( 'query_vars', function ( $v ) { $v[] = 'odak_panel'; return $v; } );

/* Yönetici: danışmana panel kullanıcı adı ve şifresi verme */
add_action( 'add_meta_boxes', function () { add_meta_box( 'odak_panel_hesap', 'Panel girişi', 'odak_panel_hesap_kutusu', 'danisman', 'side', 'high' ); } );
function odak_panel_hesap_kutusu( $post ) {
	echo '<p><label for="panel_kullanici"><strong>Kullanıcı adı</strong></label><br><input type="text" id="panel_kullanici" name="panel_kullanici" value="' . esc_attr( get_post_meta( $post->ID, 'panel_kullanici', true ) ) . '" autocomplete="off" style="width:100%"></p>';
	echo '<p><label for="panel_sifre_yeni"><strong>Yeni şifre</strong></label><br><input type="text" id="panel_sifre_yeni" name="panel_sifre_yeni" value="" autocomplete="off" style="width:100%"><br><span class="description">' . ( get_post_meta( $post->ID, 'panel_sifre', true ) ? 'Şifre tanımlı. Değiştirmek için yenisini yazın, boş bırakırsanız aynı kalır.' : 'Henüz şifre yok. En az 8 karakter yazın.' ) . '</span></p>';
	echo '<p>Giriş adresi: <code>' . esc_html( odak_panel_url() ) . '</code></p>';
}
add_action( 'save_post_danisman', function ( $id ) {
	if ( ! isset( $_POST['odak_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['odak_nonce'] ) ), 'odak_kaydet' ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	if ( isset( $_POST['panel_kullanici'] ) ) { update_post_meta( $id, 'panel_kullanici', sanitize_user( wp_unslash( $_POST['panel_kullanici'] ), true ) ); }
	$s = isset( $_POST['panel_sifre_yeni'] ) ? trim( (string) wp_unslash( $_POST['panel_sifre_yeni'] ) ) : '';
	if ( strlen( $s ) >= 8 ) { update_post_meta( $id, 'panel_sifre', wp_hash_password( $s ) ); }
}, 20 );

/* ---------- Panel istekleri ---------- */
add_action( 'template_redirect', function () {
	$yol = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	$kok = trim( (string) wp_parse_url( home_url( '/panel/' ), PHP_URL_PATH ), '/' );
	if ( ! get_query_var( 'odak_panel' ) && $yol !== $kok ) { return; }
	if ( ! defined( 'DONOTCACHEPAGE' ) ) { define( 'DONOTCACHEPAGE', true ); }
	if ( function_exists( 'batcache_cancel' ) ) { batcache_cancel(); }
	status_header( 200 ); nocache_headers();
	$o    = odak_panel_oturum();
	$g    = isset( $_REQUEST['g'] ) ? sanitize_key( $_REQUEST['g'] ) : '';
	$post = 'POST' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' );
	$v    = wp_unslash( $_POST );

	if ( ! $o ) {
		$hata = '';
		if ( $post && 'giris' === $g ) {
			$ad  = sanitize_user( isset( $v['kullanici'] ) ? $v['kullanici'] : '', true );
			$kil = 'odak_pg_' . md5( ( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' ) . '|' . strtolower( $ad ) );
			$den = (int) get_transient( $kil );
			if ( $den >= 5 ) { $hata = 'Çok fazla hatalı deneme yapıldı. 15 dakika sonra tekrar deneyin.'; }
			else {
				$d = $ad ? get_posts( array( 'post_type' => 'danisman', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => 'panel_kullanici', 'meta_value' => $ad ) ) : array();
				$h = $d ? (string) get_post_meta( $d[0], 'panel_sifre', true ) : '';
				if ( $h && wp_check_password( isset( $v['sifre'] ) ? (string) $v['sifre'] : '', $h ) ) {
					delete_transient( $kil );
					$exp = time() + 12 * HOUR_IN_SECONDS;
					odak_panel_cerez( $d[0] . '|' . $exp . '|' . odak_panel_imza( $d[0], $exp ), $exp );
					odak_panel_git();
				}
				set_transient( $kil, $den + 1, 15 * MINUTE_IN_SECONDS );
				$hata = 'Kullanıcı adı veya şifre hatalı.';
			}
		}
		odak_panel_sayfa( 'Danışman girişi', odak_panel_giris_html( $hata ), null );
	}

	if ( $post ) {
		if ( empty( $v['t'] ) || ! hash_equals( $o['jeton'], (string) $v['t'] ) ) { wp_die( 'Oturum doğrulanamadı. Sayfayı yenileyip tekrar deneyin.', 403 ); }
		if ( 'cikis' === $g ) { odak_panel_cerez( '', time() - 3600 ); odak_panel_git(); }
		if ( 'foto' === $g ) { odak_panel_foto( $o ); }
		$id = isset( $v['ilan'] ) ? (int) $v['ilan'] : 0;
		if ( $id && ! odak_panel_sahibi( $id, $o ) ) { wp_die( 'Bu ilan size ait değil.', 403 ); }
		if ( 'sil' === $g && $id ) { wp_trash_post( $id ); odak_panel_git( array( 'm' => 'silindi' ) ); }
		if ( 'kaydet' === $g ) {
			$baslik = sanitize_text_field( isset( $v['baslik'] ) ? $v['baslik'] : '' );
			if ( '' === $baslik ) { odak_panel_git( array( 'g' => $id ? 'duzenle' : 'yeni', 'ilan' => $id, 'm' => 'baslik' ) ); }
			$veri = array( 'post_type' => 'ilan', 'post_status' => 'publish', 'post_title' => $baslik, 'post_content' => wp_kses_post( isset( $v['aciklama'] ) ? $v['aciklama'] : '' ) );
			if ( $id ) { $veri['ID'] = $id; $id = wp_update_post( wp_slash( $veri ) ); }
			else {
				$yazar = (int) get_post_meta( $o['id'], 'kullanici_id', true );
				if ( ! $yazar ) { $yon = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) ); $yazar = $yon ? (int) $yon[0] : 0; }
				$veri['post_author'] = $yazar;
				$id = wp_insert_post( wp_slash( $veri ) );
			}
			if ( ! $id || is_wp_error( $id ) ) { wp_die( 'İlan kaydedilemedi.' ); }
			update_post_meta( $id, 'danisman_id', $o['id'] );
			/* Yalnızca bu danışmanın yüklediği ya da ilanda zaten olan fotoğraflar kabul edilir */
			$eski = array_filter( array_map( 'intval', explode( ',', (string) get_post_meta( $id, 'galeri', true ) ) ) );
			$izin = array();
			foreach ( array_filter( array_map( 'intval', explode( ',', isset( $v['galeri'] ) ? (string) $v['galeri'] : '' ) ) ) as $a ) {
				if ( in_array( $a, $eski, true ) || (int) get_post_meta( $a, 'odak_yukleyen', true ) === $o['id'] ) { $izin[] = $a; }
			}
			$v['galeri'] = implode( ',', array_slice( array_unique( $izin ), 0, 60 ) );
			odak_ilan_meta_kaydet( $id, $v, false );
			if ( $izin ) { set_post_thumbnail( $id, $izin[0] ); } else { delete_post_thumbnail( $id ); }
			odak_panel_git( array( 'm' => 'kaydedildi' ) );
		}
		odak_panel_git();
	}

	if ( in_array( $g, array( 'yeni', 'duzenle' ), true ) ) {
		$id = isset( $_GET['ilan'] ) ? (int) $_GET['ilan'] : 0;
		if ( 'duzenle' === $g && ! odak_panel_sahibi( $id, $o ) ) { odak_panel_git(); }
		odak_panel_sayfa( $id ? 'İlanı düzenle' : 'Yeni ilan', odak_panel_form_html( $id, $o ), $o );
	}
	odak_panel_sayfa( 'İlanlarım', odak_panel_liste_html( $o ), $o );
}, 1 );

function odak_panel_sahibi( $id, $o ) { return $id && 'ilan' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) && (int) get_post_meta( $id, 'danisman_id', true ) === $o['id']; }

function odak_panel_foto( $o ) {
	if ( empty( $_FILES['foto']['tmp_name'] ) || (int) $_FILES['foto']['size'] > 20 * MB_IN_BYTES ) { wp_send_json( array( 'hata' => 'Fotoğraf alınamadı ya da 20 MB sınırını aşıyor.' ), 400 ); }
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$aid = media_handle_upload( 'foto', 0, array(), array( 'test_form' => false, 'mimes' => array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ) ) );
	if ( is_wp_error( $aid ) ) { wp_send_json( array( 'hata' => $aid->get_error_message() ), 400 ); }
	update_post_meta( $aid, 'odak_yukleyen', $o['id'] );
	wp_send_json( array( 'id' => $aid, 'url' => wp_get_attachment_image_url( $aid, 'thumbnail' ), 'buyuk' => wp_get_attachment_image_url( $aid, 'large' ) ) );
}

/* ---------- Görünümler ---------- */
function odak_panel_giris_html( $hata ) {
	$h  = '<form class="giris" method="post" action="' . esc_url( odak_panel_url( array( 'g' => 'giris' ) ) ) . '"><h1>Danışman girişi</h1>';
	$h .= $hata ? '<p class="uyari">' . esc_html( $hata ) . '</p>' : '';
	$h .= '<label for="kullanici">Kullanıcı adı<input id="kullanici" name="kullanici" type="text" autocomplete="username" required autofocus></label>';
	$h .= '<label for="sifre">Şifre<input id="sifre" name="sifre" type="password" autocomplete="current-password" required></label>';
	return $h . '<button class="btn" type="submit">Giriş yap</button></form>';
}
function odak_panel_liste_html( $o ) {
	$mesaj = array( 'kaydedildi' => 'İlan kaydedildi ve yayında.', 'silindi' => 'İlan kaldırıldı.' );
	$m = isset( $_GET['m'] ) ? sanitize_key( $_GET['m'] ) : '';
	$h = '<div class="bas"><h1>İlanlarım</h1><a class="btn" href="' . esc_url( odak_panel_url( array( 'g' => 'yeni' ) ) ) . '">Yeni ilan</a></div>';
	$h .= isset( $mesaj[ $m ] ) ? '<p class="bilgi">' . esc_html( $mesaj[ $m ] ) . '</p>' : '';
	$ilanlar = get_posts( array( 'post_type' => 'ilan', 'post_status' => array( 'publish', 'draft' ), 'numberposts' => 300, 'meta_key' => 'danisman_id', 'meta_value' => $o['id'] ) );
	if ( ! $ilanlar ) { return $h . '<div class="bos"><p>Henüz ilanınız yok.</p><a class="btn" href="' . esc_url( odak_panel_url( array( 'g' => 'yeni' ) ) ) . '">İlk ilanınızı girin</a></div>'; }
	$h .= '<div class="liste">';
	foreach ( $ilanlar as $p ) {
		$g = odak_gorseller( $p->ID );
		$h .= '<article class="satir"><span class="kucuk">' . ( $g ? wp_get_attachment_image( $g[0], 'thumbnail' ) : '' ) . '</span><div class="orta"><span class="no">No ' . esc_html( odak_get( $p->ID, 'ilan_no' ) ) . ' · ' . esc_html( odak_get( $p->ID, 'islem' ) ) . '</span><h2>' . esc_html( $p->post_title ) . '</h2><span class="fiyat">' . esc_html( odak_fiyat( $p->ID ) ) . '</span></div><div class="islem">';
		$h .= '<a href="' . esc_url( get_permalink( $p ) ) . '" target="_blank">Görüntüle</a><a href="' . esc_url( odak_panel_url( array( 'g' => 'duzenle', 'ilan' => $p->ID ) ) ) . '">Düzenle</a><a href="' . esc_url( odak_katalog_url( $p->ID ) ) . '" target="_blank">Katalog</a>';
		$h .= '<form method="post" action="' . esc_url( odak_panel_url( array( 'g' => 'sil' ) ) ) . '" data-onay="Bu ilan kaldırılsın mı?"><input type="hidden" name="t" value="' . esc_attr( $o['jeton'] ) . '"><input type="hidden" name="ilan" value="' . (int) $p->ID . '"><button type="submit">Kaldır</button></form></div></article>';
	}
	return $h . '</div>';
}
function odak_panel_form_html( $id, $o ) {
	$s = odak_secenekler();
	$d = function ( $k ) use ( $id ) { return $id ? get_post_meta( $id, $k, true ) : ''; };
	$p = $id ? get_post( $id ) : null;
	$h  = '<div class="bas"><h1>' . ( $id ? 'İlanı düzenle' : 'Yeni ilan' ) . '</h1><a class="btn cizgi" href="' . esc_url( odak_panel_url() ) . '">İlanlarıma dön</a></div>';
	$h .= ( isset( $_GET['m'] ) && 'baslik' === $_GET['m'] ) ? '<p class="uyari">İlan başlığı boş bırakılamaz.</p>' : '';
	$h .= '<form id="ilanForm" method="post" action="' . esc_url( odak_panel_url( array( 'g' => 'kaydet' ) ) ) . '"><input type="hidden" name="t" value="' . esc_attr( $o['jeton'] ) . '"><input type="hidden" name="ilan" value="' . (int) $id . '">';
	$h .= '<section><h2>İlan' . ( $id ? ' no ' . esc_html( $d( 'ilan_no' ) ) : '' ) . '</h2><label for="baslik">İlan başlığı *<input id="baslik" name="baslik" type="text" required maxlength="140" value="' . esc_attr( $p ? $p->post_title : '' ) . '"></label>';
	$h .= '<div class="alan"><span>Açıklama</span><div class="arac"><button type="button" data-k="bold"><b>K</b></button><button type="button" data-k="italic"><i>İ</i></button><button type="button" data-k="underline"><u>A</u></button><button type="button" data-k="justifyLeft" title="Sola hizala">Sol</button><button type="button" data-k="justifyCenter" title="Ortala">Orta</button><button type="button" data-k="justifyRight" title="Sağa hizala">Sağ</button><button type="button" data-k="insertUnorderedList">• Liste</button><button type="button" data-k="insertOrderedList">1. Liste</button><button type="button" data-k="removeFormat">Biçimi temizle</button><label class="arac-dosya" for="edFoto">Fotoğraf ekle<input id="edFoto" type="file" accept="image/jpeg,image/png,image/webp" hidden></label></div><div class="arac" id="edBoyut" hidden><span>Seçili fotoğraf:</span><button type="button" data-b="33">Küçük</button><button type="button" data-b="50">Orta</button><button type="button" data-b="100">Büyük</button><button type="button" data-b="sil">Kaldır</button></div><div id="editor" class="editor" contenteditable="true">' . ( $p ? wp_kses_post( wpautop( $p->post_content ) ) : '' ) . '</div><textarea name="aciklama" id="aciklama" hidden></textarea></div></section>';
	$h .= '<section><h2>Temel bilgiler</h2><div class="izgara">';
	foreach ( odak_sayilar() as $k => $l ) { $h .= '<label for="' . esc_attr( $k ) . '">' . esc_html( $l ) . '<input id="' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '" type="text" inputmode="numeric" value="' . esc_attr( $d( $k ) ? $d( $k ) : '' ) . '"></label>'; }
	foreach ( odak_alanlar() as $k => $l ) { $h .= '<label for="' . esc_attr( $k ) . '">' . esc_html( $l ) . odak_select( $k, $s[ $k ], $d( $k ) ) . '</label>'; }
	$h .= '<label for="video_url">Video linki (isteğe bağlı)<input id="video_url" name="video_url" type="url" placeholder="https://www.youtube.com/watch?v=..." value="' . esc_attr( $d( 'video_url' ) ) . '"></label></div></section>';
	$h .= '<section><h2>Konum</h2><div class="izgara odak-adres" data-il="' . esc_attr( $d( 'il' ) ? $d( 'il' ) : 'İstanbul' ) . '" data-ilce="' . esc_attr( $d( 'ilce' ) ? $d( 'ilce' ) : 'Kadıköy' ) . '" data-mahalle="' . esc_attr( $d( 'mahalle' ) ) . '"><label for="odak_il">İl<select name="il" id="odak_il"></select></label><label for="odak_ilce">İlçe<select name="ilce" id="odak_ilce"></select></label><label for="odak_mahalle">Mahalle<select name="mahalle" id="odak_mahalle"></select></label></div>';
	$h .= '<p class="not">Haritaya dokunarak ya da pini sürükleyerek konumu işaretleyin.</p><div id="odak_harita"></div><input type="hidden" name="lat" id="odak_lat" value="' . esc_attr( $d( 'lat' ) ) . '"><input type="hidden" name="lng" id="odak_lng" value="' . esc_attr( $d( 'lng' ) ) . '"><p><button type="button" class="btn cizgi kucukbtn" id="odak_pin_sil">Pini kaldır</button></p></section>';
	$h .= '<section><h2>Detaylı bilgi</h2>';
	foreach ( odak_coklu_gruplar() as $k => $l ) {
		$sec = $id ? (array) get_post_meta( $id, $k, true ) : array();
		$h  .= '<details' . ( array_filter( $sec ) ? ' open' : '' ) . '><summary>' . esc_html( $l ) . '</summary><div class="kutular">';
		foreach ( $s[ $k ] as $op ) { $h .= '<label class="kutu"><input type="checkbox" name="' . esc_attr( $k ) . '[]" value="' . esc_attr( $op ) . '"' . checked( in_array( $op, $sec, true ), true, false ) . '> ' . esc_html( $op ) . '</label>'; }
		$h .= '</div></details>';
	}
	$h .= '</section><section id="fotoBirak"><h2>Fotoğraflar</h2><p class="not">Fotoğrafları bilgisayarınızdaki klasörden tutup bu alana sürükleyerek ya da "Fotoğraf ekle" ile ekleyin. İlk fotoğraf kapak olur. Sırayı değiştirmek için fotoğrafı sürükleyip bırakın (telefonda fotoğrafa basılı tutup sürükleyin) ya da okları kullanın. Fotoğraflar yüklenirken otomatik küçültülür.</p><input type="hidden" name="galeri" id="galeri" value="' . esc_attr( $d( 'galeri' ) ) . '"><div id="fotolar">';
	foreach ( array_filter( array_map( 'intval', explode( ',', (string) $d( 'galeri' ) ) ) ) as $a ) { $h .= '<figure data-id="' . (int) $a . '"><img src="' . esc_url( (string) wp_get_attachment_image_url( $a, 'thumbnail' ) ) . '" alt=""><button type="button" class="kapak">Kapak yap</button><button type="button" class="sil" aria-label="Fotoğrafı kaldır">×</button><span class="ok"><button type="button" data-yon="-1" aria-label="Öne al">‹</button><button type="button" data-yon="1" aria-label="Arkaya al">›</button></span></figure>'; }
	$h .= '</div><label class="btn cizgi dosya" for="fotoSec">Fotoğraf ekle<input id="fotoSec" type="file" accept="image/jpeg,image/png,image/webp" multiple hidden></label><p class="not" id="fotoDurum" aria-live="polite"></p></section>';
	$h .= '<section><h2>Ana sayfa</h2><input type="hidden" name="one_cikan_var" value="1"><label class="kutu"><input type="checkbox" name="one_cikan" value="1"' . checked( $d( 'one_cikan' ), '1', false ) . '> Bu ilan ana sayfada "öne çıkan ilanlar" arasında gösterilsin</label><p class="not">Ana sayfada aynı anda üç ilan görünür. Üçten fazla ilan işaretlenirse her gün sıradaki üçlü gösterilir.</p></section>';
	$h .= '<div class="kaydet"><button class="btn" type="submit" id="kaydetBtn">' . ( $id ? 'Değişiklikleri kaydet' : 'İlanı yayınla' ) . '</button></div></form>';
	$h .= '<script>window.ODAK_PANEL=' . wp_json_encode( array( 'adres' => odak_adres_verisi(), 'foto' => odak_panel_url( array( 'g' => 'foto' ) ), 't' => $o['jeton'] ) ) . ';</script>';
	return $h;
}

function odak_panel_sayfa( $baslik, $icerik, $o ) {
	$logo = file_exists( get_template_directory() . '/assets/logo.png' ) ? get_template_directory_uri() . '/assets/logo.png' : '';
	$u    = plugins_url( '', __FILE__ ); ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html( $baslik ); ?> | Odak Emlak Danışmanlık</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,400..600&family=Manrope:wght@400;600&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/maplibre-gl/4.7.1/maplibre-gl.min.css">
<link rel="stylesheet" href="<?php echo esc_url( $u . '/panel.css?v=' . ODAK_PF_VER ); ?>">
</head>
<body>
<header class="ust"><div class="ic">
	<a href="https://odakemlak.com.tr/" target="_blank" rel="noopener" title="odakemlak.com.tr (yeni sekmede açılır)"><?php echo $logo ? '<img src="' . esc_url( $logo ) . '" alt="Odak Emlak Danışmanlık">' : '<b>ODAK</b>'; ?></a>
	<?php if ( $o ) : ?><div class="kim"><span><?php echo esc_html( $o['ad'] ); ?></span><form method="post" action="<?php echo esc_url( odak_panel_url( array( 'g' => 'cikis' ) ) ); ?>"><input type="hidden" name="t" value="<?php echo esc_attr( $o['jeton'] ); ?>"><button type="submit">Çıkış</button></form></div>
	<?php else : ?><a class="site" href="<?php echo esc_url( home_url( '/' ) ); ?>">Siteye dön</a><?php endif; ?>
</div></header>
<main class="ic"><?php echo $icerik; // phpcs:ignore ?></main>
<?php if ( $o ) : ?><script src="https://cdnjs.cloudflare.com/ajax/libs/maplibre-gl/4.7.1/maplibre-gl.min.js"></script><script src="<?php echo esc_url( $u . '/panel.js?v=' . ODAK_PF_VER ); ?>"></script><?php endif; ?>
</body>
</html>
<?php
	exit;
}
