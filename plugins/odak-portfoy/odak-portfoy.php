<?php
/**
 * Plugin Name: Odak Portföy
 * Description: Odak Emlak Danışmanlık ilan ve danışman yönetimi: danışman girişi, otomatik ilan numarası, konum pini, ilan alanları.
 * Version: 2.7.3
 * Author: Odak Emlak Danışmanlık
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'ODAK_PF_VER', '2.7.3' );
require_once __DIR__ . '/katalog.php';
require_once __DIR__ . '/panel.php';

/* ---------- Seçenek listeleri ---------- */
function odak_secenekler() {
	$kat = array( 'Giriş Altı Kot', 'Bodrum Kat', 'Zemin Kat', 'Bahçe Katı', 'Giriş Katı', 'Yüksek Giriş', 'Çatı Katı' );
	$sayi = array();
	for ( $i = 1; $i <= 30; $i++ ) { $kat[] = (string) $i; $sayi[] = (string) $i; }
	$kat[] = '30 ve üzeri'; $sayi[] = '30 ve üzeri';
	return apply_filters( 'odak_secenekler', array(
		'emlak_tipi' => array( 'Konut', 'İş Yeri', 'Arsa', 'Bina', 'Devre Mülk', 'Turistik Tesis' ),
		'islem'      => array( 'Satılık', 'Kiralık' ),
		'konut_turu' => array( 'Daire', 'Rezidans', 'Müstakil Ev', 'Villa', 'Çiftlik Evi', 'Köşk & Konak', 'Yalı', 'Yalı Dairesi', 'Yazlık', 'Kooperatif' ),
		'bolge'      => array( 'Moda', 'Bahariye', 'Yoğurtçu Parkı', 'Bağdat Caddesi', 'Diğer' ),
		'oda'        => array( 'Stüdyo (1+0)', '1+1', '1.5+1', '2+0', '2+1', '2.5+1', '2+2', '3+0', '3+1', '3.5+1', '3+2', '3+3', '4+0', '4+1', '4.5+1', '4.5+2', '4+2', '4+3', '4+4', '5+1', '5+2', '5+3', '5+4', '6+1', '6+2', '6+3', '7+1', '7+2', '7+3', '8+1', '8+2', '8+3', '8+4', '9+1', '9+2', '10 ve üzeri' ),
		'bina_yasi'  => array( '0 (Oturuma Hazır)', '0 (Yapım Aşamasında)', '1', '2', '3', '4', '5', '6-10 arası', '11-15 arası', '16-20 arası', '21-25 arası', '26-30 arası', '31 ve üzeri' ),
		'kat_sayisi' => $sayi,
		'kat'        => $kat,
		'isitma'     => array( 'Yok', 'Soba', 'Doğalgaz Sobası', 'Kat Kaloriferi', 'Merkezi', 'Merkezi (Pay Ölçer)', 'Kombi (Doğalgaz)', 'Kombi (Elektrik)', 'Yerden Isıtma', 'Klima', 'Fancoil Ünitesi', 'Güneş Enerjisi', 'Elektrikli Radyatör', 'Jeotermal', 'Şömine', 'VRV', 'Isı Pompası' ),
		'banyo'      => array( 'Yok', '1', '2', '3', '4', '5', '6', '6 Üzeri' ),
		'mutfak'     => array( 'Açık (Amerikan)', 'Kapalı' ),
		'balkon'     => array( 'Var', 'Yok' ),
		'asansor'    => array( 'Var', 'Yok' ),
		'otopark'    => array( 'Açık Otopark', 'Kapalı Otopark', 'Açık & Kapalı Otopark', 'Yok' ),
		'esyali'     => array( 'Evet', 'Hayır' ),
		'kullanim'   => array( 'Boş', 'Kiracılı', 'Mülk Sahibi' ),
		'kredi'      => array( 'Evet', 'Hayır' ),
		'tapu'       => array( 'Kat Mülkiyeti', 'Kat İrtifakı', 'Arsa Tapulu' ),
		'site_ici'   => array( 'Evet', 'Hayır' ),
		'cephe'      => array( 'Batı', 'Doğu', 'Güney', 'Kuzey' ),
		'ic'         => array( 'ADSL', 'Ahşap Doğrama', 'Akıllı Ev', 'Alarm (Hırsız)', 'Alarm (Yangın)', 'Alaturka Tuvalet', 'Alüminyum Doğrama', 'Amerikan Kapı', 'Ankastre Fırın', 'Barbekü', 'Beyaz Eşya', 'Boyalı', 'Bulaşık Makinesi', 'Buzdolabı', 'Çamaşır Kurutma Makinesi', 'Çamaşır Makinesi', 'Çamaşır Odası', 'Çelik Kapı', 'Duşakabin', 'Duvar Kağıdı', 'Ebeveyn Banyosu', 'Fırın', 'Fiber İnternet', 'Giyinme Odası', 'Gömme Dolap', 'Görüntülü Diyafon', 'Hilton Banyo', 'Intercom Sistemi', 'Isıcam', 'Jakuzi', 'Kapalı / Cam Balkon', 'Kartonpiyer', 'Kiler', 'Klima', 'Küvet', 'Laminat Zemin', 'Mobilya', 'Mutfak (Ankastre)', 'Mutfak Doğalgazı', 'Panjur/Jaluzi', 'Parke Zemin', 'PVC Doğrama', 'Seramik Zemin', 'Set Üstü Ocak', 'Spot Aydınlatma', 'Şömine', 'Teras', 'Termosifon', 'Vestiyer', 'Yüz Tanıma & Parmak İzi' ),
		'dis'        => array( 'Araç Şarj İstasyonu', 'Güneş Paneli', '24 Saat Güvenlik', 'Apartman Görevlisi', 'Buhar Odası', 'Çocuk Oyun Parkı', 'Hidrofor', 'Isı Yalıtımı', 'Jeneratör', 'Kablo TV', 'Kamera Sistemi', 'Köpek Parkı', 'Kreş', 'Müstakil Havuzlu', 'Sauna', 'Ses Yalıtımı', 'Spor Alanı', 'Su Deposu', 'Tenis Kortu', 'Uydu', 'Yangın Merdiveni', 'Yüzme Havuzu (Açık)', 'Yüzme Havuzu (Kapalı)' ),
		'muhit'      => array( 'Alışveriş Merkezi', 'Denize Sıfır', 'Eczane', 'Eğlence Merkezi', 'Göle Sıfır', 'Hastane', 'İlkokul-Ortaokul', 'Lise', 'Market', 'Park', 'Plaj', 'Sağlık Ocağı', 'Semt Pazarı', 'Spor Salonu', 'Şehir Merkezi', 'Üniversite' ),
		'ulasim'     => array( 'Anayol', 'Avrasya Tüneli', 'Boğaz Köprüleri', 'Cadde', 'Deniz Otobüsü', 'Dolmuş', 'E-5', 'Havaalanı', 'İskele', 'Marmaray', 'Metro', 'Metrobüs', 'Minibüs', 'Otobüs Durağı', 'Sahil', 'TEM', 'Tramvay', 'Tren İstasyonu' ),
		'manzara'    => array( 'Boğaz', 'Deniz', 'Doğa', 'Göl', 'Havuz', 'Nehir', 'Park & Yeşil Alan', 'Şehir' ),
		'konut_tipi' => array( 'Ara Kat Dubleks', 'Dubleks', 'En Üst Kat', 'Bahçe Dubleksi', 'Bahçe Katı', 'Çatı Dubleksi', 'Ters Dubleks', 'Tripleks' ),
	) );
}
function odak_adres_verisi() {
	return apply_filters( 'odak_adres_verisi', array(
		'İstanbul' => array(
			'Kadıköy' => array( '19 Mayıs', 'Acıbadem', 'Bostancı', 'Caddebostan', 'Caferağa', 'Dumlupınar', 'Eğitim', 'Erenköy', 'Fenerbahçe', 'Feneryolu', 'Fikirtepe', 'Göztepe', 'Hasanpaşa', 'Koşuyolu', 'Kozyatağı', 'Merdivenköy', 'Osmanağa', 'Rasimpaşa', 'Sahrayıcedit', 'Suadiye', 'Zühtüpaşa' ),
		),
	) );
}
/* Tek seçimli alanlar: anahtar => etiket (formdaki sırayla) */
function odak_alanlar() {
	return array(
		'emlak_tipi' => 'Emlak tipi', 'islem' => 'İşlem', 'konut_turu' => 'Konut türü', 'bolge' => 'Bölge (sitede filtre)',
		'oda' => 'Oda sayısı', 'bina_yasi' => 'Bina yaşı', 'kat_sayisi' => 'Kat sayısı', 'kat' => 'Bulunduğu kat',
		'isitma' => 'Isıtma', 'banyo' => 'Banyo sayısı', 'mutfak' => 'Mutfak', 'balkon' => 'Balkon', 'asansor' => 'Asansör',
		'otopark' => 'Otopark', 'esyali' => 'Eşyalı', 'kullanim' => 'Kullanım durumu', 'kredi' => 'Krediye uygun',
		'tapu' => 'Tapu durumu', 'site_ici' => 'Site içerisinde',
	);
}
/* Sayı alanları */
function odak_sayilar() { return array( 'fiyat' => 'Fiyat (TL)', 'm2' => 'm² (Brüt)', 'm2_net' => 'm² (Net)', 'aidat' => 'Aidat (TL)' ); }
/* Çoklu seçimli gruplar */
function odak_coklu_gruplar() {
	return array( 'cephe' => 'Cephe', 'ic' => 'İç özellikler', 'dis' => 'Dış özellikler', 'muhit' => 'Muhit', 'ulasim' => 'Ulaşım', 'manzara' => 'Manzara', 'konut_tipi' => 'Konut tipi' );
}
function odak_kat_yazi( $kat ) { return is_numeric( $kat ) ? $kat . '. kat' : $kat; }
function odak_get( $id, $key ) { return get_post_meta( $id, $key, true ); }

