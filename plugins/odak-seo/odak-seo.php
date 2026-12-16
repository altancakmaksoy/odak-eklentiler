<?php
/**
 * Plugin Name: Odak SEO
 * Description: Google için yapılandırılmış veri (emlak ofisi ve ilan bilgileri) ve ana sayfa paylaşım ayarları.
 * Version: 1.0.0
 * Author: Odak Emlak Danışmanlık
 * Text Domain: odak-seo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Ofis bilgileri (RealEstateAgent). */
function odak_seo_office() {
	$logo = get_site_icon_url( 512 );
	$data = array(
		'@type'      => 'RealEstateAgent',
		'@id'        => home_url( '/#ofis' ),
		'name'       => 'Odak Emlak Danışmanlık',
		'url'        => home_url( '/' ),
		'telephone'  => '+90 216 450 22 50',
		'email'      => 'info@odakemlak.com.tr',
		'address'    => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Cem Sokak No: 21/3, Moda',
			'addressLocality' => 'Kadıköy',
			'addressRegion'   => 'İstanbul',
			'addressCountry'  => 'TR',
		),
		'areaServed' => array(
			array( '@type' => 'Place', 'name' => 'Moda, Kadıköy, İstanbul' ),
			array( '@type' => 'Place', 'name' => 'Bahariye, Kadıköy, İstanbul' ),
			array( '@type' => 'Place', 'name' => 'Yoğurtçu Parkı, Kadıköy, İstanbul' ),
			array( '@type' => 'Place', 'name' => 'Bağdat Caddesi, İstanbul' ),
		),
		'sameAs'     => array( 'https://www.instagram.com/odakemlakmoda/' ),
	);
	if ( $logo ) {
		$data['logo']  = $logo;
		$data['image'] = $logo;
	}
	return $data;
}

/** "3.5+1" gibi oda bilgisini toplam sayıya çevirir. */
function odak_seo_rooms( $oda ) {
	if ( ! is_string( $oda ) || '' === $oda ) {
		return null;
	}
	$total = 0;
	foreach ( explode( '+', $oda ) as $part ) {
		$part = str_replace( ',', '.', trim( $part ) );
		if ( is_numeric( $part ) ) {
			$total += (float) $part;
		}
	}
	return $total > 0 ? $total : null;
}

