<?php
/**
 * Portföy talep formu (Jotform yerine sitenin kendi formu).
 * Cevaplar "Alıcı Müşteriler" Google tablosuna, tablodaki Apps Script aracılığıyla yazılır.
 * Her talep ayrıca WordPress'te "Talepler" altında saklanır; tabloya yazılamazsa kaybolmaz.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* Apps Script'teki GIZLI değeriyle aynı olmalı */
define( 'ODAK_TALEP_ANAHTAR', 'odk-7Qm4xV9rTz2LpW8nKc3Hs6Ye' );

function odak_talep_secenekler() {
	return array(
		'semt'     => array( 'Moda', 'Caferağa', 'Göztepe', 'Fenerbahçe', 'Kozyatağı', 'Diğer' ),
		'oda'      => array( '1+1', '2+1', '3+1', '4+1 ve üzeri' ),
		'kat'      => array( 'Bahçe / giriş katı', 'Ara Kat', 'En Üst Kat/Dubleks/Teras Katı', 'Fark etmez' ),
		'kredi'    => array( 'Evet', 'Hayır', 'Henüz karar vermedim' ),
		'tasinma'  => array( 'Hemen', '1-3 ay içinde', '3 aydan sonra', 'Taşınmayı düşünmüyorum, yatırım olarak bir ev satın almak istiyorum.' ),
		'olmazsa'  => array( 'Otopark', 'Asansör', 'Balkon', 'Depreme dayanıklı yeni daire' ),
		'kanal'    => array( 'WhatsApp', 'E-posta', 'Telefon' ),
	);
}
function odak_talep_kvkk_onay() { return "Odak Emlak Danışmanlık tarafından hazırlanan KVKK Aydınlatma Metni'ni okudum ve anladım."; }
function odak_talep_ticari_onay() { return 'Kriterlerime uygun bir daire portföyünüze eklendiğinde bana haber verin. Odak Emlak Danışmanlık\'ın WhatsApp, SMS ve e-posta yoluyla ilan bildirimi, yani ticari elektronik ileti göndermesini kabul ediyorum. Onayımı dilediğim zaman ücretsiz olarak geri alabilirim.'; }
function odak_talep_kvkk_metni() {
	return array(
		array( 'b', 'Odak Emlak Danışmanlık | Gayrimenkul Talep Formu Aydınlatma Metni' ),
		array( 'p', 'Odak Emlak Danışmanlık adıyla faaliyet gösteren Odak Emlak Danışmanlık Altan Çakmaksoy, bu form aracılığıyla paylaştığınız kişisel verilerin veri sorumlusudur.' ),
		array( 'b', 'Hangi bilgilerinizi alıyoruz ve nasıl kullanıyoruz?' ),
		array( 'p', 'Adınızı, soyadınızı ve paylaştığınız iletişim bilgilerini talebiniz hakkında size ulaşmak için kullanıyoruz. Satın alma veya kiralama tercihinizi, aradığınız bölgeyi, bütçe aralığınızı, taşınmazda aradığınız özellikleri ve forma eklediğiniz açıklamaları, arayışınıza uygun taşınmazları belirlemek için değerlendiriyoruz. Bu bilgilerle talebinizi takip ediyor, ölçütlerinize uyan seçenekleri size iletiyor ve istemeniz hâlinde taşınmazı görmeniz için randevu düzenliyoruz.' ),
		array( 'b', 'Bilgilerinizi hangi yöntemle ve hangi hukuki sebeple işliyoruz?' ),
		array( 'p', 'Bilgilerinizi web sitemizdeki (odakemlak.com.tr) bu form aracılığıyla elektronik ortamda, otomatik yollarla topluyoruz. Yukarıdaki işlemleri, talep ettiğiniz gayrimenkul danışmanlığı hizmetine ilişkin sözleşmenin kurulması veya yerine getirilmesi için gerekli olduğu ölçüde, 6698 sayılı Kişisel Verilerin Korunması Kanunu’nun 5. maddesinin ikinci fıkrasının (c) bendine dayanarak gerçekleştiriyoruz.' ),
		array( 'b', 'Bilgilerinizi kimlere, hangi amaçla aktarıyoruz?' ),
		array( 'p', 'Web sitemiz WordPress.com altyapısında barındırılıyor; formu bu altyapı üzerinden sunuyor ve yanıtlarınızı kaydediyoruz. Talebinizi ofisimizde takip edebilmek için formda paylaştığınız kimlik, iletişim ve gayrimenkul arayışınıza ilişkin bilgileri Google E-Tablolar’a (Google Sheets) aktarıyoruz. Bu kapsamda WordPress.com form yanıtlarınızı barındırıyor, Google ise talebinizi takip ettiğimiz elektronik tabloyu barındırıyor.' ),
		array( 'b', 'Verileriniz ne kadar süre saklanır?' ),
		array( 'p', 'Formda paylaştığınız bilgileri, talebinizin sonuçlanmasından itibaren 2 yıl boyunca saklıyoruz. Bu sürenin sonunda verilerinizi siliyor veya anonim hâle getiriyoruz.' ),
		array( 'b', 'Haklarınızı nasıl kullanabilirsiniz?' ),
		array( 'p', 'Kanun’un 11. maddesi kapsamındaki tüm haklarınızı kullanmak üzere bize başvurabilirsiniz. Örneğin, verilerinizin nasıl kullanıldığını ve kimlere aktarıldığını öğrenebilir, yanlış veya eksik bilgilerin düzeltilmesini ve kanuni şartlar oluştuğunda verilerinizin silinmesini isteyebilirsiniz.' ),
		array( 'p', 'Başvurunuzu Cem Sokak No: 21/3, Moda, Kadıköy / İstanbul adresine yazılı olarak iletebilirsiniz. Bize daha önce bildirdiğiniz ve sistemimizde kayıtlı olan e-posta adresinizi kullanarak kvkk@odakemlak.com.tr adresine de yazabilirsiniz. Başvurunuzu, niteliğine göre en kısa sürede ve en geç 30 gün içinde yanıtlarız.' ),
	);
}

