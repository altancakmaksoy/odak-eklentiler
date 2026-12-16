<?php
/**
 * Plugin Name: Odak Katalog Baskı Düzeltmesi
 * Description: İlan kataloğunun (?katalog=1) her tarayıcıda (iPhone/Safari dahil) tek A4 sayfaya eksiksiz sığmasını sağlar; logo bandını daraltır. Katalog sayfasına PDF İndir ve Paylaş (WhatsApp) düğmeleri ekler. Kapatılınca katalog eski haline döner.
 * Version: 1.7.0
 * Author: Odak Emlak Danışmanlık
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'template_redirect', function () {
	if ( is_admin() || ! isset( $_GET['katalog'] ) ) { return; }
	ob_start( function ( $html ) {
		if ( false === stripos( $html, 'class="sayfa"' ) ) { return $html; }
		$ek  = '<meta name="format-detection" content="telephone=no,email=no"><script>(function(){var u=navigator.userAgent;if(/iPhone|iPad|iPod/.test(u)||(navigator.platform==="MacIntel"&&navigator.maxTouchPoints>1)||(/Safari/.test(u)&&!/Chrome|Chromium|Edg|OPR|Firefox|Android/.test(u))){document.documentElement.className+=" odak-webkit";}})();</script>';
		$ek .= '<style id="odak-katalog-baski">.ust{height:20mm!important}.ust img{height:15mm!important;width:auto!important}.kapak{flex:1 1 auto!important;height:auto!important;min-height:35mm!important}.govde{flex:none!important}@media print{body{background:#fff!important}.sayfa{margin:0!important;box-shadow:none!important;zoom:1!important;break-inside:avoid;page-break-inside:avoid;break-after:avoid;page-break-after:avoid}html.odak-webkit .sayfa{height:286mm!important}}.alt{height:32mm!important}.alt .d i{width:19mm!important;height:19mm!important}.alt b{font-size:15pt!important}.alt small{font-size:7pt!important}.alt p{font-size:11.5pt!important;line-height:1.55!important}.alt a{color:inherit!important;text-decoration:none!important}</style>';
		$dir = plugin_dir_path( __FILE__ );
		$ek .= '<style id="odak-pdf-css">' . file_get_contents( $dir . 'odak-pdf.css' ) . '</style>';
		$ek .= '<script>' . file_get_contents( $dir . 'odak-pdf.js' ) . '</script>';
		$pos = strripos( $html, '</head>' );
		return false === $pos ? $ek . $html : substr_replace( $html, $ek, $pos, 0 );
	} );
}, 0 );