/* ---------- İçerik türleri ---------- */
add_action( 'init', function () {
	register_post_type( 'ilan', array(
		'labels' => array( 'name' => 'İlanlar', 'singular_name' => 'İlan', 'add_new' => 'Yeni ilan', 'add_new_item' => 'Yeni ilan gir', 'edit_item' => 'İlanı düzenle', 'all_items' => 'Tüm ilanlar', 'search_items' => 'İlan ara', 'not_found' => 'İlan bulunamadı' ),
		'public' => true, 'has_archive' => 'portfoy', 'rewrite' => array( 'slug' => 'ilan', 'with_front' => false ),
		'menu_icon' => 'dashicons-admin-home', 'menu_position' => 5, 'show_in_rest' => true,
		'supports' => array( 'title', 'editor', 'thumbnail', 'author' ),
		'capability_type' => array( 'ilan', 'ilans' ), 'map_meta_cap' => true,
	) );
	register_post_type( 'danisman', array(
		'labels' => array( 'name' => 'Danışmanlar', 'singular_name' => 'Danışman', 'add_new' => 'Yeni danışman', 'add_new_item' => 'Yeni danışman ekle', 'edit_item' => 'Danışmanı düzenle' ),
		'public' => true, 'has_archive' => false, 'rewrite' => array( 'slug' => 'danisman', 'with_front' => false ),
		'menu_icon' => 'dashicons-businessperson', 'menu_position' => 6, 'show_in_rest' => true,
		'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
	) );
	$yetki = function () { return current_user_can( 'edit_ilans' ); };
	$tip = array( 'danisman_id' => 'integer', 'ilan_no' => 'integer', 'il' => 'string', 'ilce' => 'string', 'mahalle' => 'string', 'lat' => 'string', 'lng' => 'string', 'galeri' => 'string', 'one_cikan' => 'string', 'video_url' => 'string' );
	foreach ( odak_sayilar() as $k => $l ) { $tip[ $k ] = 'integer'; }
	foreach ( odak_alanlar() as $k => $l ) { $tip[ $k ] = 'string'; }
	foreach ( $tip as $k => $t ) {
		register_post_meta( 'ilan', $k, array( 'type' => $t, 'single' => true, 'show_in_rest' => true, 'auth_callback' => $yetki ) );
	}
	foreach ( odak_coklu_gruplar() as $k => $l ) {
		register_post_meta( 'ilan', $k, array( 'type' => 'array', 'single' => true, 'default' => array(), 'show_in_rest' => array( 'schema' => array( 'type' => 'array', 'items' => array( 'type' => 'string' ) ) ), 'auth_callback' => $yetki ) );
	}
	foreach ( array( 'unvan' => 'string', 'telefon' => 'string', 'eposta' => 'string', 'kullanici_id' => 'integer' ) as $k => $t ) {
		register_post_meta( 'danisman', $k, array( 'type' => $t, 'single' => true, 'show_in_rest' => true, 'auth_callback' => function () { return current_user_can( 'edit_others_posts' ); } ) );
	}
	if ( get_option( 'odak_pf_ver' ) !== ODAK_PF_VER ) { odak_kurulum(); }
}, 5 );
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) { return in_array( $type, array( 'ilan', 'danisman' ), true ) ? false : $use; }, 10, 2 );