/* ---------- Talepler (yönetim panelinde saklanan kopya) ---------- */
add_action( 'init', function () {
	register_post_type( 'talep', array(
		'labels'          => array( 'name' => 'Talepler', 'singular_name' => 'Talep', 'menu_name' => 'Talepler', 'all_items' => 'Tüm talepler', 'edit_item' => 'Talep', 'not_found' => 'Henüz talep yok.' ),
		'public'          => false,
		'show_ui'         => true,
		'show_in_rest'    => false,
		'menu_icon'       => 'dashicons-feedback',
		'menu_position'   => 26,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );
/* Yalnızca yöneticiler görsün */
add_action( 'admin_menu', function () {
	if ( ! current_user_can( 'manage_options' ) ) { remove_menu_page( 'edit.php?post_type=talep' ); }
}, 99 );
add_filter( 'manage_talep_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Ad soyad', 'tel' => 'Telefon', 'butce' => 'Bütçe', 'tablo' => 'Tablo', 'date' => 'Tarih' );
} );
add_action( 'manage_talep_posts_custom_column', function ( $c, $id ) {
	$s = (array) get_post_meta( $id, 'satir', true );
	if ( 'tel' === $c ) { echo esc_html( isset( $s[1] ) ? $s[1] : '' ); }
	if ( 'butce' === $c ) { echo esc_html( isset( $s[3] ) ? $s[3] : '' ); }
	if ( 'tablo' === $c ) {
		echo get_post_meta( $id, 'tabloda', true ) ? '<span style="color:#1a7f37">Yazıldı</span>' : '<span style="color:#b32d2e">Yazılamadı</span>';
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $a, $p ) {
	if ( 'talep' === $p->post_type ) {
		unset( $a['inline hide-if-no-js'] );
		if ( ! get_post_meta( $p->ID, 'tabloda', true ) ) {
			$a['tabloya'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=odak_talep_tekrar&id=' . $p->ID ), 'odak_talep_tekrar_' . $p->ID ) ) . '">Tabloya tekrar gönder</a>';
		}
	}
	return $a;
}, 10, 2 );
add_action( 'add_meta_boxes_talep', function () {
	add_meta_box( 'odak_talep_detay', 'Talep bilgileri', function ( $p ) {
		$s = (array) get_post_meta( $p->ID, 'satir', true );
		$b = array( 'Ad soyad', 'Telefon', 'E-posta', 'Bütçe', 'Semtler', 'Oda sayısı', 'Kat tercihi', 'Kredi', 'Taşınma', 'Olmazsa olmazlar', 'İletişim kanalı', 'KVKK', 'Ticari ileti onayı', 'Talep no' );
		echo '<table class="widefat striped"><tbody>';
		foreach ( $b as $i => $l ) { echo '<tr><th style="width:180px">' . esc_html( $l ) . '</th><td>' . nl2br( esc_html( isset( $s[ $i ] ) ? $s[ $i ] : '' ) ) . '</td></tr>'; }
		echo '</tbody></table><p>Tablo durumu: <strong>' . ( get_post_meta( $p->ID, 'tabloda', true ) ? 'Tabloya yazıldı' : 'Tabloya yazılamadı' ) . '</strong>';
		$h = get_post_meta( $p->ID, 'tablo_hata', true ); if ( $h ) { echo ' (' . esc_html( $h ) . ')'; }
		echo '</p>';
	}, 'talep', 'normal', 'high' );
	remove_meta_box( 'submitdiv', 'talep', 'side' );
} );

/* ---------- Ayar: tablo bağlantısı (Görünüm → Özelleştir → Talep formu) ---------- */
add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'odak_talep', array( 'title' => 'Talep formu', 'priority' => 23, 'description' => 'Talep formunun cevapları "Alıcı Müşteriler" tablosuna buradaki Apps Script bağlantısıyla yazılır. Bağlantı https://script.google.com/macros/s/…/exec biçimindedir.' ) );
	$c->add_setting( 'odak_talep_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw', 'capability' => 'manage_options' ) );
	$c->add_control( 'odak_talep_url', array( 'label' => 'Apps Script bağlantısı (tablo)', 'section' => 'odak_talep', 'type' => 'url' ) );
	$c->add_setting( 'odak_talep_bildirim', array( 'default' => '', 'sanitize_callback' => 'sanitize_email', 'capability' => 'manage_options' ) );
	$c->add_control( 'odak_talep_bildirim', array( 'label' => 'Her yeni talepte e-posta gönderilecek adres (isteğe bağlı)', 'description' => 'Boş bırakırsanız yalnızca tabloya yazılamayan talepler için ofis e-postasına uyarı gider.', 'section' => 'odak_talep', 'type' => 'email' ) );
} );

