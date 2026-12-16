<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="hdr">
	<div class="wrap hdr-in">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo odak_logo(); ?></a>
		<button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="nav">Menü</button>
		<nav class="nav" id="nav" aria-label="Ana menü">
			<?php odak_menu(); ?>
			<a class="btn small" href="<?php echo esc_url( odak_url( 'iletisim' ) ); ?>">Evinizi bulalım</a>
		</nav>
	</div>
</header>
<main id="main">