/** Tek bir ilanın yapılandırılmış verisi (RealEstateListing). */
function odak_seo_listing( $post ) {
	$id  = $post->ID;
	$get = function ( $key ) use ( $id ) {
		return get_post_meta( $id, $key, true );
	};

	// Mülkün kendisi.
	$tur_map = array(
		'Daire'         => 'Apartment',
		'Rezidans'      => 'Apartment',
		'Villa'         => 'House',
		'Müstakil Ev'   => 'SingleFamilyResidence',
		'Yazlık'        => 'House',
	);
	$konut_turu = (string) $get( 'konut_turu' );
	$type       = 'Konut' === $get( 'emlak_tipi' )
		? ( isset( $tur_map[ $konut_turu ] ) ? $tur_map[ $konut_turu ] : 'Residence' )
		: 'Place';

	$mahalle  = (string) $get( 'mahalle' );
	$ilce     = (string) $get( 'ilce' );
	$locality = trim( implode( ', ', array_filter( array( $mahalle, $ilce ) ) ) );

	$item = array(
		'@type'   => $type,
		'name'    => wp_strip_all_tags( get_the_title( $post ) ),
		'address' => array_filter(
			array(
				'@type'           => 'PostalAddress',
				'addressLocality' => $locality,
				'addressRegion'   => (string) $get( 'il' ),
				'addressCountry'  => 'TR',
			)
		),
	);

	$m2 = (float) $get( 'm2' );
	if ( $m2 > 0 && 'Place' !== $type ) {
		$item['floorSize'] = array(
			'@type'    => 'QuantitativeValue',
			'value'    => $m2,
			'unitCode' => 'MTK',
		);
	}
	$rooms = odak_seo_rooms( $get( 'oda' ) );
	if ( $rooms && 'Place' !== $type ) {
		$item['numberOfRooms'] = $rooms;
	}
	$banyo = (int) $get( 'banyo' );
	if ( $banyo > 0 && 'Place' !== $type ) {
		$item['numberOfBathroomsTotal'] = $banyo;
	}
	// Konum yaklaşık verilir (yaklaşık 100 m hassasiyet).
	$lat = $get( 'lat' );
	$lng = $get( 'lng' );
	if ( is_numeric( $lat ) && is_numeric( $lng ) ) {
		$item['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => round( (float) $lat, 3 ),
			'longitude' => round( (float) $lng, 3 ),
		);
	}

	// Fotoğraflar: kapak + galeriden ilk birkaç tanesi.
	$image_ids = array();
	if ( has_post_thumbnail( $post ) ) {
		$image_ids[] = (int) get_post_thumbnail_id( $post );
	}
	$galeri = array_filter( array_map( 'intval', explode( ',', (string) $get( 'galeri' ) ) ) );
	$image_ids = array_slice( array_unique( array_merge( $image_ids, $galeri ) ), 0, 6 );
	$images    = array();
	foreach ( $image_ids as $img_id ) {
		$url = wp_get_attachment_image_url( $img_id, 'large' );
		if ( $url ) {
			$images[] = $url;
		}
	}

	$listing = array(
		'@type'       => 'RealEstateListing',
		'@id'         => get_permalink( $post ) . '#ilan',
		'name'        => wp_strip_all_tags( get_the_title( $post ) ),
		'url'         => get_permalink( $post ),
		'datePosted'  => get_the_date( 'c', $post ),
		'dateModified' => get_the_modified_date( 'c', $post ),
		'about'       => $item,
		'provider'    => array( '@id' => home_url( '/#ofis' ) ),
	);
	$desc = wp_strip_all_tags( get_the_excerpt( $post ) );
	if ( $desc ) {
		$listing['description'] = wp_trim_words( $desc, 40, '…' );
	}
	if ( $images ) {
		$listing['image'] = $images;
	}
	$ilan_no = $get( 'ilan_no' );
	if ( $ilan_no ) {
		$listing['identifier'] = (string) $ilan_no;
	}

	$fiyat = (float) $get( 'fiyat' );
	if ( $fiyat > 0 ) {
		$kiralik           = ( 'Kiralık' === $get( 'islem' ) );
		$listing['offers'] = array(
			'@type'            => 'Offer',
			'price'            => $fiyat,
			'priceCurrency'    => 'TRY',
			'businessFunction' => $kiralik ? 'http://purl.org/goodrelations/v1#LeaseOut' : 'http://purl.org/goodrelations/v1#Sell',
			'availability'     => 'https://schema.org/InStock',
			'seller'           => array( '@id' => home_url( '/#ofis' ) ),
		);
	}

	return $listing;
}

/** <head> içine JSON-LD yazar. */
function odak_seo_print_schema() {
	if ( is_admin() || is_feed() ) {
		return;
	}
	$graph = array( odak_seo_office() );

	if ( is_front_page() ) {
		$graph[] = array(
			'@type'      => 'WebSite',
			'@id'        => home_url( '/#site' ),
			'url'        => home_url( '/' ),
			'name'       => 'Odak Emlak Danışmanlık',
			'inLanguage' => 'tr-TR',
			'publisher'  => array( '@id' => home_url( '/#ofis' ) ),
		);
	}

	if ( is_singular( 'ilan' ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$graph[] = odak_seo_listing( $post );
		}
	}

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
	);
	if ( $json ) {
		echo "\n<script type=\"application/ld+json\" class=\"odak-seo\">" . $json . "</script>\n";
	}
}
add_action( 'wp_head', 'odak_seo_print_schema', 20 );

/**
 * Ana sayfa paylaşım etiketleri: logo kare olduğu için küçük kart biçimi,
 * görsel açıklaması ve düzgün başlık.
 */
function odak_seo_front_page_tags( $tags ) {
	if ( ! is_front_page() || ! is_array( $tags ) ) {
		return $tags;
	}
	$tags['twitter:card']       = 'summary';
	$tags['og:image:alt']       = 'Odak Emlak Danışmanlık logosu';
	$tags['twitter:image:alt']  = 'Odak Emlak Danışmanlık logosu';
	$tags['twitter:text:title'] = 'Odak Emlak Danışmanlık – Moda, Kadıköy';
	return $tags;
}
add_filter( 'jetpack_open_graph_tags', 'odak_seo_front_page_tags', 99 );