/* ---------- Tabloya yazma ---------- */
function odak_talep_tabloya( $id ) {
	$url = trim( (string) get_theme_mod( 'odak_talep_url', '' ) );
	$s   = (array) get_post_meta( $id, 'satir', true );
	if ( ! $url || 0 !== strpos( $url, 'https://script.google.com/' ) ) {
		update_post_meta( $id, 'tablo_hata', 'Tablo bağlantısı ayarlanmamış' );
		return false;
	}
	$r = wp_remote_post( $url, array(
		'timeout'     => 20,
		'redirection' => 5,
		'headers'     => array( 'Content-Type' => 'application/json' ),
		'body'        => wp_json_encode( array( 'anahtar' => ODAK_TALEP_ANAHTAR, 'tur' => 'talep', 'satir' => array_values( $s ) ) ),
	) );
	$ok = false; $hata = '';
	if ( is_wp_error( $r ) ) {
		$hata = $r->get_error_message();
	} else {
		$j = json_decode( wp_remote_retrieve_body( $r ), true );
		if ( is_array( $j ) && ! empty( $j['ok'] ) ) { $ok = true; } else { $hata = is_array( $j ) && ! empty( $j['hata'] ) ? $j['hata'] : 'Beklenmeyen yanıt (' . wp_remote_retrieve_response_code( $r ) . ')'; }
	}
	update_post_meta( $id, 'tabloda', $ok ? 1 : 0 );
	if ( $ok ) { delete_post_meta( $id, 'tablo_hata' ); } else { update_post_meta( $id, 'tablo_hata', $hata ); }
	return $ok;
}
add_action( 'admin_post_odak_talep_tekrar', function () {
	$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
	if ( ! $id || ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( isset( $_GET['_wpnonce'] ) ? $_GET['_wpnonce'] : '', 'odak_talep_tekrar_' . $id ) ) { wp_die( 'İzin yok.' ); }
	odak_talep_tabloya( $id );
	wp_safe_redirect( admin_url( 'edit.php?post_type=talep' ) ); exit;
} );

