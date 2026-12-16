<?php
/**
 * Plugin Name: Odak Fotoğraf Koruma
 * Description: İlan fotoğraflarına alt ortaya logolu filigran basar, damgasız yedeği saklar, fotoğrafların kopyalanmasını zorlaştırır ve telif künyesi gömer.
 * Version: 1.8.0
 * Author: Odak Emlak Danışmanlık
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ODAK_FK_VER', '1.8.0' );
define( 'ODAK_FK_DIZIN', plugin_dir_path( __FILE__ ) );

/**
 * Jetpack görsel hızlandırma katmanı (i0.wp.com), filigran basılmadan önce
 * aldığı kopyaları önbelleğinde tutuyor ve damgasız hâli sunmaya devam ediyor;
 * önbelleği dışarıdan temizlemenin yolu da yok. Bu yüzden ilan fotoğraflarının
 * göründüğü sayfalarda katman atlanır, dosyalar doğrudan siteden servis edilir.
 * Sitenin geri kalanında hızlandırma çalışmaya devam eder.
 */
/**
 * Katman yalnızca o sayfadaki ilan galerisi fotoğrafları için atlanır.
 * Sayfadaki diğer görseller (danışman portresi, logo, bölge fotoğrafları)
 * hızlandırmayı kullanmaya devam eder; bazılarının yerel küçük kopyaları
 * olmadığı için katman atlanırsa ham dosya servis ediliyor.
 */
function odak_fk_galeri_dosyalari() {
	static $ad = null;
	if ( null !== $ad ) { return $ad; }
	$ad = array();
	if ( ! is_admin() && is_singular( 'ilan' ) && function_exists( 'odak_gorseller' ) ) {
		foreach ( (array) odak_gorseller( get_queried_object_id() ) as $g ) {
			$rel = get_post_meta( (int) $g, '_wp_attached_file', true );
			if ( $rel ) { $ad[ strtolower( basename( $rel ) ) ] = true; }
		}
	}
	return $ad;
}

function odak_fk_cdn_atlansin_mi( $src ) {
	$ad = odak_fk_galeri_dosyalari();
	if ( ! $ad || ! $src ) { return false; }
	$yol = (string) wp_parse_url( (string) $src, PHP_URL_PATH );
	$t   = strtolower( basename( $yol ) );
	if ( isset( $ad[ $t ] ) ) { return true; }
	// dosya-1024x768.jpg gibi boyut ekli adları da asıl ada indirger.
	$kok = preg_replace( '/-\d+x\d+(\.[a-z0-9]+)$/i', '$1', $t );
	return isset( $ad[ $kok ] );
}

add_filter( 'jetpack_photon_skip_image', function ( $atla, $src = '' ) {
	return odak_fk_cdn_atlansin_mi( $src ) ? true : $atla;
}, 20, 2 );
add_filter( 'jetpack_photon_skip_for_url', function ( $atla, $src = '' ) {
	return odak_fk_cdn_atlansin_mi( $src ) ? true : $atla;
}, 20, 2 );

/* Filigran ayarları ------------------------------------------------------- */
function odak_fk_ayar() {
	return apply_filters(
		'odak_fk_ayar',
		array(
			'oran'     => 0.12,  // iz genişliği / fotoğraf genişliği
			'dip'      => 0.045, // alt boşluk / fotoğraf yüksekliği
			'esik'     => 118,   // bu parlaklığın altında iz beyaza döner
			'hale'     => true,  // okunurluk için yumuşak hale
			'enaz_en'  => 700,   // bundan dar fotoğraflar damgalanmaz
			'kalite'   => 92,
		)
	);
}

/* Damgasız yedeklerin tutulduğu, adı tahmin edilemeyen klasör --------------- */
function odak_fk_temiz_kok( $yol_mu = true ) {
	$gizli = get_option( 'odak_fk_gizli' );
	if ( ! $gizli ) {
		$gizli = wp_generate_password( 20, false, false );
		update_option( 'odak_fk_gizli', $gizli, false );
	}
	$u = wp_upload_dir();
	$k = 'odak-temiz-' . $gizli;
	return $yol_mu ? trailingslashit( $u['basedir'] ) . $k : trailingslashit( $u['baseurl'] ) . $k;
}

function odak_fk_klasor_hazirla( $yol ) {
	if ( ! wp_mkdir_p( $yol ) ) { return false; }
	$i = trailingslashit( $yol ) . 'index.php';
	if ( ! file_exists( $i ) ) { @file_put_contents( $i, "<?php // sessizlik\n" ); }
	return true;
}

/**
 * Kat planı mı? Dosya adının sonundaki "p" harfi planı işaretler: 3p.png,
 * 18p.jpg, kat-plani-p.png gibi. WordPress'in eklediği -1, -2 gibi kopya
 * ekleri göz ardı edilir. Planlara filigran basılmaz.
 */
function odak_fk_plan_mi( $att_id ) {
	$att_id = (int) $att_id;
	if ( in_array( $att_id, odak_fk_plan_idleri(), true ) ) { return true; }
	if ( get_post_meta( $att_id, '_odak_fk_plan', true ) ) { return true; }
	$rel = (string) get_post_meta( $att_id, '_wp_attached_file', true );
	$ad  = pathinfo( $rel, PATHINFO_FILENAME );
	$plan = (bool) preg_match( '/(?:\d|[-_])p(?:-\d+)?$/i', $ad );
	return (bool) apply_filters( 'odak_fk_plan_mi', $plan, $att_id, $ad );
}

/**
 * Dosya adında "p" olmadan yüklenmiş eski kat planları ve çizim/harita
 * görselleri. Elle işaretlendiler: filigran basılmaz, JPEG'e çevrilmezler.
 * Bundan sonra yüklenecek planlar için dosya adının sonuna p koymak yeter.
 */
function odak_fk_plan_idleri() {
	return array(
		// PNG aslı duranlar: PNG'ye döndürülür.
		512, 515, 516, 557, 571, 672, 673,
		// JPEG yüklenmiş olanlar: yalnızca filigran kaldırılır.
		514, 572, 573, 586, 587, 588, 737, 738, 739,
	);
}

/**
 * JPEG'e çevrilmiş bir planın, uploads klasöründe duran PNG aslını bulur.
 * Çevirme sırasında eski PNG silinmediği için asıl dosya yerinde duruyor;
 * üstelik filigran yalnızca JPEG kopyaya basıldığından PNG tertemiz.
 */
