<?php get_header(); the_post(); $hl = odak_harita_link(); ?>
<section class="sec sec-talep"><div class="wrap">
	<div class="sec-head"><h1>Aradığınız evi anlatın</h1></div>
	<?php if ( trim( get_the_content() ) ) : ?><div class="prose iletisim-giris"><?php the_content(); ?></div><?php endif; ?>
	<div class="formbox iletisim-form"><?php echo odak_talep_formu( false ); // phpcs:ignore ?></div>
</div></section>

<section class="sec sec-bilgi"><div class="wrap">
	<div class="sec-head"><p class="eyebrow">Bize ulaşın</p><h2>İletişim</h2></div>
	<ul class="iletisim iletisim-bilgi">
		<li><h3>Adres</h3><div><p><?php echo nl2br( esc_html( odak_i( 'adres' ) ) ); ?></p><a class="link" href="<?php echo esc_url( $hl ); ?>" target="_blank" rel="noopener">Haritada açın</a></div></li>
		<li><h3>Telefon</h3><div><p><a href="tel:<?php echo esc_attr( odak_tel_link() ); ?>"><?php echo esc_html( odak_i( 'telefon' ) ); ?></a></p></div></li>
		<li><h3>E-posta</h3><div><p><a href="mailto:<?php echo esc_attr( odak_i( 'eposta' ) ); ?>"><?php echo esc_html( odak_i( 'eposta' ) ); ?></a></p></div></li>
		<li><h3>Çalışma saatleri</h3><div><p><?php echo nl2br( esc_html( odak_i( 'saat' ) ) ); ?></p></div></li>
		<li><h3>Instagram</h3><div><p><a href="https://www.instagram.com/odakemlakmoda/" target="_blank" rel="noopener">@odakemlakmoda</a></p></div></li>
	</ul>
</div></section>

<section class="sec sec-harita"><div class="wrap">
	<div class="harita-kutu">
		<div class="odak-harita" data-ad="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" data-lat="<?php echo esc_attr( odak_i( 'lat' ) ); ?>" data-lng="<?php echo esc_attr( odak_i( 'lng' ) ); ?>" data-zoom="15.5" data-link="<?php echo esc_url( $hl ); ?>"></div>
		<a class="btn harita-btn" href="<?php echo esc_url( $hl ); ?>" target="_blank" rel="noopener">Yol tarifi alın</a>
	</div>
</div></section>
<?php get_footer(); ?>