/* ---------- Form gönderimi ---------- */
function odak_talep_donus( $durum ) {
	$geri = isset( $_POST['geri'] ) ? esc_url_raw( wp_unslash( $_POST['geri'] ) ) : '';
	if ( ! $geri || 0 !== strpos( $geri, home_url() ) ) { $geri = home_url( '/talep/' ); }
	wp_safe_redirect( add_query_arg( 'talep', $durum, remove_query_arg( 'talep', $geri ) ) . '#talep' ); exit;
}
function odak_talep_gonder() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) { odak_talep_donus( 'hata' ); }
	$p = wp_unslash( $_POST );
	/* Bot kontrolleri: boş kalması gereken alan ve en az 4 saniye */
	if ( ! empty( $p['web_sitesi'] ) ) { odak_talep_donus( 'tamam' ); }
	$t = isset( $p['ts'] ) ? explode( '.', (string) $p['ts'] ) : array();
	if ( 2 !== count( $t ) || ! hash_equals( substr( wp_hash( 'odak_talep' . $t[0] ), 0, 16 ), $t[1] ) || time() - (int) $t[0] < 4 ) { odak_talep_donus( 'hata' ); }
	/* Aynı adresten saatte en fazla 6 talep */
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$k  = 'odak_talep_' . md5( $ip );
	$n  = (int) get_transient( $k );
	if ( $n >= 6 ) { odak_talep_donus( 'cok' ); }
	set_transient( $k, $n + 1, HOUR_IN_SECONDS );

	$o   = odak_talep_secenekler();
	$tek = function ( $alan, $liste ) use ( $p ) { $v = isset( $p[ $alan ] ) ? (string) $p[ $alan ] : ''; return in_array( $v, $liste, true ) ? $v : ''; };
	$cok = function ( $alan, $liste ) use ( $p ) { $v = isset( $p[ $alan ] ) ? (array) $p[ $alan ] : array(); return array_values( array_intersect( $liste, $v ) ); };
	$ad    = sanitize_text_field( isset( $p['ad'] ) ? $p['ad'] : '' );
	$tel   = sanitize_text_field( isset( $p['tel'] ) ? $p['tel'] : '' );
	$eposta = sanitize_email( isset( $p['eposta'] ) ? $p['eposta'] : '' );
	$butce = sanitize_text_field( isset( $p['butce'] ) ? $p['butce'] : '' );
	if ( '' === $ad || strlen( preg_replace( '/\D/', '', $tel ) ) < 10 || ! is_email( $eposta ) || '' === $butce || empty( $p['kvkk'] ) ) { odak_talep_donus( 'eksik' ); }
	$semt = $cok( 'semt', $o['semt'] );
	$diger = sanitize_text_field( isset( $p['semt_diger'] ) ? $p['semt_diger'] : '' );
	if ( in_array( 'Diğer', $semt, true ) && '' !== $diger ) { $semt[ array_search( 'Diğer', $semt, true ) ] = mb_substr( $diger, 0, 80 ); }

	$satir = array(
		mb_substr( $ad, 0, 100 ), mb_substr( $tel, 0, 30 ), $eposta, mb_substr( $butce, 0, 40 ),
		implode( "\n", $semt ), implode( "\n", $cok( 'oda', $o['oda'] ) ), $tek( 'kat', $o['kat'] ), $tek( 'kredi', $o['kredi'] ),
		$tek( 'tasinma', $o['tasinma'] ), implode( "\n", $cok( 'olmazsa', $o['olmazsa'] ) ), implode( "\n", $cok( 'kanal', $o['kanal'] ) ),
		odak_talep_kvkk_onay(), ! empty( $p['ticari'] ) ? odak_talep_ticari_onay() : '', '',
	);
	$id = wp_insert_post( array( 'post_type' => 'talep', 'post_status' => 'private', 'post_title' => $satir[0] ) );
	if ( ! $id || is_wp_error( $id ) ) { odak_talep_donus( 'hata' ); }
	$satir[13] = 'WEB-' . $id;
	update_post_meta( $id, 'satir', $satir );
	update_post_meta( $id, 'onay_ip', $ip );
	update_post_meta( $id, 'onay_zamani', current_time( 'mysql' ) );
	update_post_meta( $id, 'onay_metni_kvkk', odak_talep_kvkk_onay() );
	update_post_meta( $id, 'onay_metni_ticari', ! empty( $p['ticari'] ) ? odak_talep_ticari_onay() : '' );
	$ok = odak_talep_tabloya( $id );

	$bildirim = trim( (string) get_theme_mod( 'odak_talep_bildirim', '' ) );
	$alici    = $bildirim ? $bildirim : ( $ok ? '' : odak_i( 'eposta' ) );
	if ( $alici ) {
		$b = array( 'Ad soyad', 'Telefon', 'E-posta', 'Bütçe', 'Semtler', 'Oda sayısı', 'Kat tercihi', 'Kredi', 'Taşınma', 'Olmazsa olmazlar', 'İletişim kanalı' );
		$m = ( $ok ? '' : "DİKKAT: Bu talep Alıcı Müşteriler tablosuna yazılamadı. Yönetim panelinde Talepler bölümünden \"Tabloya tekrar gönder\" ile gönderebilirsiniz.\n\n" );
		foreach ( $b as $i => $l ) { $m .= $l . ': ' . str_replace( "\n", ', ', $satir[ $i ] ) . "\n"; }
		$m .= 'Ticari ileti onayı: ' . ( $satir[12] ? 'Var' : 'Yok' ) . "\n";
		wp_mail( $alici, ( $ok ? 'Yeni portföy talebi: ' : 'Tabloya yazılamayan talep: ' ) . $satir[0], $m );
	}
	odak_talep_donus( 'tamam' );
}
add_action( 'admin_post_nopriv_odak_talep', 'odak_talep_gonder' );
add_action( 'admin_post_odak_talep', 'odak_talep_gonder' );