function odak_fk_png_asli( $att_id ) {
	$rel = (string) get_post_meta( $att_id, '_wp_attached_file', true );
	if ( ! $rel || ! preg_match( '/\.jpe?g$/i', $rel ) ) { return ''; }
	$u     = wp_upload_dir();
	$adaylar = array(
		preg_replace( '/-jpg\.jpe?g$/i', '.png', $rel ),
		preg_replace( '/\.jpe?g$/i', '.png', $rel ),
	);
	foreach ( array_unique( array_filter( $adaylar ) ) as $a ) {
		if ( $a !== $rel && file_exists( trailingslashit( $u['basedir'] ) . $a ) ) { return $a; }
	}
	return '';
}

/** Planı PNG aslına döndürür ve küçük kopyalarını yeniden ürettirir. */
function odak_fk_pnge_dondur( $att_id ) {
	$png = odak_fk_png_asli( $att_id );
	if ( ! $png ) { return false; }
	$u    = wp_upload_dir();
	$yol  = trailingslashit( $u['basedir'] ) . $png;
	update_post_meta( $att_id, '_wp_attached_file', $png );
	wp_update_post( array( 'ID' => $att_id, 'post_mime_type' => 'image/png' ) );
	odak_fk_kucukleri_uret( $att_id, $yol );
	delete_post_meta( $att_id, '_odak_fk_damga' );
	delete_post_meta( $att_id, '_odak_fk_jpeg' );
	delete_post_meta( $att_id, '_odak_fk_temiz' );
	return true;
}

/** Küçük kopyaları üretir. Ön yüzde image.php yüklü olmayabilir. */
function odak_fk_kucukleri_uret( $att_id, $dosya ) {
	if ( ! function_exists( 'wp_create_image_subsizes' ) ) {
		$p = ABSPATH . 'wp-admin/includes/image.php';
		if ( file_exists( $p ) ) { require_once $p; }
	}
	if ( ! function_exists( 'wp_create_image_subsizes' ) ) { return false; }
	wp_raise_memory_limit( 'image' );
	$yeni = wp_create_image_subsizes( $dosya, $att_id );
	if ( is_array( $yeni ) ) { wp_update_attachment_metadata( $att_id, $yeni ); return true; }
	return false;
}

/** Bir planı düzeltir: PNG aslına döner, dönemiyorsa filigranı kaldırır. */
function odak_fk_plani_duzelt( $att_id ) {
	$att_id = (int) $att_id;
	update_post_meta( $att_id, '_odak_fk_v2', 1 );
	if ( odak_fk_pnge_dondur( $att_id ) ) {
		odak_fk_log( "$att_id plan: PNG asline donduruldu" );
	} elseif ( get_post_meta( $att_id, '_odak_fk_damga', true ) ) {
		odak_fk_log( "$att_id plan: " . ( odak_fk_geri_al( $att_id ) ? 'filigran kaldirildi' : 'filigran KALDIRILAMADI' ) );
	} else {
		odak_fk_log( "$att_id plan: yapilacak is yok" );
	}
	update_post_meta( $att_id, '_odak_fk_plan', time() );
	odak_fk_kuyruktan_cikar( $att_id );
	return true;
}

/**
 * Bir kerelik geçiş: yukarıdaki plan listesi işlenir. Liste bitince
 * kuyruk boşalır ve bu kanca hiçbir şey yapmaz.
 */
add_action( 'init', function () {
	if ( wp_doing_ajax() ) { return; }
	$kuyruk = get_option( 'odak_fk_plan_kuyruk', null );
	if ( null === $kuyruk ) {
		$kuyruk = odak_fk_plan_idleri();
		update_option( 'odak_fk_plan_kuyruk', $kuyruk, false );
	}
	$kuyruk = array_values( array_filter( array_map( 'intval', (array) $kuyruk ) ) );
	if ( ! $kuyruk ) { return; }
	if ( get_transient( 'odak_fk_plan_kilit' ) ) { return; }
	set_transient( 'odak_fk_plan_kilit', 1, 120 );
	$basla = microtime( true );
	foreach ( $kuyruk as $id ) {
		if ( odak_fk_sahiplen( $id ) ) {
			odak_fk_plani_duzelt( $id );
			odak_fk_birak( $id );
		}
		$kuyruk = array_values( array_diff( $kuyruk, array( $id ) ) );
		update_option( 'odak_fk_plan_kuyruk', $kuyruk, false );
		if ( ( microtime( true ) - $basla ) >= 4.0 ) { break; }
	}
	delete_transient( 'odak_fk_plan_kilit' );
	odak_fk_log( 'plan duzeltme: ' . count( $kuyruk ) . ' kaldi' );
}, 98 );

/**
 * Danışman portreleri: filigran basılmaz ama küçük kopyaları üretilir.
 * Bazı portrelerin yerel küçük kopyaları hiç oluşmamış; o zaman WordPress
 * ham dosyayı (bir örnekte 12 MB) servis ediyor.
 */
function odak_fk_yalin_gorseller() {
	$idler = array();
	$kisiler = get_posts( array(
		'post_type'   => 'danisman',
		'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
		'numberposts' => -1,
		'fields'      => 'ids',
	) );
	foreach ( $kisiler as $k ) {
		$t = get_post_thumbnail_id( $k );
		if ( $t ) { $idler[] = (int) $t; }
	}
	return array_values( array_unique( $idler ) );
}

function odak_fk_yalin_mi( $att_id ) {
	static $liste = null;
	if ( null === $liste ) { $liste = odak_fk_yalin_gorseller(); }
	return in_array( (int) $att_id, $liste, true );
}

/** Bu görsel için yapılacak iş kalmadı mı? */
function odak_fk_bitti_mi( $att_id ) {
	if ( get_post_meta( $att_id, '_odak_fk_plan', true ) ) { return true; }
	if ( get_post_meta( $att_id, '_odak_fk_yalin', true ) ) { return true; }
	return get_post_meta( $att_id, '_odak_fk_v2', true )
		&& get_post_meta( $att_id, '_odak_fk_damga', true )
		&& get_post_meta( $att_id, '_odak_fk_boyut', true )
		&& get_post_meta( $att_id, '_odak_fk_jpeg', true );
}

/**
 * Aynı dosyaya iki işlemin birden yazmasını önler. Kuyruk hem zamanlanmış
 * görevden hem de sayfa isteklerinden çalışabildiği için, bir fotoğrafı
 * işlemeden önce o fotoğraf "sahiplenilir". add_post_meta benzersiz kaydı
 * veritabanı düzeyinde tek sefer oluşturur; ikinci işlem false alır ve atlar.
 */
