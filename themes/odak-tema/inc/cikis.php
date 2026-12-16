<?php
/**
 * Ticari iletiden çıkış (ret) formu: odakemlak.com.tr/cikis
 * Gönderildiği anda Apps Script, "Alıcı Müşteriler" tablosunda bu kişinin ticari ileti onayını (M) ve
 * hazır mesajını (T) temizler, talebi "Çıkış Talepleri" sekmesine yazar. Kopyası WordPress'te saklanır
 * ve ofise e-posta ile bildirilir.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function odak_cikis_onay() { return "Odak Emlak Danışmanlık'tan ticari elektronik ileti (WhatsApp, SMS, e-posta) almak istemiyorum."; }

add_action( 'init', function () {
	register_post_type( 'cikis', array(
		'labels'          => array( 'name' => 'Çıkış talepleri', 'singular_name' => 'Çıkış talebi', 'menu_name' => 'Çıkış talepleri', 'all_items' => 'Çıkış talepleri', 'edit_item' => 'Çıkış talebi', 'not_found' => 'Henüz çıkış talebi yok.' ),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'edit.php?post_type=talep',
		'show_in_rest'    => false,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );
add_filter( 'manage_cikis_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Ad soyad', 'tel' => 'Telefon', 'tablo' => 'Tablo', 'date' => 'Tarih' );
} );
add_action( 'manage_cikis_posts_custom_column', function ( $c, $id ) {
	$v = (array) get_post_meta( $id, 'veri', true );
	if ( 'tel' === $c ) { echo esc_html( isset( $v['tel'] ) ? $v['tel'] : '' ); }
	if ( 'tablo' === $c ) {
		if ( get_post_meta( $id, 'tabloda', true ) ) {
			$n = (int) get_post_meta( $id, 'temizlenen', true );
			echo $n ? '<span style="color:#1a7f37">İşlendi (' . $n . ' satırda onay kaldırıldı)</span>' : '<span style="color:#996800">Kaydedildi, tabloda eşleşen müşteri yok</span>';
		} else {
			echo '<span style="color:#b32d2e">Tabloya yazılamadı, elle işleyin</span>';
		}
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $a, $p ) {
	if ( 'cikis' === $p->post_type ) {
		unset( $a['inline hide-if-no-js'] );
		if ( ! get_post_meta( $p->ID, 'tabloda', true ) ) {
			$a['tabloya'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=odak_cikis_tekrar&id=' . $p->ID ), 'odak_cikis_tekrar_' . $p->ID ) ) . '">Tabloya tekrar gönder</a>';
		}
	}
	return $a;
}, 10, 2 );
add_action( 'add_meta_boxes_cikis', function () {
	add_meta_box( 'odak_cikis_detay', 'Çıkış talebi', function ( $p ) {
		$v = (array) get_post_meta( $p->ID, 'veri', true );
		$b = array( 'ad' => 'Ad soyad', 'tel' => 'Telefon', 'eposta' => 'E-posta', 'not' => 'Not' );
		echo '<table class="widefat striped"><tbody>';
		foreach ( $b as $k => $l ) { echo '<tr><th style="width:160px">' . esc_html( $l ) . '</th><td>' . nl2br( esc_html( isset( $v[ $k ] ) ? $v[ $k ] : '' ) ) . '</td></tr>'; }
		echo '<tr><th>Tarih</th><td>' . esc_html( get_the_date( 'd.m.Y H:i', $p ) ) . '</td></tr></tbody></table>';
		$h = get_post_meta( $p->ID, 'tablo_hata', true ); if ( $h ) { echo '<p>Tablo hatası: ' . esc_html( $h ) . '</p>'; }
	}, 'cikis', 'normal', 'high' );
	remove_meta_box( 'submitdiv', 'cikis', 'side' );
} );

function odak_cikis_tabloya( $id ) {
	$url = trim( (string) get_theme_mod( 'odak_talep_url', '' ) );
	$v   = (array) get_post_meta( $id, 'veri', true );
	if ( ! $url || 0 !== strpos( $url, 'https://script.google.com/' ) ) { update_post_meta( $id, 'tablo_hata', 'Tablo bağlantısı ayarlanmamış' ); return false; }
	$r = wp_remote_post( $url, array(
		'timeout' => 20, 'redirection' => 5, 'headers' => array( 'Content-Type' => 'application/json' ),
		'body'    => wp_json_encode( array( 'anahtar' => ODAK_TALEP_ANAHTAR, 'tur' => 'cikis', 'tarih' => get_the_date( 'd.m.Y H:i', $id ), 'ad' => $v['ad'], 'tel' => $v['tel'], 'eposta' => $v['eposta'], 'not' => $v['not'], 'no' => 'CIKIS-' . $id ) ),
	) );
	$ok = false; $hata = '';
	if ( is_wp_error( $r ) ) { $hata = $r->get_error_message(); } else {
		$j = json_decode( wp_remote_retrieve_body( $r ), true );
		if ( is_array( $j ) && ! empty( $j['ok'] ) && isset( $j['temizlenen'] ) ) { $ok = true; update_post_meta( $id, 'temizlenen', (int) $j['temizlenen'] ); }
		else { $hata = is_array( $j ) && ! empty( $j['hata'] ) ? $j['hata'] : 'Beklenmeyen yanıt (' . wp_remote_retrieve_response_code( $r ) . '). Apps Script kodu güncel değil olabilir.'; }
	}
	update_post_meta( $id, 'tabloda', $ok ? 1 : 0 );
	if ( $ok ) { delete_post_meta( $id, 'tablo_hata' ); } else { update_post_meta( $id, 'tablo_hata', $hata ); }
	return $ok;
}
add_action( 'admin_post_odak_cikis_tekrar', function () {
	$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
	if ( ! $id || ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( isset( $_GET['_wpnonce'] ) ? $_GET['_wpnonce'] : '', 'odak_cikis_tekrar_' . $id ) ) { wp_die( 'İzin yok.' ); }
	odak_cikis_tabloya( $id );
	wp_safe_redirect( admin_url( 'edit.php?post_type=cikis' ) ); exit;
} );

function odak_cikis_donus( $durum ) {
	wp_safe_redirect( add_query_arg( 'cikis', $durum, home_url( '/cikis/' ) ) . '#cikis' ); exit;
}
function odak_cikis_gonder() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) { odak_cikis_donus( 'hata' ); }
	$p = wp_unslash( $_POST );
	if ( ! empty( $p['web_sitesi'] ) ) { odak_cikis_donus( 'tamam' ); }
	$t = isset( $p['ts'] ) ? explode( '.', (string) $p['ts'] ) : array();
	if ( 2 !== count( $t ) || ! hash_equals( substr( wp_hash( 'odak_cikis' . $t[0] ), 0, 16 ), $t[1] ) || time() - (int) $t[0] < 3 ) { odak_cikis_donus( 'hata' ); }
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$k  = 'odak_cikis_' . md5( $ip ); $n = (int) get_transient( $k );
	if ( $n >= 6 ) { odak_cikis_donus( 'cok' ); }
	set_transient( $k, $n + 1, HOUR_IN_SECONDS );

	$v = array(
		'ad'     => mb_substr( sanitize_text_field( isset( $p['ad'] ) ? $p['ad'] : '' ), 0, 100 ),
		'tel'    => mb_substr( sanitize_text_field( isset( $p['tel'] ) ? $p['tel'] : '' ), 0, 30 ),
		'eposta' => sanitize_email( isset( $p['eposta'] ) ? $p['eposta'] : '' ),
		'not'    => mb_substr( sanitize_textarea_field( isset( $p['not'] ) ? $p['not'] : '' ), 0, 1000 ),
	);
	if ( '' === $v['ad'] || strlen( preg_replace( '/\D/', '', $v['tel'] ) ) < 10 || empty( $p['onay'] ) ) { odak_cikis_donus( 'eksik' ); }
	$id = wp_insert_post( array( 'post_type' => 'cikis', 'post_status' => 'private', 'post_title' => $v['ad'] ) );
	if ( ! $id || is_wp_error( $id ) ) { odak_cikis_donus( 'hata' ); }
	update_post_meta( $id, 'veri', $v );
	$ok = odak_cikis_tabloya( $id );

	/* Ofise her çıkış talebinde bilgi (ret bildirimleri 3 iş günü içinde işlenmeli) */
	$n  = (int) get_post_meta( $id, 'temizlenen', true );
	$m  = $ok ? ( $n ? "Tabloda {$n} satırda ticari ileti onayı ve hazır mesaj otomatik olarak kaldırıldı. Sizin bir şey yapmanız gerekmiyor.\n\n" : "Tabloda bu telefon/e-postayla eşleşen müşteri bulunamadı. Kişi başka bir numarayla kayıtlıysa onayı elle kaldırın.\n\n" )
		: "DİKKAT: Talep tabloya yazılamadı. Lütfen Alıcı Müşteriler tablosunda bu kişinin ticari ileti onayını (M sütunu) ve hazır mesajını (T sütunu) elle silin.\n\n";
	$m .= 'Ad soyad: ' . $v['ad'] . "\nTelefon: " . $v['tel'] . "\nE-posta: " . $v['eposta'] . "\nNot: " . $v['not'] . "\n";
	$alici = trim( (string) get_theme_mod( 'odak_talep_bildirim', '' ) );
	wp_mail( $alici ? $alici : odak_i( 'eposta' ), 'Ticari iletiden çıkış talebi: ' . $v['ad'], $m );
	odak_cikis_donus( 'tamam' );
}
add_action( 'admin_post_nopriv_odak_cikis', 'odak_cikis_gonder' );
add_action( 'admin_post_odak_cikis', 'odak_cikis_gonder' );

