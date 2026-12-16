<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'ODAK_FORM', 'https://form.jotform.com/263175197734062' );
require_once get_template_directory() . '/inc/talep.php';
require_once get_template_directory() . '/inc/cikis.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	// İlan fotoğrafları 1600 px'e kadar servis edilebilsin.
	global $content_width;
	$content_width = 1600;
}, 20 );

/**
 * WordPress, gösterilecek görselleri "içerik genişliği" sınırına kırpar ve bu
 * sınır burada 1024 olarak geliyordu; ilan fotoğrafları bu yüzden 1024 px'te
 * kalıyordu. Sınırı 1600'e çıkarıyoruz.
 */
add_filter( 'editor_max_image_size', function ( $boyut ) {
	return array( 1600, 1600 );
}, 20 );

/**
 * İlanlar site haritasına girsin. Jetpack site haritasına varsayılan olarak
 * yalnızca yazı ve sayfaları koyuyor; ilanlar dışarıda kalınca Google onları
 * ancak portföy sayfasındaki bağlantılardan bulabiliyordu.
 */
add_filter( 'jetpack_sitemap_post_types', function ( $tipler ) {
	$tipler = (array) $tipler;
	if ( ! in_array( 'ilan', $tipler, true ) ) { $tipler[] = 'ilan'; }
	return $tipler;
} );
/**
 * Jetpack'in fotoğraf görüntüleyicisi (Carousel) portföy sayfasında yükleniyor,
 * 90 KB yer tutuyor ve içinde "Görseli indir" düğmesi taşıyor. Site kendi
 * galerisini kullandığı için gerekmiyor.
 */
add_filter( 'jetpack_active_modules', function ( $moduller ) {
	return array_values( array_diff( (array) $moduller, array( 'carousel' ) ) );
}, 99 );

/**
 * Paylaşım görseli. Kendi fotoğrafı olan ilanlara ve yazılara dokunulmaz;
 * yalnızca 150x150 logoya düşen sayfalar için 1200x630 görsel konur, yoksa
 * WhatsApp ve Facebook önizlemede küçük bir kutu çıkıyor.
 */
define( 'ODAK_PAYLASIM_ID', 787 );
add_filter( 'jetpack_open_graph_tags', function ( $etiket ) {
	$en = isset( $etiket['og:image:width'] ) ? (int) $etiket['og:image:width'] : 0;
	if ( $en >= 600 ) { return $etiket; }
	$src = wp_get_attachment_image_url( (int) apply_filters( 'odak_paylasim_id', ODAK_PAYLASIM_ID ), 'full' );
	if ( ! $src ) { return $etiket; }
	$etiket['og:image']        = $src;
	$etiket['og:image:width']  = 1200;
	$etiket['og:image:height'] = 630;
	$etiket['og:image:alt']    = 'Odak Emlak Danışmanlık';
	$etiket['twitter:image']   = $src;
	$etiket['twitter:card']    = 'summary_large_image';
	return $etiket;
}, 999 );

/** Bulunamayan sayfanın başlığı İngilizce geliyordu. */
add_filter( 'document_title_parts', function ( $parca ) {
	if ( is_404() ) { $parca['title'] = 'Sayfa bulunamadı'; }
	return $parca;
} );

/** Portföy arşivinde canonical etiketi yoktu. */
add_action( 'wp_head', function () {
	if ( ! is_post_type_archive( 'ilan' ) ) { return; }
	$u = get_post_type_archive_link( 'ilan' );
	if ( $u ) { echo '<link rel="canonical" href="' . esc_url( $u ) . '">' . "\n"; }
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'odak-font', 'https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Manrope:wght@400;600&display=swap', array(), null );
	wp_enqueue_style( 'odak', get_stylesheet_uri(), array(), '2.12.1' );
} );
/* Gereksiz yükleri kaldır: emoji ve blok kütüphanesi stilleri */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );
add_action( 'wp_enqueue_scripts', function () {
	if ( is_front_page() || is_post_type_archive( 'ilan' ) || is_singular( 'ilan' ) ) { wp_dequeue_style( 'wp-block-library' ); wp_dequeue_style( 'global-styles' ); wp_dequeue_style( 'classic-theme-styles' ); }
}, 100 );

