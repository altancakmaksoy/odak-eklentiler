<?php get_header(); ?>
<?php
$slayt = function_exists( 'odak_fiyat' ) ? get_posts( array( 'post_type' => 'ilan', 'numberposts' => 8, 'meta_key' => '_thumbnail_id' ) ) : array(); ?>
<section class="hero">
	<?php if ( has_post_thumbnail() ) { the_post_thumbnail( array( 1600, 1600 ), array( 'class' => 'hero-bg', 'fetchpriority' => 'high', 'alt' => 'Moda, Kadıköy', 'sizes' => '100vw' ) ); } ?>
	<div class="wrap hero-in<?php echo $slayt ? '' : ' tek'; ?>">
		<div class="hero-txt">
			<p class="coords"><?php echo esc_html( odak_m( 'hero_ust' ) ); ?></p>
			<h1><?php echo odak_baslik_html( odak_m( 'hero_baslik' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( odak_m( 'hero_metin' ) ); ?></p>
			<div class="cta-row">
				<a class="btn" href="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>"><?php echo esc_html( odak_m( 'hero_buton1' ) ); ?></a>
				<a class="btn ghost" href="<?php echo esc_url( odak_url( 'iletisim' ) ); ?>"><?php echo esc_html( odak_m( 'hero_buton2' ) ); ?></a>
			</div>
		</div>
		<?php if ( $slayt ) : ?>
		<div class="hero-slayt" id="heroSlayt" aria-label="Portföyümüzden ilanlar">
			<?php foreach ( $slayt as $i => $p ) : ?>
			<a href="<?php echo esc_url( get_permalink( $p ) ); ?>"<?php echo 0 === $i ? ' class="on"' : ''; ?>>
				<?php echo get_the_post_thumbnail( $p, array( 1100, 1100 ), array( 'alt' => $p->post_title, 'loading' => 0 === $i ? 'eager' : 'lazy', 'sizes' => '(max-width: 980px) 92vw, 560px' ) ); ?>
				<span><small><?php echo esc_html( implode( ' · ', array_filter( array( get_post_meta( $p->ID, 'islem', true ), get_post_meta( $p->ID, 'bolge', true ) ) ) ) ); ?></small><b><?php echo esc_html( $p->post_title ); ?></b><i><?php echo odak_fiyat_html( $p->ID ); ?></i></span>
			</a>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php
$one = function_exists( 'odak_one_cikanlar' ) ? odak_one_cikanlar( 4 ) : array();
if ( function_exists( 'odak_kart' ) && ! $one ) { $one = get_posts( array( 'post_type' => 'ilan', 'numberposts' => 4, 'fields' => 'ids' ) ); }
if ( $one ) : ?>
<section class="sec"><div class="wrap">
	<div class="sec-head row"><div class="stack"><p class="eyebrow"><?php echo esc_html( odak_m( 'one_ust' ) ); ?></p><h2><?php echo esc_html( odak_m( 'one_baslik' ) ); ?></h2></div><a class="link" href="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>"><?php echo esc_html( odak_m( 'one_link' ) ); ?></a></div>
	<div class="grid dort"><?php foreach ( $one as $i ) { echo odak_kart( $i ); } ?></div>
</div></section>
<?php endif; ?>
<section class="sec band"><div class="wrap">
	<div class="sec-head"><p class="eyebrow"><?php echo esc_html( odak_m( 'bolge_ust' ) ); ?></p><h2><?php echo esc_html( odak_m( 'bolge_baslik' ) ); ?></h2><p class="lead"><?php echo esc_html( odak_m( 'bolge_metin' ) ); ?></p></div>
	<div class="areas">
		<?php foreach ( array( 'Moda' => 'bolge1', 'Bahariye' => 'bolge2', 'Yoğurtçu Parkı' => 'bolge3', 'Bağdat Caddesi' => 'bolge4' ) as $b => $k ) : ?>
		<?php $foto = (int) get_theme_mod( 'odak_' . $k . '_foto', 0 ); $img = $foto ? wp_get_attachment_image( $foto, 'medium_large', false, array( 'loading' => 'lazy', 'alt' => $b ) ) : ''; ?>
		<a class="area<?php echo $img ? ' fotolu' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'bolge', rawurlencode( $b ), odak_url( 'portfoy' ) ) ); ?>"><?php echo $img; ?><h3><?php echo esc_html( $b ); ?></h3><span><?php echo esc_html( odak_m( $k ) ); ?></span></a>
		<?php endforeach; ?>
	</div>
</div></section>
<section class="sec"><div class="wrap two">
	<div class="stack"><p class="eyebrow"><?php echo esc_html( odak_m( 'nasil_ust' ) ); ?></p><h2><?php echo esc_html( odak_m( 'nasil_baslik' ) ); ?></h2><p class="lead"><?php echo esc_html( odak_m( 'nasil_metin' ) ); ?></p><div class="cta-row"><a class="btn" href="<?php echo esc_url( odak_url( 'hakkimizda' ) ); ?>"><?php echo esc_html( odak_m( 'nasil_buton' ) ); ?></a></div></div>
	<ul class="steps">
		<?php foreach ( array( 'adim1', 'adim2', 'adim3', 'adim4' ) as $k ) : ?>
		<li><h3><?php echo esc_html( odak_m( $k ) ); ?></h3><p><?php echo esc_html( odak_m( $k . '_metin' ) ); ?></p></li>
		<?php endforeach; ?>
	</ul>
</div></section>
<?php odak_cta( odak_m( 'cta_baslik' ), odak_m( 'cta_metin' ), odak_m( 'cta_buton' ), odak_url( 'iletisim' ) ); ?>
<?php get_footer(); ?>