/* ---------- Roller: danışman yalnızca kendi ilanlarını girer ve düzenler ---------- */
function odak_kurulum() {
	$tum = array( 'edit_ilans', 'edit_others_ilans', 'publish_ilans', 'read_private_ilans', 'delete_ilans', 'delete_private_ilans', 'delete_published_ilans', 'delete_others_ilans', 'edit_private_ilans', 'edit_published_ilans' );
	foreach ( array( 'administrator', 'editor' ) as $r ) {
		$role = get_role( $r );
		if ( $role ) { foreach ( $tum as $c ) { $role->add_cap( $c ); } }
	}
	remove_role( 'danisman' );
	add_role( 'danisman', 'Danışman', array( 'read' => true, 'upload_files' => true, 'edit_ilans' => true, 'publish_ilans' => true, 'delete_ilans' => true, 'edit_published_ilans' => true, 'delete_published_ilans' => true ) );
	update_option( 'odak_pf_ver', ODAK_PF_VER );
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, function () { delete_option( 'odak_pf_ver' ); } );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
add_filter( 'login_redirect', function ( $to, $req, $user ) {
	return ( $user instanceof WP_User && in_array( 'danisman', (array) $user->roles, true ) ) ? admin_url( 'edit.php?post_type=ilan' ) : $to;
}, 10, 3 );
add_action( 'admin_menu', function () {
	$u = wp_get_current_user();
	if ( in_array( 'danisman', (array) $u->roles, true ) ) { remove_menu_page( 'index.php' ); remove_menu_page( 'tools.php' ); remove_menu_page( 'edit-comments.php' ); }
}, 999 );
/* Danışman medya kütüphanesinde yalnızca kendi yüklediklerini görür */
add_filter( 'ajax_query_attachments_args', function ( $q ) {
	if ( ! current_user_can( 'edit_others_ilans' ) ) { $q['author'] = get_current_user_id(); }
	return $q;
} );

