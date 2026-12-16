<?php
/**
 * Plugin Name: Odak Paylaşım Görseli
 * Description: Kapak fotoğrafı olmayan sayfalarda (ana sayfa, bülten yazıları vb.) WhatsApp ve sosyal medya önizlemesinde büyütülmüş site simgesi yerine küçük, net logoyu kullanır. Kapak fotoğrafı olan ilanlara dokunmaz.
 * Version: 1.0.0
 * Author: Odak Emlak Danışmanlık
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Orijinal 150x150 logo (Ortam Kütüphanesi, ID 97).
const ODAK_PAYLASIM_LOGO_ID = 97;

function odak_paylasim_is_fallback_image( $images ) {
	$images = array_filter( (array) $images );
	if ( empty( $images ) ) {
		return true;
	}
	$icon_id   = (int) get_option( 'site_icon' );
	$icon_file = $icon_id ? wp_basename( (string) get_attached_file( $icon_id ) ) : '';
	foreach ( $images as $img ) {
		$img = (string) $img;
		if ( false !== strpos( $img, 'blank.jpg' ) ) {
			return true;
		}
		if ( $icon_file && false !== strpos( $img, $icon_file ) ) {
			return true;
		}
	}
	return false;
}

add_filter( 'jetpack_open_graph_tags', function ( $tags ) {
	if ( ! is_array( $tags ) ) {
		return $tags;
	}
	if ( ! odak_paylasim_is_fallback_image( $tags['og:image'] ?? array() ) ) {
		return $tags; // Sayfanın kendi fotoğrafı var (ör. ilan kapak fotoğrafı).
	}
	$src = wp_get_attachment_image_src( ODAK_PAYLASIM_LOGO_ID, 'full' );
	if ( ! $src ) {
		return $tags;
	}
	foreach ( array_keys( $tags ) as $key ) {
		if ( 0 === strpos( $key, 'og:image' ) || 0 === strpos( $key, 'twitter:image' ) ) {
			unset( $tags[ $key ] );
		}
	}
	$tags['og:image']        = $src[0];
	$tags['og:image:width']  = (int) $src[1];
	$tags['og:image:height'] = (int) $src[2];
	$tags['og:image:alt']    = 'Odak Emlak Danışmanlık logosu';
	$tags['twitter:image']   = $src[0];
	$tags['twitter:card']    = 'summary';
	return $tags;
}, 99 );