function odak_fk_sahiplen( $att_id ) {
	$eski = get_post_meta( $att_id, '_odak_fk_islemde', true );
	if ( $eski && ( time() - (int) $eski ) > 300 ) { delete_post_meta( $att_id, '_odak_fk_islemde' ); $eski = ''; }
	if ( $eski ) { return false; }
	return (bool) add_post_meta( $att_id, '_odak_fk_islemde', time(), true );
}

function odak_fk_birak( $att_id ) {
	delete_post_meta( $att_id, '_odak_fk_islemde' );
}

/**
 * Görüntüyü önce geçici dosyaya yazar, sonra yerine taşır. Yarım yazılmış
 * dosya hiçbir zaman servis edilmez.
 */
function odak_fk_guvenli_yaz( $im, $dosya, $png, $kalite = 90 ) {
	$gecici = $dosya . '.odaktmp';
	$ok = $png ? @imagepng( $im, $gecici, 6 ) : @imagejpeg( $im, $gecici, (int) $kalite );
	if ( ! $ok || ! file_exists( $gecici ) || @filesize( $gecici ) < 1024 ) {
		@unlink( $gecici );
		return false;
	}
	if ( ! @rename( $gecici, $dosya ) ) { @unlink( $gecici ); return false; }
	clearstatcache( true, $dosya );
	return true;
}

/**
 * Temiz yedekten dosyayı geri koyar ve işaretleri sıfırlar.
 * Eşzamanlı yazma yüzünden bozulmuş olabilecek fotoğrafları onarmak için
 * her fotoğraf bir kez bu yoldan geçirilir (_odak_fk_v2).
 */
function odak_fk_yedekten_dondur( $att_id ) {
	$rel = get_post_meta( $att_id, '_odak_fk_temiz', true );
	if ( ! $rel ) { return false; }
	$yedek = trailingslashit( odak_fk_temiz_kok() ) . $rel;
	if ( ! file_exists( $yedek ) ) { return false; }
	$u     = wp_upload_dir();
	$hedef = trailingslashit( $u['basedir'] ) . $rel;
	if ( ! wp_mkdir_p( dirname( $hedef ) ) ) { return false; }
	if ( ! @copy( $yedek, $hedef . '.odaktmp' ) ) { return false; }
	if ( ! @rename( $hedef . '.odaktmp', $hedef ) ) { @unlink( $hedef . '.odaktmp' ); return false; }
	clearstatcache( true, $hedef );
	update_post_meta( $att_id, '_wp_attached_file', $rel );
	$mime = wp_check_filetype( $hedef );
	if ( ! empty( $mime['type'] ) ) { wp_update_post( array( 'ID' => $att_id, 'post_mime_type' => $mime['type'] ) ); }
	delete_post_meta( $att_id, '_odak_fk_damga' );
	delete_post_meta( $att_id, '_odak_fk_boyut' );
	delete_post_meta( $att_id, '_odak_fk_jpeg' );
	return true;
}

/**
 * PNG yüklenmiş ilan fotoğraflarını JPEG'e çevirir. Fotoğraf için PNG çok
 * ağır: aynı kare 2,5 MB yerine birkaç yüz KB oluyor. Kat planları
 * çizgileri keskin kalsın diye PNG bırakılır. Eski PNG dosyası silinmez,
 * böylece ona verilmiş eski bağlantılar çalışmaya devam eder.
 */
function odak_fk_jpege_cevir( $att_id ) {
	update_post_meta( $att_id, '_odak_fk_jpeg', time() );
	if ( 'image/png' !== get_post_mime_type( $att_id ) ) { return false; }
	if ( odak_fk_plan_mi( $att_id ) ) { return false; }

	$dosya = get_attached_file( $att_id );
	if ( ! $dosya || ! file_exists( $dosya ) || ! function_exists( 'imagecreatetruecolor' ) ) { return false; }

	wp_raise_memory_limit( 'image' );
	$tip = 0;
	$im  = odak_fk_resim_ac( $dosya, $tip );
	if ( ! $im ) { return false; }

	// Saydam alanlar beyaza düşsün.
	$W   = imagesx( $im );
	$H   = imagesy( $im );
	$duz = imagecreatetruecolor( $W, $H );
	imagefill( $duz, 0, 0, imagecolorallocate( $duz, 255, 255, 255 ) );
	imagecopy( $duz, $im, 0, 0, 0, 0, $W, $H );
	imagedestroy( $im );

	$rel     = (string) get_post_meta( $att_id, '_wp_attached_file', true );
	$yeniRel = preg_replace( '/\.png$/i', '.jpg', $rel );
	if ( $yeniRel === $rel ) { imagedestroy( $duz ); return false; }
	$u     = wp_upload_dir();
	$yeni  = trailingslashit( $u['basedir'] ) . $yeniRel;
	if ( file_exists( $yeni ) ) {
		$yeniRel = preg_replace( '/\.png$/i', '-jpg.jpg', $rel );
		$yeni    = trailingslashit( $u['basedir'] ) . $yeniRel;
	}

	$ok = odak_fk_guvenli_yaz( $duz, $yeni, false, 90 );
	imagedestroy( $duz );
	if ( ! $ok ) { odak_fk_log( "$att_id jpeg yazilamadi" ); return false; }

	update_post_meta( $att_id, '_wp_attached_file', $yeniRel );
	wp_update_post( array( 'ID' => $att_id, 'post_mime_type' => 'image/jpeg' ) );
	odak_fk_kunye_yaz( $yeni );
	odak_fk_boyutlari_tazele( $att_id, $yeni );

	$eskiKB = (int) round( (int) @filesize( trailingslashit( $u['basedir'] ) . $rel ) / 1024 );
	$yeniKB = (int) round( (int) @filesize( $yeni ) / 1024 );
	odak_fk_log( "$att_id png->jpeg: {$eskiKB} KB -> {$yeniKB} KB" );
	return true;
}

/* Hangi görseller damgalanır: ilan galerilerindeki ve kapak fotoğrafları ---- */
function odak_fk_uygun_mu( $att_id ) {
	$tip = get_post_mime_type( $att_id );
	if ( ! in_array( $tip, array( 'image/jpeg', 'image/png' ), true ) ) { return false; }
	$m = wp_get_attachment_metadata( $att_id );
	if ( empty( $m['width'] ) || (int) $m['width'] < odak_fk_ayar()['enaz_en'] ) { return false; }
	return true;
}