/* ---------- Giriş formu ---------- */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'odak_ilan', 'İlan bilgileri', 'odak_ilan_kutusu', 'ilan', 'normal', 'high' );
	add_meta_box( 'odak_konum', 'Konum', 'odak_konum_kutusu', 'ilan', 'normal', 'high' );
	add_meta_box( 'odak_ozellik', 'Detaylı bilgi', 'odak_ozellik_kutusu', 'ilan', 'normal', 'default' );
	add_meta_box( 'odak_galeri', 'Fotoğraflar', 'odak_galeri_kutusu', 'ilan', 'normal', 'default' );
	add_meta_box( 'odak_danisman', 'Danışman bilgileri', 'odak_danisman_kutusu', 'danisman', 'normal', 'high' );
} );
function odak_select( $name, $opts, $val, $bos = 'Seçiniz' ) {
	$h = '<select name="' . esc_attr( $name ) . '" id="' . esc_attr( $name ) . '"><option value="">' . esc_html( $bos ) . '</option>';
	foreach ( $opts as $o ) { $h .= '<option value="' . esc_attr( $o ) . '"' . selected( (string) $val, (string) $o, false ) . '>' . esc_html( $o ) . '</option>'; }
	return $h . '</select>';
}
function odak_ilan_kutusu( $post ) {
	wp_nonce_field( 'odak_kaydet', 'odak_nonce' );
	$s  = odak_secenekler();
	$no = odak_get( $post->ID, 'ilan_no' );
	echo '<p><strong>İlan no:</strong> ' . ( $no ? esc_html( $no ) : 'Kaydedince otomatik verilir' ) . '</p><table class="form-table odak-tablo"><tbody>';
	foreach ( odak_sayilar() as $k => $l ) {
		echo '<tr><th><label for="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</label></th><td><input type="text" inputmode="numeric" id="' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '" value="' . esc_attr( odak_get( $post->ID, $k ) ) . '" class="regular-text"></td></tr>';
	}
	foreach ( odak_alanlar() as $k => $l ) {
		echo '<tr><th><label for="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</label></th><td>' . odak_select( $k, $s[ $k ], odak_get( $post->ID, $k ) ) . '</td></tr>';
	}
	echo '<tr><th><label for="video_url">Video linki (YouTube vb.)</label></th><td><input type="url" id="video_url" name="video_url" value="' . esc_attr( odak_get( $post->ID, 'video_url' ) ) . '" class="regular-text" placeholder="https://www.youtube.com/watch?v=..."><p class="description">Boş bırakırsanız ilanda video bölümü hiç görünmez.</p></td></tr>';
	if ( current_user_can( 'edit_others_ilans' ) ) {
		echo '<tr><th><label for="danisman_id">Sorumlu danışman</label></th><td><select name="danisman_id" id="danisman_id"><option value="0">Otomatik (ilanı giren)</option>';
		foreach ( get_posts( array( 'post_type' => 'danisman', 'numberposts' => 100, 'orderby' => 'title', 'order' => 'ASC' ) ) as $d ) {
			echo '<option value="' . (int) $d->ID . '"' . selected( (int) odak_get( $post->ID, 'danisman_id' ), $d->ID, false ) . '>' . esc_html( $d->post_title ) . '</option>';
		}
		echo '</select></td></tr>';
		echo '<tr><th><label for="one_cikan">Ana sayfada öne çıkar</label></th><td><input type="checkbox" id="one_cikan" name="one_cikan" value="1"' . checked( odak_get( $post->ID, 'one_cikan' ), '1', false ) . '></td></tr>';
	}
	echo '</tbody></table><p class="description">İlan başlığını en üste, açıklamayı başlığın altındaki metin kutusuna yazın.</p>';
}
function odak_konum_kutusu( $post ) {
	$il = odak_get( $post->ID, 'il' ); $ilce = odak_get( $post->ID, 'ilce' ); $mah = odak_get( $post->ID, 'mahalle' );
	echo '<p class="odak-adres" data-il="' . esc_attr( $il ? $il : 'İstanbul' ) . '" data-ilce="' . esc_attr( $ilce ? $ilce : 'Kadıköy' ) . '" data-mahalle="' . esc_attr( $mah ) . '">';
	echo '<label>İl <select name="il" id="odak_il"></select></label> <label>İlçe <select name="ilce" id="odak_ilce"></select></label> <label>Mahalle <select name="mahalle" id="odak_mahalle"></select></label></p>';
	echo '<p class="description">Haritaya tıklayarak ya da pini sürükleyerek konumu işaretleyin.</p><div id="odak_harita" style="height:340px;border:1px solid #ccd0d4"></div>';
	echo '<input type="hidden" name="lat" id="odak_lat" value="' . esc_attr( odak_get( $post->ID, 'lat' ) ) . '"><input type="hidden" name="lng" id="odak_lng" value="' . esc_attr( odak_get( $post->ID, 'lng' ) ) . '">';
	echo '<p><button type="button" class="button" id="odak_pin_sil">Pini kaldır</button></p>';
}
function odak_ozellik_kutusu( $post ) {
	$s = odak_secenekler();
	foreach ( odak_coklu_gruplar() as $k => $l ) {
		$sec = (array) get_post_meta( $post->ID, $k, true );
		echo '<h4>' . esc_html( $l ) . '</h4><div class="odak-kutular">';
		foreach ( $s[ $k ] as $o ) {
			echo '<label><input type="checkbox" name="' . esc_attr( $k ) . '[]" value="' . esc_attr( $o ) . '"' . checked( in_array( $o, $sec, true ), true, false ) . '> ' . esc_html( $o ) . '</label>';
		}
		echo '</div>';
	}
}
function odak_galeri_kutusu( $post ) {
	$ids = array_filter( array_map( 'intval', explode( ',', (string) odak_get( $post->ID, 'galeri' ) ) ) );
	echo '<input type="hidden" name="galeri" id="odak_galeri" value="' . esc_attr( implode( ',', $ids ) ) . '"><div id="odak_galeri_liste">';
	foreach ( $ids as $id ) { echo '<span data-id="' . (int) $id . '">' . wp_get_attachment_image( $id, 'thumbnail' ) . '<button type="button" aria-label="Fotoğrafı kaldır">×</button></span>'; }
	echo '</div><p><button type="button" class="button button-primary" id="odak_galeri_sec">Fotoğraf ekle</button></p><p class="description">İlk fotoğraf kapak olarak kullanılır. Sırayı değiştirmek için fotoğrafı sürükleyin.</p>';
}
function odak_danisman_kutusu( $post ) {
	wp_nonce_field( 'odak_kaydet', 'odak_nonce' );
	foreach ( array( 'unvan' => 'Unvan', 'telefon' => 'Telefon (örn. 0532 111 22 33)', 'eposta' => 'E-posta' ) as $k => $l ) {
		echo '<p><label for="' . esc_attr( $k ) . '"><strong>' . esc_html( $l ) . '</strong></label><br><input type="text" class="regular-text" id="' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '" value="' . esc_attr( odak_get( $post->ID, $k ) ) . '"></p>';
	}
	echo '<p><label for="kullanici_id"><strong>Giriş hesabı</strong></label><br>';
	wp_dropdown_users( array( 'name' => 'kullanici_id', 'id' => 'kullanici_id', 'show_option_none' => 'Seçiniz', 'option_none_value' => 0, 'selected' => (int) odak_get( $post->ID, 'kullanici_id' ) ) );
	echo '<br><span class="description">Bu hesapla girilen ilanlarda danışman olarak bu kişi görünür.</span></p>';
}
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$scr = get_current_screen();
	if ( ! $scr || 'ilan' !== $scr->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) { return; }
	wp_enqueue_media();
	wp_enqueue_style( 'leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', array(), '1.9.4' );
	wp_enqueue_script( 'leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', array(), '1.9.4', true );
	wp_enqueue_script( 'odak-admin', plugins_url( 'admin.js', __FILE__ ), array( 'jquery', 'jquery-ui-sortable', 'leaflet' ), ODAK_PF_VER, true );
	wp_localize_script( 'odak-admin', 'ODAK', array( 'adres' => odak_adres_verisi() ) );
	wp_add_inline_style( 'leaflet', '.odak-kutular{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:6px 14px}.odak-adres label{margin-right:14px}.leaflet-container{background:#0B1238}.leaflet-tile-pane{filter:grayscale(1) invert(1) brightness(1.15) sepia(1) hue-rotate(188deg) saturate(2.6) contrast(.9)}.leaflet-tile-container img{width:256.6px!important;height:256.6px!important}.odak-pin{display:block;width:26px;height:26px;background:#B9975B;border:2px solid #fff;border-radius:50% 50% 50% 0;transform:rotate(-45deg);box-shadow:0 4px 12px rgba(6,11,41,.45);position:relative}.odak-pin::after{content:"";position:absolute;inset:6px;border-radius:50%;background:#060B29}#odak_galeri_liste{display:flex;flex-wrap:wrap;gap:8px}#odak_galeri_liste span{position:relative;cursor:move}#odak_galeri_liste img{display:block;width:96px;height:96px;object-fit:cover}#odak_galeri_liste button{position:absolute;top:2px;right:2px;border:0;background:#050A27;color:#fff;width:22px;height:22px;cursor:pointer}' );
} );