function odak_cikis_formu() {
	$d = isset( $_GET['cikis'] ) ? sanitize_key( $_GET['cikis'] ) : '';
	$h = '<div class="talep-kutu" id="cikis">';
	if ( 'tamam' === $d ) {
		return $h . '<div class="talep-tamam" role="status"><h2>Talebiniz alındı.</h2><p>Bundan sonra size portföy ve bülten mesajı göndermeyeceğiz. Fikrinizi değiştirirseniz bize her zaman ulaşabilirsiniz: <a href="tel:' . esc_attr( odak_tel_link() ) . '">' . esc_html( odak_i( 'telefon' ) ) . '</a></p></div></div>';
	}
	$uyari = array( 'eksik' => 'Lütfen adınızı, telefon numaranızı yazıp onay kutusunu işaretleyin.', 'cok' => 'Kısa sürede çok fazla gönderim yapıldı. Lütfen biraz sonra tekrar deneyin ya da bizi arayın.', 'hata' => 'Formunuz gönderilemedi. Lütfen tekrar deneyin ya da bizi arayın.' );
	$ts = time();
	$h .= '<div class="talep-giris"><h1>Portföy Mesajlarından Çıkış</h1><p class="lead">Odak Emlak Danışmanlık\'tan portföy ve bülten mesajları almak istemiyorsanız aşağıdaki bilgileri doldurun. Talebinizi aldığımızda size ticari ileti göndermeyi bırakırız.</p></div>';
	if ( isset( $uyari[ $d ] ) ) { $h .= '<p class="talep-uyari" role="alert">' . esc_html( $uyari[ $d ] ) . '</p>'; }
	$h .= '<form class="talep-form cikis-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$h .= '<input type="hidden" name="action" value="odak_cikis"><input type="hidden" name="ts" value="' . $ts . '.' . substr( wp_hash( 'odak_cikis' . $ts ), 0, 16 ) . '">';
	$h .= '<div class="bal" aria-hidden="true"><label>Web siteniz <input type="text" name="web_sitesi" tabindex="-1" autocomplete="off"></label></div>';
	$h .= '<div class="adim">';
	$h .= '<label class="alan"><span>Ad Soyad <b>*</b></span><input type="text" name="ad" autocomplete="name" maxlength="100" required></label>';
	$h .= '<label class="alan"><span>Telefon Numarası <b>*</b></span><input type="tel" name="tel" autocomplete="tel" inputmode="tel" maxlength="30" placeholder="Mesajı aldığınız numara" required></label>';
	$h .= '<label class="alan"><span>E-posta Adresi</span><input type="email" name="eposta" autocomplete="email" maxlength="120" placeholder="İsteğe bağlı"></label>';
	$h .= '<div class="alan grup"><label class="secim onay"><input type="checkbox" name="onay" value="1" required><span>' . esc_html( odak_cikis_onay() ) . '</span></label></div>';
	$h .= '<label class="alan"><span>Eklemek istediğiniz not</span><textarea name="not" rows="3" maxlength="1000"></textarea></label>';
	$h .= '<div class="dugmeler"><button type="submit" class="btn">Gönder</button></div></div></form></div>';
	return $h;
}