/**
 * Küçük kopya kayıtları asıl dosyayla uyuşuyor mu?
 * PNG'den JPEG'e çevirme sırasında dosya adı değişti ama kayıtlı küçük
 * kopyalar eski adla kaldı. WordPress bu durumda srcset üretemiyor, tarayıcı
 * da listelerde 300 piksellik yerde 1536 piksellik dosyayı indiriyor.
 */
function odak_fk_boyut_kaydi_bozuk_mu( $att_id ) {
	$rel = (string) get_post_meta( $att_id, '_wp_attached_file', true );
	if ( ! $rel ) { return false; }
	$m = wp_get_attachment_metadata( $att_id );
	if ( empty( $m['sizes'] ) || ! is_array( $m['sizes'] ) ) { return false; }
	$kok = preg_replace( '/\.[a-z0-9]+$/i', '', wp_basename( $rel ) );
	foreach ( $m['sizes'] as $s ) {
		if ( empty( $s['file'] ) ) { continue; }
		$skok = preg_replace( '/-\d+x\d+(\.[a-z0-9]+)?$/i', '', wp_basename( $s['file'] ) );
		$skok = preg_replace( '/\.[a-z0-9]+$/i', '', $skok );
		return ( $skok !== $kok );
	}
	return false;
}

/** Bir kerelik geçiş: bozuk boyut kayıtlarını yeniden ürettirir. */
function odak_fk_boyutlari_onar( $att_id ) {
	$att_id = (int) $att_id;
	if ( ! odak_fk_boyut_kaydi_bozuk_mu( $att_id ) ) { return false; }
	$dosya = get_attached_file( $att_id );
	if ( ! $dosya || ! file_exists( $dosya ) ) { return false; }
	$ok = odak_fk_kucukleri_uret( $att_id, $dosya );
	odak_fk_log( "$att_id kucuk kopyalar " . ( $ok ? 'yenilendi' : 'YENILENEMEDI' ) );
	return $ok;
}

add_action( 'init', function () {
	if ( wp_doing_ajax() ) { return; }
	$kuyruk = get_option( 'odak_fk_boyut_kuyruk', null );
	if ( null === $kuyruk ) {
		$kuyruk = get_posts( array(
			'post_type'      => 'attachment',
			'post_mime_type' => array( 'image/jpeg', 'image/png' ),
			'post_status'    => 'inherit',
			'numberposts'    => -1,
			'fields'         => 'ids',
		) );
		update_option( 'odak_fk_boyut_kuyruk', $kuyruk, false );
		odak_fk_log( 'boyut onarimi basladi: ' . count( $kuyruk ) . ' gorsel' );
	}
	$kuyruk = array_values( array_filter( array_map( 'intval', (array) $kuyruk ) ) );
	if ( ! $kuyruk ) { return; }
	if ( get_transient( 'odak_fk_boyut_kilit' ) ) { return; }
	set_transient( 'odak_fk_boyut_kilit', 1, 120 );
	$basla = microtime( true );
	foreach ( $kuyruk as $id ) {
		if ( odak_fk_sahiplen( $id ) ) {
			odak_fk_boyutlari_onar( $id );
			odak_fk_birak( $id );
		}
		$kuyruk = array_values( array_diff( $kuyruk, array( $id ) ) );
		update_option( 'odak_fk_boyut_kuyruk', $kuyruk, false );
		if ( ( microtime( true ) - $basla ) >= 2.5 ) { break; } // ziyaretçiyi bekletmemek için
	}
	delete_transient( 'odak_fk_boyut_kilit' );
	if ( ! $kuyruk ) { odak_fk_log( 'boyut onarimi bitti' ); }
}, 97 );

/* Tanılama: sunucu günlüğüne yazar -----------------------------------------
   Sorun giderme içindir; odak_fk_gunluk süzgeciyle kapatılabilir.          */
function odak_fk_log( $mesaj ) {
	if ( ! apply_filters( 'odak_fk_gunluk', true ) ) { return; }
	trigger_error( 'ODAKFK: ' . $mesaj, E_USER_WARNING ); // phpcs:ignore
}

/* Kuyruk ------------------------------------------------------------------- */
function odak_fk_kuyruk() { return array_values( array_unique( array_map( 'intval', (array) get_option( 'odak_fk_kuyruk', array() ) ) ) ); }

function odak_fk_kuyruga_ekle( $idler ) {
	$k = odak_fk_kuyruk();
	foreach ( (array) $idler as $id ) {
		$id = (int) $id;
		if ( ! $id || odak_fk_bitti_mi( $id ) ) { continue; }
		if ( ! in_array( $id, $k, true ) ) { $k[] = $id; }
	}
	update_option( 'odak_fk_kuyruk', $k, false );
	odak_fk_zamanla();
}

function odak_fk_kuyruktan_cikar( $id ) {
	$k = array_values( array_diff( odak_fk_kuyruk(), array( (int) $id ) ) );
	update_option( 'odak_fk_kuyruk', $k, false );
}

function odak_fk_zamanla() {
	if ( ! wp_next_scheduled( 'odak_fk_isle_kuyruk' ) && odak_fk_kuyruk() ) {
		wp_schedule_single_event( time() + 20, 'odak_fk_isle_kuyruk' );
	}
}
add_action( 'odak_fk_isle_kuyruk', 'odak_fk_kuyrugu_calistir' );

/**
 * Kuyruk yalnızca zamanlanmış göreve bırakılmaz: kuyrukta iş varken normal
 * sayfa istekleri de birkaç fotoğraf işler. Kuyruk boşalınca hiçbir maliyeti
 * kalmaz. Aynı anda iki istek çalışmasın diye kısa süreli kilit konur.
 */
add_action( 'init', function () {
	if ( wp_doing_ajax() || wp_doing_cron() ) { return; }
	if ( ! odak_fk_kuyruk() ) { return; }
	if ( get_transient( 'odak_fk_kilit' ) ) { return; }
	set_transient( 'odak_fk_kilit', 1, 60 );
	odak_fk_kuyrugu_calistir( 2.5 ); // ziyaretçiyi bekletmemek için kısa bütçe
	delete_transient( 'odak_fk_kilit' );
}, 99 );

/**
 * Kuyruğu verilen saniye bütçesi dolana kadar işler.
 * Arka plandaki zamanlanmış görev uzun, ön yüz isteği kısa bütçe kullanır.
 */