/* Tema ilk açıldığında sayfaları ve ana sayfa ayarını oluştur */
add_action( 'after_switch_theme', function () {
	$sayfalar = array( 'ana-sayfa' => 'Ana Sayfa', 'ekibimiz' => 'Ekibimiz', 'bulten' => 'Emlak Bülteni', 'hakkimizda' => 'Hakkımızda', 'iletisim' => 'İletişim' );
	$id = array();
	foreach ( $sayfalar as $slug => $baslik ) {
		$p = get_page_by_path( $slug );
		$id[ $slug ] = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $baslik, 'post_name' => $slug ) );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $id['ana-sayfa'] );
	update_option( 'page_for_posts', $id['bulten'] );
	flush_rewrite_rules();
} );

function odak_iletisim() {
	return array(
		'adres'   => array( 'Adres', "Cem Sokak 21/3\nModa, Kadıköy / İstanbul" ),
		'telefon' => array( 'Telefon', '0216 450 22 50' ),
		'eposta'  => array( 'E-posta', 'info@odakemlak.com.tr' ),
		'saat'    => array( 'Çalışma saatleri', "Pazartesi – Cumartesi: 09.30 – 19.00\nPazar: kapalı" ),
		'lat'     => array( 'Harita: enlem', '40.983814' ),
		'lng'     => array( 'Harita: boylam', '29.025188' ),
	);
}
function odak_i( $k ) {
	$v = odak_iletisim();
	$m = trim( (string) get_theme_mod( 'odaki_' . $k, '' ) );
	return '' !== $m ? $m : ( isset( $v[ $k ] ) ? $v[ $k ][1] : '' );
}
function odak_tel_link() {
	$t = preg_replace( '/[^0-9]/', '', odak_i( 'telefon' ) );
	if ( 10 === strlen( $t ) ) { $t = '0' . $t; }
	return '+9' . $t;
}
function odak_harita_link() {
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( odak_i( 'lat' ) . ',' . odak_i( 'lng' ) );
}
function odak_url( $slug ) { return 'portfoy' === $slug ? ( get_post_type_archive_link( 'ilan' ) ?: home_url( '/portfoy/' ) ) : home_url( '/' . $slug . '/' ); }
function odak_menu() {
	$aktif = is_front_page() ? 'ana' : ( ( is_post_type_archive( 'ilan' ) || is_singular( 'ilan' ) ) ? 'portfoy' : ( ( is_home() || is_singular( 'post' ) ) ? 'bulten' : ( is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '' ) ) );
	$m = array( 'ana' => array( 'Ana Sayfa', home_url( '/' ) ), 'portfoy' => array( 'Portföyümüz', odak_url( 'portfoy' ) ), 'ekibimiz' => array( 'Ekibimiz', odak_url( 'ekibimiz' ) ), 'bulten' => array( 'Emlak Bülteni', odak_url( 'bulten' ) ), 'hakkimizda' => array( 'Hakkımızda', odak_url( 'hakkimizda' ) ), 'iletisim' => array( 'İletişim', odak_url( 'iletisim' ) ) );
	foreach ( $m as $k => $v ) { echo '<a href="' . esc_url( $v[1] ) . '"' . ( $k === $aktif ? ' class="on" aria-current="page"' : '' ) . '>' . esc_html( $v[0] ) . '</a>'; }
}
/* Ana sayfa metinleri: Görünüm > Özelleştir > Ana sayfa metinleri. Tema güncellense de korunur. */
function odak_metinler() {
	return array(
		'hero_ust'     => array( 'Giriş: üst satır', '40°59′ K · 29°01′ D · MODA, KADIKÖY' ),
		'hero_baslik'  => array( 'Giriş: başlık (yeni satır için Enter, altın italik için *yıldız* arasına alın)', "Moda'da doğru evi,\n*doğru sokakta* buluruz." ),
		'hero_metin'   => array( 'Giriş: alt metin', "Odak Emlak Danışmanlık 2005'ten beri Moda, Bahariye, Yoğurtçu Parkı çevresi ve Bağdat Caddesi'nde satılık ve kiralık konutlarla çalışıyor." ),
		'hero_buton1'  => array( 'Giriş: birinci buton', 'Portföyümüzü inceleyin' ),
		'hero_buton2'  => array( 'Giriş: ikinci buton', 'Aradığınız evi anlatın' ),
		'one_ust'      => array( 'Öne çıkanlar: üst satır', 'Seçilmiş portföylerimiz' ),
		'one_baslik'   => array( 'Öne çıkanlar: başlık', 'Öne çıkan ilanlar' ),
		'one_link'     => array( 'Öne çıkanlar: bağlantı', 'Tüm portföyü görün' ),
		'bolge_ust'    => array( 'Bölgeler: üst satır', 'Çalıştığımız bölgeler' ),
		'bolge_baslik' => array( 'Bölgeler: başlık', 'Dört bölge, tek odak' ),
		'bolge_metin'  => array( 'Bölgeler: metin', 'Bildiğimiz sokaklarda, bildiğimiz binalarda çalışıyoruz.' ),
		'bolge1'       => array( 'Bölgeler: Moda açıklaması', 'Sahil, çay bahçesi, tarihi apartmanlar' ),
		'bolge2'       => array( 'Bölgeler: Bahariye açıklaması', 'Çarşıya ve vapura yürüme mesafesi' ),
		'bolge3'       => array( 'Bölgeler: Yoğurtçu Parkı açıklaması', 'Park cepheli, yeni ve yenilenmiş binalar' ),
		'bolge4'       => array( 'Bölgeler: Bağdat Caddesi açıklaması', 'Geniş metrekareler, site içi yaşam' ),
		'nasil_ust'    => array( 'Nasıl çalışıyoruz: üst satır', 'Nasıl çalışıyoruz' ),
		'nasil_baslik' => array( 'Nasıl çalışıyoruz: başlık', 'Az ilan, çok emek' ),
		'nasil_metin'  => array( 'Nasıl çalışıyoruz: metin', 'Her daireyi kendimiz fotoğraflıyor, ölçülerini kendimiz alıyoruz.' ),
		'nasil_buton'  => array( 'Nasıl çalışıyoruz: buton', 'Bizi tanıyın' ),
		'adim1'        => array( 'Adım 1: başlık', 'Dinleriz' ),
		'adim1_metin'  => array( 'Adım 1: metin', 'Bütçenizi, semt tercihinizi, kat ve oda ihtiyacınızı kısa bir formla alırız.' ),
		'adim2'        => array( 'Adım 2: başlık', 'Eşleştiririz' ),
		'adim2_metin'  => array( 'Adım 2: metin', 'Portföyümüzü kriterlerinize göre süzer, yalnızca uyan daireleri iletiriz.' ),
		'adim3'        => array( 'Adım 3: başlık', 'Gösteririz' ),
		'adim3_metin'  => array( 'Adım 3: metin', 'Binayı, sokağı ve komşuluğu anlatarak yerinde gezdiririz.' ),
		'adim4'        => array( 'Adım 4: başlık', 'Sonuçlandırırız' ),
		'adim4_metin'  => array( 'Adım 4: metin', 'Pazarlıktan tapuya kadar süreci sizinle birlikte yürütürüz.' ),
		'cta_baslik'   => array( 'Alt çağrı: başlık', 'Evinizi satmayı mı düşünüyorsunuz?' ),
		'cta_metin'    => array( 'Alt çağrı: metin', 'Dairenizi görüp güncel satışlara göre fiyat aralığını birlikte belirleyelim.' ),
		'cta_buton'    => array( 'Alt çağrı: buton', 'Ücretsiz ön görüşme' ),
		'alt_metin'    => array( 'Sayfa altı: logonun altındaki metin', "Kadıköy Moda, Bahariye, Yoğurtçu Parkı çevresi ve Bağdat Caddesi'nde satılık ve kiralık konut danışmanlığı." ),
	);
}
function odak_m( $k ) {
	$t = odak_metinler();
	$v = get_theme_mod( 'odak_' . $k, '' );
	return '' !== trim( (string) $v ) ? (string) $v : $t[ $k ][1];
}
/* Başlık: satır sonu ve *altın italik* desteği */
function odak_baslik_html( $s ) { return nl2br( preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', esc_html( $s ) ) ); }
add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'odak_metin', array( 'title' => 'Ana sayfa metinleri', 'priority' => 20 ) );
	$c->add_section( 'odak_foto', array( 'title' => 'Bölge fotoğrafları', 'priority' => 21, 'description' => 'Ana sayfadaki dört bölge kutusunun fotoğrafları. Dikey ya da kare fotoğraflar en iyi sonucu verir. Fotoğraf seçilmezse kutu düz lacivert kalır.' ) );
	foreach ( array( 1 => 'Moda', 2 => 'Bahariye', 3 => 'Yoğurtçu Parkı', 4 => 'Bağdat Caddesi' ) as $i => $ad ) {
		$c->add_setting( 'odak_bolge' . $i . '_foto', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$c->add_control( new WP_Customize_Media_Control( $c, 'odak_bolge' . $i . '_foto', array( 'label' => $ad, 'section' => 'odak_foto', 'mime_type' => 'image' ) ) );
	}
	$c->add_section( 'odak_iletisim', array( 'title' => 'İletişim bilgileri', 'priority' => 22, 'description' => 'Bu bilgiler İletişim sayfasında ve sayfa altında görünür. Harita iğnesinin yeri enlem ve boylam ile belirlenir.' ) );
	foreach ( odak_iletisim() as $k => $t ) {
		$c->add_setting( 'odaki_' . $k, array( 'default' => '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$c->add_control( 'odaki_' . $k, array( 'label' => $t[0], 'description' => 'Boş bırakırsanız: ' . str_replace( "\n", ' / ', $t[1] ), 'section' => 'odak_iletisim', 'type' => in_array( $k, array( 'adres', 'saat' ), true ) ? 'textarea' : 'text' ) );
	}
	foreach ( odak_metinler() as $k => $t ) {
		$c->add_setting( 'odak_' . $k, array( 'default' => '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$c->add_control( 'odak_' . $k, array( 'label' => $t[0], 'description' => 'Boş bırakırsanız: ' . $t[1], 'section' => 'odak_metin', 'type' => 'textarea' ) );
	}
} );
function odak_ikon( $ad ) {
	$yol = array(
		'whatsapp' => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.6 14.1c-.2.7-1.300 1.200-1.900 1.300-.5.1-1.100.1-1.800-.1-1.700-.6-3.100-1.600-4.300-3-.9-1-1.600-2.100-1.900-3.300-.2-.9.1-1.800.8-2.400.2-.2.5-.3.8-.3h.5c.2 0 .4.1.5.4l.8 1.900c.1.2.1.4 0 .6l-.7.9c-.1.2-.1.3 0 .5.7 1.200 1.700 2.100 3 2.700.2.1.4.1.5-.1l.8-1c.2-.2.4-.2.6-.1l1.900.9c.2.1.4.2.4.4.1.2.1.5 0 .7z"/>',
		'facebook' => '<path d="M13.4 21.5v-7.9h2.6l.4-3.1h-3V8.600c0-.9.3-1.500 1.600-1.500h1.600V4.300c-.3 0-1.200-.1-2.300-.1-2.300 0-3.900 1.400-3.900 4v2.300H7.800v3.100h2.600v7.900z"/>',
		'x'        => '<path d="M17.700 3h3.200l-7 8 8.200 10h-6.400l-5-6.200L4.900 21H1.700l7.500-8.500L1.400 3H8l4.500 5.700zm-1.100 16.100h1.800L6.900 4.800H5z"/>',
		'eposta'   => '<path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" d="M3 5.500h18v13H3zM3.500 6l8.500 7 8.500-7"/>',
		'link'     => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M10 14a4 4 0 0 0 5.700 0l3-3a4 4 0 0 0-5.700-5.700l-1 1M14 10a4 4 0 0 0-5.700 0l-3 3a4 4 0 0 0 5.700 5.700l1-1"/>',
		'katalog'  => '<path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round" d="M6 3h8l4 4v14H6zM14 3v4h4M9 12h6M9 15.500h6M9 8.500h2"/>',
	);
	return '<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">' . $yol[ $ad ] . '</svg>';
}
function odak_logo() { return '<img src="' . esc_url( get_template_directory_uri() . '/assets/logo.png' ) . '" alt="Odak Emlak Danışmanlık" width="400" height="270">'; }
function odak_cta( $baslik, $metin, $buton, $url ) {
	echo '<section class="sec band cta-band"><div class="wrap"><div class="stack"><h2>' . esc_html( $baslik ) . '</h2><p class="lead">' . esc_html( $metin ) . '</p></div><a class="btn" href="' . esc_url( $url ) . '">' . esc_html( $buton ) . '</a></div></section>';
}
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'odak_kart' ) ) { echo '<div class="notice notice-warning"><p>Odak Emlak teması için <strong>Odak Portföy</strong> eklentisini etkinleştirin.</p></div>'; }
} );

/* Çıkış sayfası arama motorlarında görünmesin */
add_action( 'wp_head', function () { if ( is_page( 'cikis' ) ) { echo '<meta name="robots" content="noindex, follow">' . "\n"; } }, 1 );