/* İlan alanlarını kaydeder. $v: tırnak kaçışları temizlenmiş form verisi. Yönetim panelinden de, danışman panelinden de çağrılır. */
function odak_ilan_meta_kaydet( $id, $v, $yonetici ) {
	$al = function ( $k ) use ( $v ) { return ( isset( $v[ $k ] ) && is_scalar( $v[ $k ] ) ) ? sanitize_text_field( $v[ $k ] ) : ''; };
	$s  = odak_secenekler();
	foreach ( odak_sayilar() as $k => $l ) { update_post_meta( $id, $k, (int) preg_replace( '/\D+/', '', $al( $k ) ) ); }
	foreach ( odak_alanlar() as $k => $l ) {
		$d = $al( $k );
		update_post_meta( $id, $k, in_array( $d, $s[ $k ], true ) ? $d : '' );
	}
	foreach ( array( 'il', 'ilce', 'mahalle' ) as $k ) { update_post_meta( $id, $k, $al( $k ) ); }
	update_post_meta( $id, 'video_url', esc_url_raw( $al( 'video_url' ) ) );
	foreach ( array( 'lat', 'lng' ) as $k ) { $d = $al( $k ); update_post_meta( $id, $k, is_numeric( $d ) ? (float) $d : '' ); }
	foreach ( array_keys( odak_coklu_gruplar() ) as $k ) {
		$d = ( isset( $v[ $k ] ) && is_array( $v[ $k ] ) ) ? array_map( 'sanitize_text_field', $v[ $k ] ) : array();
		update_post_meta( $id, $k, array_values( array_intersect( $s[ $k ], $d ) ) );
	}
	$g = array_values( array_filter( array_map( 'intval', explode( ',', $al( 'galeri' ) ) ) ) );
	update_post_meta( $id, 'galeri', implode( ',', $g ) );
	if ( $g && ! has_post_thumbnail( $id ) ) { set_post_thumbnail( $id, $g[0] ); }
	if ( $yonetici ) { update_post_meta( $id, 'danisman_id', (int) $al( 'danisman_id' ) ); }
	if ( $yonetici || isset( $v['one_cikan_var'] ) ) { update_post_meta( $id, 'one_cikan', isset( $v['one_cikan'] ) ? '1' : '' ); }
}
add_action( 'save_post', function ( $id, $post ) {
	if ( ! isset( $_POST['odak_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['odak_nonce'] ) ), 'odak_kaydet' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	$v = wp_unslash( $_POST );
	if ( 'danisman' === $post->post_type ) {
		foreach ( array( 'unvan', 'telefon', 'eposta' ) as $k ) { update_post_meta( $id, $k, isset( $v[ $k ] ) ? sanitize_text_field( $v[ $k ] ) : '' ); }
		update_post_meta( $id, 'kullanici_id', isset( $v['kullanici_id'] ) ? (int) $v['kullanici_id'] : 0 );
		return;
	}
	if ( 'ilan' === $post->post_type ) { odak_ilan_meta_kaydet( $id, $v, current_user_can( 'edit_others_ilans' ) ); }
}, 10, 2 );
/* İlan numarası ve danışman eşleştirmesi: panelden de, dışarıdan da girilse çalışır */
add_action( 'save_post_ilan', function ( $id, $post ) {
	if ( wp_is_post_revision( $id ) || 'auto-draft' === $post->post_status ) { return; }
	if ( ! (int) odak_get( $id, 'danisman_id' ) ) {
		$d = get_posts( array( 'post_type' => 'danisman', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => 'kullanici_id', 'meta_value' => (int) $post->post_author ) );
		if ( $d ) { update_post_meta( $id, 'danisman_id', (int) $d[0] ); }
	}
	if ( ! odak_get( $id, 'ilan_no' ) ) {
		$n = (int) get_option( 'odak_ilan_sayac', 1000 ) + 1;
		update_option( 'odak_ilan_sayac', $n, false );
		update_post_meta( $id, 'ilan_no', $n );
	}
}, 20, 2 );

/* Yönetim listesinde sütunlar */
add_filter( 'manage_ilan_posts_columns', function ( $c ) {
	$y = array();
	foreach ( $c as $k => $v ) { if ( 'title' === $k ) { $y['ilan_no'] = 'İlan no'; } $y[ $k ] = $v; if ( 'title' === $k ) { $y['fiyat'] = 'Fiyat'; $y['bolge'] = 'Bölge'; } }
	return $y;
} );
add_action( 'manage_ilan_posts_custom_column', function ( $col, $id ) {
	if ( 'ilan_no' === $col ) { echo esc_html( odak_get( $id, 'ilan_no' ) ); }
	if ( 'fiyat' === $col ) { echo esc_html( odak_fiyat( $id ) ); }
	if ( 'bolge' === $col ) { echo esc_html( odak_get( $id, 'bolge' ) ); }
}, 10, 2 );

/* ---------- Site tarafı yardımcıları ---------- */
function odak_fiyat( $id ) {
	$f = (int) odak_get( $id, 'fiyat' );
	if ( $f <= 0 ) { return ''; }
	return number_format( $f, 0, ',', '.' ) . ' ₺' . ( 'Kiralık' === odak_get( $id, 'islem' ) ? ' / ay' : '' );
}
/* Fiyat, TL işareti okunaklı yazı tipinde */
function odak_fiyat_html( $id ) {
	return str_replace( ' ₺', '&nbsp;<span class="tl">₺</span>', esc_html( odak_fiyat( $id ) ) );
}
function odak_gorseller( $id ) {
	$ids = array_filter( array_map( 'intval', explode( ',', (string) odak_get( $id, 'galeri' ) ) ) );
	$t   = (int) get_post_thumbnail_id( $id );
	if ( $t && ! in_array( $t, $ids, true ) ) { array_unshift( $ids, $t ); }
	return $ids;
}
function odak_kart( $id ) {
	$h  = '<a class="card" href="' . esc_url( get_permalink( $id ) ) . '"><span class="ph">';
	$h .= odak_get( $id, 'islem' ) ? '<span class="badge">' . esc_html( odak_get( $id, 'islem' ) ) . '</span>' : '';
	$g  = odak_gorseller( $id );
	$h .= $g ? wp_get_attachment_image( $g[0], 'medium_large', false, array( 'loading' => 'lazy', 'alt' => get_the_title( $id ), 'sizes' => '(max-width: 620px) 92vw, (max-width: 980px) 46vw, 300px' ) ) : '';
	$h .= '</span><span class="card-body"><span class="tagline"><span>' . esc_html( odak_get( $id, 'bolge' ) ? odak_get( $id, 'bolge' ) : odak_get( $id, 'mahalle' ) ) . '</span><span>No ' . esc_html( odak_get( $id, 'ilan_no' ) ) . '</span></span>';
	$h .= '<span class="card-title">' . esc_html( get_the_title( $id ) ) . '</span><span class="meta">';
	foreach ( array( odak_get( $id, 'm2' ) ? odak_get( $id, 'm2' ) . ' m²' : '', odak_get( $id, 'oda' ), odak_kat_yazi( odak_get( $id, 'kat' ) ) ) as $b ) { if ( $b ) { $h .= '<span>' . esc_html( $b ) . '</span>'; } }
	return $h . '</span><span class="price">' . odak_fiyat_html( $id ) . '</span></span></a>';
}
/* Ana sayfada öne çıkan ilanlar. İşaretli ilan sayısı $adet'ten fazlaysa her gün sıradaki grup gösterilir. */
function odak_one_cikanlar( $adet = 3 ) {
	$ids = get_posts( array( 'post_type' => 'ilan', 'numberposts' => 90, 'fields' => 'ids', 'meta_key' => 'one_cikan', 'meta_value' => '1', 'orderby' => 'ID', 'order' => 'ASC' ) );
	$n   = count( $ids );
	if ( ! $n ) { return get_posts( array( 'post_type' => 'ilan', 'numberposts' => $adet, 'fields' => 'ids' ) ); }
	if ( $n <= $adet ) { return $ids; }
	$bas = ( (int) floor( current_time( 'timestamp' ) / DAY_IN_SECONDS ) * $adet ) % $n;
	$sec = array();
	for ( $i = 0; $i < $adet; $i++ ) { $sec[] = $ids[ ( $bas + $i ) % $n ]; }
	return $sec;
}
/* İlan sayfasındaki özet tablo: etiket => değer */
function odak_ozet( $id ) {
	$m = function ( $k ) use ( $id ) { return odak_get( $id, $k ); };
	$o = array(
		'İlan no' => $m( 'ilan_no' ),
		'Emlak tipi' => implode( ' / ', array_filter( array( $m( 'emlak_tipi' ), $m( 'konut_turu' ) ) ) ),
		'Konum' => implode( ' / ', array_filter( array( $m( 'mahalle' ), $m( 'ilce' ), $m( 'il' ) ) ) ),
		'm² (Brüt)' => $m( 'm2' ) ? $m( 'm2' ) . ' m²' : '', 'm² (Net)' => $m( 'm2_net' ) ? $m( 'm2_net' ) . ' m²' : '',
		'Oda sayısı' => $m( 'oda' ), 'Bina yaşı' => $m( 'bina_yasi' ), 'Kat sayısı' => $m( 'kat_sayisi' ), 'Bulunduğu kat' => odak_kat_yazi( $m( 'kat' ) ),
		'Isıtma' => $m( 'isitma' ), 'Banyo sayısı' => $m( 'banyo' ), 'Mutfak' => $m( 'mutfak' ), 'Balkon' => $m( 'balkon' ), 'Asansör' => $m( 'asansor' ),
		'Otopark' => $m( 'otopark' ), 'Eşyalı' => $m( 'esyali' ), 'Kullanım durumu' => $m( 'kullanim' ), 'Site içerisinde' => $m( 'site_ici' ),
		'Aidat' => $m( 'aidat' ) ? number_format( (int) $m( 'aidat' ), 0, ',', '.' ) . ' ₺' : '',
		'Krediye uygun' => $m( 'kredi' ), 'Tapu durumu' => $m( 'tapu' ),
	);
	return array_filter( $o, function ( $v ) { return '' !== (string) $v; } );
}
add_filter( 'document_title_parts', function ( $t ) { if ( is_post_type_archive( 'ilan' ) ) { $t['title'] = 'Portföyümüz'; } return $t; } );

/* Fiyat ve metrekareye en yakın 3 ilan */
function odak_benzer( $id, $adet = 3 ) {
	$f = max( 1, (int) odak_get( $id, 'fiyat' ) ); $m = max( 1, (int) odak_get( $id, 'm2' ) ); $i = odak_get( $id, 'islem' );
	$ids = get_posts( array( 'post_type' => 'ilan', 'numberposts' => 300, 'fields' => 'ids', 'post__not_in' => array( $id ) ) );
	$p = array();
	foreach ( $ids as $o ) {
		$p[ $o ] = abs( (int) odak_get( $o, 'fiyat' ) - $f ) / $f + abs( (int) odak_get( $o, 'm2' ) - $m ) / $m + ( odak_get( $o, 'islem' ) === $i ? 0 : 10 );
	}
	asort( $p );
	return array_slice( array_keys( $p ), 0, $adet );
}
/* Portföy sayfasındaki filtreler */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( 'ilan' ) ) { return; }
	$q->set( 'posts_per_page', 12 );
	$mq = array();
	foreach ( array( 'islem', 'bolge', 'oda' ) as $k ) {
		if ( ! empty( $_GET[ $k ] ) ) { $mq[] = array( 'key' => $k, 'value' => sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) ); }
	}
	if ( $mq ) { $q->set( 'meta_query', $mq ); }
	if ( ! empty( $_GET['ara'] ) ) { $q->set( 's', sanitize_text_field( wp_unslash( $_GET['ara'] ) ) ); }
	$sir = isset( $_GET['sirala'] ) ? sanitize_key( $_GET['sirala'] ) : '';
	if ( in_array( $sir, array( 'fiyat-artan', 'fiyat-azalan', 'm2' ), true ) ) {
		$q->set( 'meta_key', 'm2' === $sir ? 'm2' : 'fiyat' );
		$q->set( 'orderby', 'meta_value_num' );
		$q->set( 'order', 'fiyat-artan' === $sir ? 'ASC' : 'DESC' );
	}
} );