function odak_fk_kuyrugu_calistir( $butce = 20.0 ) {
	$k = odak_fk_kuyruk();
	if ( ! $k ) { return; }
	$basla = microtime( true );
	$n     = 0;
	foreach ( $k as $id ) {
		if ( odak_fk_sahiplen( $id ) ) {
			odak_fk_damgala( $id );
			odak_fk_birak( $id );
			odak_fk_kuyruktan_cikar( $id );
			$n++;
		}
		if ( ( microtime( true ) - $basla ) >= $butce ) { break; }
	}
	$kalan = count( odak_fk_kuyruk() );
	odak_fk_log( sprintf( '%d fotograf islendi, %d kaldi, %.1f sn', $n, $kalan, microtime( true ) - $basla ) );
	if ( $kalan ) { wp_schedule_single_event( time() + 20, 'odak_fk_isle_kuyruk' ); }
}

/* İlan kaydedilince galerisindeki fotoğraflar kuyruğa girer ----------------- */
function odak_fk_ilani_sirala( $ilan_id ) {
	if ( 'ilan' !== get_post_type( $ilan_id ) ) { return; }
	if ( function_exists( 'odak_gorseller' ) ) { odak_fk_kuyruga_ekle( odak_gorseller( $ilan_id ) ); }
}
add_action( 'save_post_ilan', 'odak_fk_ilani_sirala', 20 );
add_action( 'odak_ilan_kaydedildi', 'odak_fk_ilani_sirala', 20 );

/* Damgalama ---------------------------------------------------------------- */
/**
 * Kayıtlı boyutları silip yeniden ürettirir.
 * WordPress var olan boyut kayıtlarını koruduğu için, "large" ölçüsü 1600'e
 * çıkarıldığında eski 1024'lük kayıt olduğu gibi kalıyor; bu onu tazeler.
 */
function odak_fk_boyutlari_tazele( $att_id, $dosya ) {
	if ( ! function_exists( 'wp_create_image_subsizes' ) ) { return false; }
	$ust = wp_get_attachment_metadata( $att_id );
	if ( is_array( $ust ) ) {
		$ust['sizes'] = array();
		wp_update_attachment_metadata( $att_id, $ust );
	}
	$yeni = wp_create_image_subsizes( $dosya, $att_id );
	if ( is_array( $yeni ) ) { wp_update_attachment_metadata( $att_id, $yeni ); }
	update_post_meta( $att_id, '_odak_fk_boyut', time() );
	return true;
}

function odak_fk_damgala( $att_id ) {
	$att_id = (int) $att_id;

	/* Bir kerelik onarım: eşzamanlı yazma yüzünden bozulmuş olabilecek
	   fotoğraflar temiz yedekten geri konur, sonra baştan işlenir. */
	if ( ! get_post_meta( $att_id, '_odak_fk_v2', true ) ) {
		if ( odak_fk_yedekten_dondur( $att_id ) ) { odak_fk_log( "$att_id yedekten geri konuldu" ); }
		update_post_meta( $att_id, '_odak_fk_v2', 1 );
	}

	$damgali = (bool) get_post_meta( $att_id, '_odak_fk_damga', true );
	$boyutlu = (bool) get_post_meta( $att_id, '_odak_fk_boyut', true );

	// Danışman portresi: filigran yok, yalnızca küçük kopyaları üretilir.
	if ( odak_fk_yalin_mi( $att_id ) ) {
		if ( ! get_post_meta( $att_id, '_odak_fk_yalin', true ) ) {
			$d = get_attached_file( $att_id );
			if ( $d && file_exists( $d ) ) {
				$onceKB = (int) round( (int) @filesize( $d ) / 1024 );
				odak_fk_boyutlari_tazele( $att_id, $d );
				odak_fk_log( "$att_id danisman portresi: boyutlar uretildi ({$onceKB} KB asil)" );
			}
			update_post_meta( $att_id, '_odak_fk_yalin', time() );
		}
		return true;
	}

	// Kat planı: filigran basılmaz; daha önce basıldıysa geri alınır.
	if ( odak_fk_plan_mi( $att_id ) ) {
		if ( $damgali ) {
			odak_fk_geri_al( $att_id );
			odak_fk_log( "$att_id kat plani: filigran kaldirildi" );
		}
		update_post_meta( $att_id, '_odak_fk_plan', time() );
		return true;
	}

	if ( odak_fk_bitti_mi( $att_id ) ) { return true; }
	if ( ! odak_fk_uygun_mu( $att_id ) ) { odak_fk_log( "$att_id atlandi: uygun degil" ); return false; }

	// PNG yüklenmiş fotoğrafları önce JPEG'e çevir (kat planları hariç).
	if ( ! get_post_meta( $att_id, '_odak_fk_jpeg', true ) ) { odak_fk_jpege_cevir( $att_id ); }

	// Zaten damgalı: ikinci kez damgalanmaz, gerekiyorsa yalnızca boyutları tazelenir.
	if ( $damgali ) {
		if ( ! get_post_meta( $att_id, '_odak_fk_boyut', true ) ) {
			$d = get_attached_file( $att_id );
			if ( $d && file_exists( $d ) ) { odak_fk_boyutlari_tazele( $att_id, $d ); }
		}
		return true;
	}
	unset( $boyutlu );

	$dosya = get_attached_file( $att_id );
	if ( ! $dosya || ! file_exists( $dosya ) ) { odak_fk_log( "$att_id atlandi: dosya yok ($dosya)" ); return false; }
	if ( ! function_exists( 'imagecreatetruecolor' ) ) { odak_fk_log( "$att_id atlandi: GD yok" ); return false; }

	wp_raise_memory_limit( 'image' );

	// 1) Damgasız yedek
	$rel   = get_post_meta( $att_id, '_wp_attached_file', true );
	$hedef = trailingslashit( odak_fk_temiz_kok() ) . $rel;
	if ( ! file_exists( $hedef ) ) {
		if ( ! odak_fk_klasor_hazirla( dirname( $hedef ) ) ) { odak_fk_log( "$att_id atlandi: yedek klasoru acilamadi" ); return false; }
		if ( ! @copy( $dosya, $hedef ) ) { odak_fk_log( "$att_id atlandi: yedek kopyalanamadi" ); return false; }
	}

	// 2) Filigranı bas
	if ( ! odak_fk_izi_bas( $dosya ) ) { odak_fk_log( "$att_id atlandi: iz basilamadi" ); return false; }

	// 3) Telif künyesi
	odak_fk_kunye_yaz( $dosya );

	// 4) Boyutları yeniden üret
	odak_fk_boyutlari_tazele( $att_id, $dosya );

	update_post_meta( $att_id, '_odak_fk_damga', time() );
	update_post_meta( $att_id, '_odak_fk_temiz', $rel );
	return true;
}