/* ---------- Formun kendisi ---------- */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_page( array( 'talep', 'iletisim' ) ) ) {
		wp_enqueue_script( 'odak-talep', get_template_directory_uri() . '/assets/talep.js', array(), '1.1.0', true );
	}
} );
function odak_talep_formu( $baslik = true ) {
	$d = isset( $_GET['talep'] ) ? sanitize_key( $_GET['talep'] ) : '';
	$o = odak_talep_secenekler();
	$h = '<div class="talep-kutu" id="talep">';
	if ( 'tamam' === $d ) {
		return $h . '<div class="talep-tamam" role="status"><h2>Teşekkürler, talebiniz bize ulaştı.</h2><p>Kriterlerinize uygun evler portföyümüze eklendikçe yapay zekâ destekli eşleştirme sistemimiz bunları her sabah tespit eder, danışmanınız size haber verir. Beklemek istemezseniz bizi arayabilirsiniz: <a href="tel:' . esc_attr( odak_tel_link() ) . '">' . esc_html( odak_i( 'telefon' ) ) . '</a></p><p><a class="btn" href="' . esc_url( odak_url( 'portfoy' ) ) . '">Portföyü inceleyin</a></p><p class="talep-not">Ticari ileti onayı verdiyseniz bu onayı istediğiniz zaman <a href="' . esc_url( home_url( '/cikis/' ) ) . '">buradan</a> geri alabilirsiniz.</p></div></div>';
	}
	$uyari = array( 'eksik' => 'Lütfen zorunlu alanları doldurup KVKK onay kutusunu işaretleyin.', 'cok' => 'Kısa sürede çok fazla gönderim yapıldı. Lütfen biraz sonra tekrar deneyin ya da bizi arayın.', 'hata' => 'Formunuz gönderilemedi. Lütfen tekrar deneyin ya da bizi arayın.' );
	$sec = function ( $tip, $ad, $liste, $zorunlu = false ) {
		$x = '';
		foreach ( $liste as $v ) {
			$x .= '<label class="secim"><input type="' . $tip . '" name="' . esc_attr( $ad ) . ( 'checkbox' === $tip ? '[]' : '' ) . '" value="' . esc_attr( $v ) . '"' . ( $zorunlu ? ' required' : '' ) . '><span>' . esc_html( $v ) . '</span></label>';
			if ( 'semt' === $ad && 'Diğer' === $v ) { $x .= '<input class="diger" type="text" name="semt_diger" maxlength="80" placeholder="Hangi semt?" aria-label="Diğer semt">'; }
		}
		return $x;
	};
	$ts = time();
	$h .= ( $baslik ? '<div class="talep-giris" data-adim-1><h1>Hayalinizdeki evi bulalım.</h1><p class="lead">Aradığınız evi daha hızlı bulabilmemiz için kısa bir form hazırladık. Yaklaşık 2 dakika sürer. Bilgileriniz yalnızca konut talebinizi değerlendirmek için kullanılır. Kriterlerinize uygun evler portföyümüze eklendikçe, yapay zekâ destekli eşleştirme sistemimiz bunları her sabah tespit eder ve danışmanınız size haber verir.</p></div>' : '' );
	if ( isset( $uyari[ $d ] ) ) { $h .= '<p class="talep-uyari" role="alert">' . esc_html( $uyari[ $d ] ) . '</p>'; }
	$h .= '<form class="talep-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" novalidate>';
	$h .= '<input type="hidden" name="action" value="odak_talep"><input type="hidden" name="ts" value="' . $ts . '.' . substr( wp_hash( 'odak_talep' . $ts ), 0, 16 ) . '"><input type="hidden" name="geri" value="' . esc_url( get_permalink( get_queried_object_id() ) ) . '">';
	$h .= '<div class="bal" aria-hidden="true"><label>Web siteniz <input type="text" name="web_sitesi" tabindex="-1" autocomplete="off"></label></div>';
	$h .= '<ol class="talep-adimlar" aria-hidden="true"><li class="on">Başlamadan önce</li><li>İletişim</li><li>Aradığınız ev</li></ol>';

	$h .= '<fieldset class="adim" data-adim="1"><legend>Başlamadan önce</legend>';
	$h .= '<p class="talep-not">Kriterlerinize uygun daireler portföyümüze eklendikçe, yapay zekâ destekli eşleştirme sistemimiz bunları her sabah tespit eder ve danışmanınız size haber verir. Bunun için onayınıza ihtiyacımız var.</p>';
	$h .= '<details class="kvkk"><summary>KVKK Aydınlatma Metni\'ni okuyun</summary><div class="kvkk-metin">';
	foreach ( odak_talep_kvkk_metni() as $k ) { $h .= 'b' === $k[0] ? '<p><strong>' . esc_html( $k[1] ) . '</strong></p>' : '<p>' . esc_html( $k[1] ) . '</p>'; }
	$h .= '</div></details>';
	$h .= '<div class="alan grup"><span>KVKK Aydınlatma Metni <b>*</b></span><label class="secim onay"><input type="checkbox" name="kvkk" value="1" required><span>' . esc_html( odak_talep_kvkk_onay() ) . '</span></label></div>';
	$h .= '<div class="alan grup"><span>Kriterlerinize uygun daire çıkınca haber verelim mi?</span><label class="secim onay"><input type="checkbox" name="ticari" value="1"><span>' . esc_html( odak_talep_ticari_onay() ) . '</span></label><p class="talep-not">Bu kutuyu işaretlemezseniz talebinizi yine kaydederiz; ancak size otomatik ilan bildirimi gönderemeyiz, danışmanınız sizinle ayrıca iletişime geçer.</p></div>';
	$h .= '<div class="dugmeler"><button type="button" class="btn" data-ileri>Sonraki Sayfa</button></div></fieldset>';

	$h .= '<fieldset class="adim" data-adim="2"><legend>İletişim bilgileriniz</legend>';
	$h .= '<label class="alan"><span>Adınız - Soyadınız <b>*</b></span><input type="text" name="ad" autocomplete="name" maxlength="100" required></label>';
	$h .= '<label class="alan"><span>Telefon Numaranız <b>*</b></span><input type="tel" name="tel" autocomplete="tel" inputmode="tel" maxlength="30" placeholder="05xx xxx xx xx" required></label>';
	$h .= '<label class="alan"><span>E-Posta Adresiniz <b>*</b></span><input type="email" name="eposta" autocomplete="email" maxlength="120" placeholder="ornek@ornek.com" required></label>';
	$h .= '<div class="dugmeler"><button type="button" class="btn ghost" data-geri>Geri</button><button type="button" class="btn" data-ileri>Sonraki Sayfa</button></div></fieldset>';

	$h .= '<fieldset class="adim" data-adim="3"><legend>Aradığınız ev</legend>';
	$h .= '<label class="alan"><span>Yaklaşık bütçeniz (TL) <b>*</b></span><input type="text" name="butce" inputmode="numeric" maxlength="40" placeholder="Örn. 15.000.000" required></label>';
	$h .= '<div class="alan grup" role="group" aria-label="Tercih ettiğiniz semtler"><span>Tercih ettiğiniz semtler</span><div class="secimler">' . $sec( 'checkbox', 'semt', $o['semt'] ) . '</div></div>';
	$h .= '<div class="alan grup" role="group" aria-label="Tercih ettiğiniz oda sayısı"><span>Tercih ettiğiniz oda sayısı</span><div class="secimler">' . $sec( 'checkbox', 'oda', $o['oda'] ) . '</div></div>';
	$h .= '<div class="alan grup" role="radiogroup" aria-label="Kat tercihiniz"><span>Kat tercihiniz</span><div class="secimler">' . $sec( 'radio', 'kat', $o['kat'] ) . '</div></div>';
	$h .= '<div class="alan grup" role="radiogroup" aria-label="Kredi kullanmayı düşünüyor musunuz ?"><span>Kredi kullanmayı düşünüyor musunuz ?</span><div class="secimler">' . $sec( 'radio', 'kredi', $o['kredi'] ) . '</div></div>';
	$h .= '<div class="alan grup" role="radiogroup" aria-label="Satın alacağınız eve ne zaman taşınmayı düşünüyorsunuz?"><span>Satın alacağınız eve ne zaman taşınmayı düşünüyorsunuz?</span><div class="secimler tek">' . $sec( 'radio', 'tasinma', $o['tasinma'] ) . '</div></div>';
	$h .= '<div class="alan grup" role="group" aria-label="Olmazsa olmazlarınız"><span>Olmazsa olmazlarınız</span><div class="secimler">' . $sec( 'checkbox', 'olmazsa', $o['olmazsa'] ) . '</div></div>';
	$h .= '<div class="alan grup" role="group" aria-label="Size nereden ulaşalım?"><span>Size nereden ulaşalım? <small>(birden fazla seçebilirsiniz)</small></span><div class="secimler">' . $sec( 'checkbox', 'kanal', $o['kanal'] ) . '</div></div>';
	$h .= '<div class="dugmeler"><button type="button" class="btn ghost" data-geri>Geri</button><button type="submit" class="btn">Gönder</button></div></fieldset>';

	$h .= '<p class="talep-hata" role="alert" hidden></p></form></div>';
	return $h;
}