function odak_fk_resim_ac( $dosya, &$tip ) {
	$bilgi = @getimagesize( $dosya );
	if ( ! $bilgi ) { odak_fk_log( 'acilamadi: getimagesize basarisiz ' . basename( $dosya ) ); return null; }
	$tip = $bilgi[2];
	$im  = null;
	if ( IMAGETYPE_JPEG === $tip ) { $im = @imagecreatefromjpeg( $dosya ); }
	if ( IMAGETYPE_PNG === $tip ) { $im = @imagecreatefrompng( $dosya ); }
	if ( ! $im && in_array( $tip, array( IMAGETYPE_JPEG, IMAGETYPE_PNG ), true ) ) {
		$ham = @file_get_contents( $dosya );
		if ( $ham ) { $im = @imagecreatefromstring( $ham ); }
		if ( ! $im ) {
			odak_fk_log( sprintf(
				'acilamadi: %s tip=%d %dx%d bits=%s kanal=%s boyut=%d',
				basename( $dosya ), $tip, $bilgi[0], $bilgi[1],
				isset( $bilgi['bits'] ) ? $bilgi['bits'] : '?',
				isset( $bilgi['channels'] ) ? $bilgi['channels'] : '?',
				(int) @filesize( $dosya )
			) );
			return null;
		}
	}
	if ( $im && function_exists( 'imagepalettetotruecolor' ) && ! imageistruecolor( $im ) ) {
		imagepalettetotruecolor( $im );
	}
	if ( $im ) { return $im; }
	return null;
}

/** Filigranın geleceği alanın ortalama parlaklığı (0-255). */
function odak_fk_parlaklik( $im, $x, $y, $w, $h ) {
	$ow = imagesx( $im );
	$oh = imagesy( $im );
	$x  = max( 0, min( $ow - 1, $x ) );
	$y  = max( 0, min( $oh - 1, $y ) );
	$w  = max( 1, min( $ow - $x, $w ) );
	$h  = max( 1, min( $oh - $y, $h ) );
	$kucuk = imagecreatetruecolor( 12, 8 );
	imagecopyresampled( $kucuk, $im, 0, 0, $x, $y, 12, 8, $w, $h );
	$top = 0;
	for ( $i = 0; $i < 12; $i++ ) {
		for ( $j = 0; $j < 8; $j++ ) {
			$c    = imagecolorat( $kucuk, $i, $j );
			$top += 0.2126 * ( ( $c >> 16 ) & 0xFF ) + 0.7152 * ( ( $c >> 8 ) & 0xFF ) + 0.0722 * ( $c & 0xFF );
		}
	}
	imagedestroy( $kucuk );
	return $top / 96;
}

/** Yumuşak hale katmanı üretir (izin şeklinde, verilen renkte, bulanık). */
function odak_fk_hale( $iz, $w, $h, $renk ) {
	$pay = max( 6, (int) ( $w * 0.06 ) );
	$kw  = $w + $pay * 2;
	$kh  = $h + $pay * 2;
	$olc = max( 1, (int) round( $kw / 220 ) ); // bulanıklık için küçült
	$sw  = max( 8, (int) ( $kw / $olc ) );
	$sh  = max( 8, (int) ( $kh / $olc ) );

	$k = imagecreatetruecolor( $sw, $sh );
	imagealphablending( $k, false );
	imagesavealpha( $k, true );
	imagefill( $k, 0, 0, imagecolorallocatealpha( $k, 0, 0, 0, 127 ) );
	imagealphablending( $k, true );
	imagecopyresampled( $k, $iz, (int) ( $pay / $olc ), (int) ( $pay / $olc ), 0, 0, (int) ( $w / $olc ), (int) ( $h / $olc ), imagesx( $iz ), imagesy( $iz ) );

	// izin rengini hale rengiyle değiştir, alfayı koru
	for ( $i = 0; $i < $sw; $i++ ) {
		for ( $j = 0; $j < $sh; $j++ ) {
			$c = imagecolorat( $k, $i, $j );
			$a = ( $c >> 24 ) & 0x7F;
			if ( 127 === $a ) { continue; }
			imagesetpixel( $k, $i, $j, imagecolorallocatealpha( $k, $renk[0], $renk[1], $renk[2], $a ) );
		}
	}
	for ( $t = 0; $t < 7; $t++ ) { imagefilter( $k, IMG_FILTER_GAUSSIAN_BLUR ); }

	$b = imagecreatetruecolor( $kw, $kh );
	imagealphablending( $b, false );
	imagesavealpha( $b, true );
	imagefill( $b, 0, 0, imagecolorallocatealpha( $b, 0, 0, 0, 127 ) );
	imagecopyresampled( $b, $k, 0, 0, 0, 0, $kw, $kh, $sw, $sh );
	imagedestroy( $k );
	return array( $b, $pay );
}

function odak_fk_izi_bas( $dosya ) {
	$a   = odak_fk_ayar();
	$tip = 0;
	$im  = odak_fk_resim_ac( $dosya, $tip );
	if ( ! $im ) { return false; }

	$W = imagesx( $im );
	$H = imagesy( $im );
	$lw = max( 60, (int) round( $W * $a['oran'] ) );

	// Önce ölçüyü bilmek için izi aç
	$kaynak = ODAK_FK_DIZIN . 'iz-lacivert.png';
	$deneme = @imagecreatefrompng( $kaynak );
	if ( ! $deneme ) { imagedestroy( $im ); return false; }
	$lh = max( 1, (int) round( imagesy( $deneme ) * $lw / imagesx( $deneme ) ) );
	imagedestroy( $deneme );

	$x = (int) round( ( $W - $lw ) / 2 );
	$y = (int) round( $H - $lh - $H * $a['dip'] );

	$parlak  = odak_fk_parlaklik( $im, $x, $y, $lw, $lh );
	$beyaz   = $parlak < $a['esik'];
	$iz_yol  = ODAK_FK_DIZIN . ( $beyaz ? 'iz-beyaz.png' : 'iz-lacivert.png' );
	$hale_rk = $beyaz ? array( 6, 11, 41 ) : array( 255, 255, 255 );

	$iz = @imagecreatefrompng( $iz_yol );
	if ( ! $iz ) { imagedestroy( $im ); return false; }
	imagealphablending( $iz, false );
	imagesavealpha( $iz, true );

	imagealphablending( $im, true );

	if ( $a['hale'] ) {
		list( $hale, $pay ) = odak_fk_hale( $iz, $lw, $lh, $hale_rk );
		imagecopy( $im, $hale, $x - $pay, $y - $pay, 0, 0, imagesx( $hale ), imagesy( $hale ) );
		imagedestroy( $hale );
	}

	imagecopyresampled( $im, $iz, $x, $y, 0, 0, $lw, $lh, imagesx( $iz ), imagesy( $iz ) );
	imagedestroy( $iz );

	if ( IMAGETYPE_PNG === $tip ) { imagesavealpha( $im, true ); }
	$ok = odak_fk_guvenli_yaz( $im, $dosya, IMAGETYPE_PNG === $tip, (int) $a['kalite'] );
	if ( ! $ok ) { odak_fk_log( 'yazilamadi: ' . basename( $dosya ) . ' tip=' . $tip ); }
	imagedestroy( $im );
	return (bool) $ok;
}

/* IPTC telif künyesi (yalnızca JPEG) --------------------------------------- */
function odak_fk_kunye_yaz( $dosya ) {
	if ( ! function_exists( 'iptcembed' ) ) { return false; }
	$bilgi = @getimagesize( $dosya );
	if ( ! $bilgi || IMAGETYPE_JPEG !== $bilgi[2] ) { return false; }

	$firma  = 'Odak Emlak Danışmanlık';
	$uyari  = '© ' . gmdate( 'Y' ) . ' ' . $firma . '. Tüm hakları saklıdır. İzinsiz kullanılamaz.';
	$alan   = array(
		'2#080' => $firma,                                   // Byline
		'2#085' => 'Emlak Danışmanlığı',                     // Byline title
		'2#110' => $firma,                                   // Credit
		'2#115' => 'odakemlak.com.tr',                       // Source
		'2#116' => $uyari,                                   // Copyright notice
		'2#120' => $firma . ' portföy fotoğrafı',            // Caption
	);

	$veri = '';
	foreach ( $alan as $etiket => $deger ) {
		$parca = explode( '#', $etiket );
		$kayit = (int) $parca[0];
		$no    = (int) $parca[1];
		$deger = (string) $deger;
		$uz    = strlen( $deger );
		if ( $uz > 0x7FFF ) { continue; }
		$veri .= chr( 0x1C ) . chr( $kayit ) . chr( $no ) . chr( $uz >> 8 ) . chr( $uz & 0xFF ) . $deger;
	}
	$yeni = @iptcembed( $veri, $dosya );
	if ( false === $yeni ) { return false; }
	return (bool) @file_put_contents( $dosya, $yeni );
}

/* Damgasız kopyaya erişim (katalog için) ----------------------------------- */
function odak_fk_temiz_var_mi( $att_id ) {
	$rel = get_post_meta( $att_id, '_odak_fk_temiz', true );
	return $rel && file_exists( trailingslashit( odak_fk_temiz_kok() ) . $rel );
}

/**
 * Damgasız kopyanın URL'si. Yoksa normal URL'ye düşer.
 * Oturum açmamış ziyaretçiye damgasız dosya verilmez.
 */
function odak_fk_temiz_url( $att_id, $en = 1600 ) {
	$varsayilan = wp_get_attachment_image_url( $att_id, 'large' );
	if ( ! is_user_logged_in() || ! odak_fk_temiz_var_mi( $att_id ) ) { return $varsayilan; }

	$rel  = get_post_meta( $att_id, '_odak_fk_temiz', true );
	$kok  = trailingslashit( odak_fk_temiz_kok() );
	$kaynak = $kok . $rel;

	$uzanti = pathinfo( $rel, PATHINFO_EXTENSION );
	/* Katalog kopyası fotoğraflarda JPEG olur: PNG fotoğraf gereksiz ağır.
	   Kat planları çizgileri keskin kalsın diye PNG bırakılır. */
	$cikis  = ( 'png' === strtolower( $uzanti ) && ! odak_fk_plan_mi( $att_id ) ) ? 'jpg' : $uzanti;
	$kucuk  = preg_replace( '/\.' . preg_quote( $uzanti, '/' ) . '$/', '-' . (int) $en . '.' . $cikis, $rel );
	$kyol   = $kok . $kucuk;

	if ( ! file_exists( $kyol ) ) {
		$tip = 0;
		$im  = odak_fk_resim_ac( $kaynak, $tip );
		if ( ! $im ) { return $varsayilan; }
		$W = imagesx( $im );
		$H = imagesy( $im );
		if ( $W > $en ) {
			$nh  = (int) round( $H * $en / $W );
			$yen = imagecreatetruecolor( $en, $nh );
			imagecopyresampled( $yen, $im, 0, 0, 0, 0, $en, $nh, $W, $H );
			imagedestroy( $im );
			$im = $yen;
		}
		odak_fk_klasor_hazirla( dirname( $kyol ) );
		if ( 'png' === $cikis ) {
			imagepng( $im, $kyol, 6 );
		} else {
			$duz = imagecreatetruecolor( imagesx( $im ), imagesy( $im ) );
			imagefill( $duz, 0, 0, imagecolorallocate( $duz, 255, 255, 255 ) );
			imagecopy( $duz, $im, 0, 0, 0, 0, imagesx( $im ), imagesy( $im ) );
			imagejpeg( $duz, $kyol, 92 );
			imagedestroy( $duz );
		}
		imagedestroy( $im );
	}
	return file_exists( $kyol ) ? trailingslashit( odak_fk_temiz_kok( false ) ) . $kucuk : $varsayilan;
}

/* Geri alma ---------------------------------------------------------------- */
function odak_fk_geri_al( $att_id ) {
	$rel = get_post_meta( $att_id, '_odak_fk_temiz', true );
	if ( ! $rel ) { return false; }
	$yedek = trailingslashit( odak_fk_temiz_kok() ) . $rel;
	if ( ! file_exists( $yedek ) ) { return false; }
	/* Yedek hangi biçimdeyse ona döneriz: arada PNG'den JPEG'e çevrilmiş
	   olabilir, o yüzden dosya yolu da yedeğinkine ayarlanır. */
	$u     = wp_upload_dir();
	$dosya = trailingslashit( $u['basedir'] ) . $rel;
	if ( ! wp_mkdir_p( dirname( $dosya ) ) ) { return false; }
	if ( ! @copy( $yedek, $dosya ) ) { return false; }
	update_post_meta( $att_id, '_wp_attached_file', $rel );
	$mime = wp_check_filetype( $dosya );
	if ( ! empty( $mime['type'] ) ) { wp_update_post( array( 'ID' => $att_id, 'post_mime_type' => $mime['type'] ) ); }
	delete_post_meta( $att_id, '_odak_fk_jpeg' );
	odak_fk_kucukleri_uret( $att_id, $dosya );
	delete_post_meta( $att_id, '_odak_fk_damga' );
	return true;
}

/* Kopyalamayı zorlaştıran ön yüz betiği ------------------------------------ */
add_action( 'wp_enqueue_scripts', function () {
	$css = '.ph img,.hakk-foto img,#anaGorsel{-webkit-touch-callout:none;-webkit-user-select:none;user-select:none;-webkit-user-drag:none}';
	wp_register_style( 'odak-fk', false, array(), ODAK_FK_VER );
	wp_enqueue_style( 'odak-fk' );
	wp_add_inline_style( 'odak-fk', $css );

	$js = <<<'JS'
(function(){
 var sec='.ph,.hakk-foto,.galeri,#anaGorsel,figure';
 function korumali(h){ return h && (h.tagName==='IMG') && h.closest(sec); }
 document.addEventListener('contextmenu',function(e){ if(korumali(e.target)){ e.preventDefault(); } },false);
 document.addEventListener('dragstart',function(e){ if(e.target&&e.target.tagName==='IMG'){ e.preventDefault(); } },false);
})();
JS;
	wp_register_script( 'odak-fk', '', array(), ODAK_FK_VER, true );
	wp_enqueue_script( 'odak-fk' );
	wp_add_inline_script( 'odak-fk', $js );
}, 20 );

/* Yönetim ekranı ------------------------------------------------------------ */
add_action( 'admin_menu', function () {
	add_submenu_page( 'upload.php', 'Fotoğraf Koruma', 'Fotoğraf Koruma', 'manage_options', 'odak-fk', 'odak_fk_ekran' );
} );

function odak_fk_tum_ilan_gorselleri() {
	$idler = array();
	$ilanlar = get_posts( array( 'post_type' => 'ilan', 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'numberposts' => -1, 'fields' => 'ids' ) );
	foreach ( $ilanlar as $i ) {
		if ( function_exists( 'odak_gorseller' ) ) { $idler = array_merge( $idler, odak_gorseller( $i ) ); }
	}
	return array_values( array_unique( array_filter( array_map( 'intval', $idler ) ) ) );
}

function odak_fk_ekran() {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Yetkiniz yok.' ); }

	if ( isset( $_POST['odak_fk_is'] ) && check_admin_referer( 'odak_fk' ) ) {
		$is = sanitize_text_field( wp_unslash( $_POST['odak_fk_is'] ) );
		if ( 'sirala' === $is ) {
			odak_fk_kuyruga_ekle( odak_fk_tum_ilan_gorselleri() );
			echo '<div class="notice notice-success"><p>Damgalanmamış fotoğraflar kuyruğa alındı.</p></div>';
		} elseif ( 'simdi' === $is ) {
			odak_fk_kuyrugu_calistir( 20.0 );
			echo '<div class="notice notice-success"><p>Bir tur işlendi.</p></div>';
		} elseif ( 'geri' === $is ) {
			$n = 0;
			foreach ( odak_fk_tum_ilan_gorselleri() as $id ) { if ( odak_fk_geri_al( $id ) ) { $n++; } }
			update_option( 'odak_fk_kuyruk', array(), false );
			echo '<div class="notice notice-warning"><p>' . (int) $n . ' fotoğraf damgasız hâline döndürüldü.</p></div>';
		}
	}

	$tum   = odak_fk_tum_ilan_gorselleri();
	$bitti = 0;
	$plan  = 0;
	foreach ( $tum as $id ) {
		if ( get_post_meta( $id, '_odak_fk_plan', true ) ) { $plan++; continue; }
		if ( get_post_meta( $id, '_odak_fk_damga', true ) ) { $bitti++; }
	}
	$kuyruk = count( odak_fk_kuyruk() );
	?>
	<div class="wrap">
		<h1>Fotoğraf Koruma</h1>
		<p>İlan fotoğraflarına alt ortaya logolu filigran basılır. Damgasız asıl dosyalar ayrı bir klasörde saklanır; katalog onları kullanır.</p>
		<table class="widefat striped" style="max-width:520px">
			<tbody>
			<tr><td>İlan fotoğrafı</td><td><strong><?php echo (int) count( $tum ); ?></strong></td></tr>
			<tr><td>Damgalanmış</td><td><strong><?php echo (int) $bitti; ?></strong></td></tr>
			<tr><td>Kat planı (damgalanmaz)</td><td><strong><?php echo (int) $plan; ?></strong></td></tr>
			<tr><td>Kuyrukta bekleyen</td><td><strong><?php echo (int) $kuyruk; ?></strong></td></tr>
			</tbody>
		</table>
		<form method="post" style="margin-top:18px">
			<?php wp_nonce_field( 'odak_fk' ); ?>
			<button class="button button-primary" name="odak_fk_is" value="sirala">Damgalanmamışları kuyruğa al</button>
			<button class="button" name="odak_fk_is" value="simdi">Şimdi bir tur işle</button>
			<button class="button" name="odak_fk_is" value="geri" onclick="return confirm('Tüm ilan fotoğrafları damgasız hâline döndürülecek. Emin misiniz?')">Filigranları geri al</button>
		</form>
	</div>
	<?php
}

/* Kurulum / kaldırma -------------------------------------------------------- */
/** Galeri fotoğrafları 1600 px'e çıkarılır (WordPress "large" ölçüsü). */
function odak_fk_olcuyu_buyut() {
	$en = (int) get_option( 'large_size_w' );
	if ( $en >= 1600 ) { return false; }
	update_option( 'odak_fk_eski_large', array( $en, (int) get_option( 'large_size_h' ) ), false );
	update_option( 'large_size_w', 1600 );
	update_option( 'large_size_h', 1600 );
	return true;
}

register_activation_hook( __FILE__, function () {
	odak_fk_klasor_hazirla( odak_fk_temiz_kok() );
	odak_fk_olcuyu_buyut();
	$y = odak_fk_yalin_gorseller();
	if ( function_exists( 'odak_gorseller' ) ) {
		$g = odak_fk_tum_ilan_gorselleri();
		odak_fk_log( 'kurulum: ' . count( $g ) . ' ilan gorseli, ' . count( $y ) . ' danisman portresi' );
		odak_fk_kuyruga_ekle( array_merge( $g, $y ) );
	} else {
		odak_fk_log( 'kurulum: odak_gorseller yok' );
		odak_fk_kuyruga_ekle( $y );
	}
} );

register_deactivation_hook( __FILE__, function () {
	$z = wp_next_scheduled( 'odak_fk_isle_kuyruk' );
	if ( $z ) { wp_unschedule_event( $z, 'odak_fk_isle_kuyruk' ); }
} );
