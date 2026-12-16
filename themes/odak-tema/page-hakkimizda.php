<?php get_header(); the_post(); ?>
<section class="sec hakk-govde"><div class="wrap">
	<?php if ( has_post_thumbnail() ) : ?>
	<figure class="hakk-foto"><?php the_post_thumbnail( array( 1600, 1600 ), array( 'fetchpriority' => 'high', 'alt' => 'Odak Emlak Danışmanlık ofisi, Cem Sokak, Moda' ) ); ?></figure>
	<?php endif; ?>
	<div class="sec-head"><p class="eyebrow">Hakkımızda</p><h1><?php the_title(); ?></h1></div>
	<div class="prose"><?php the_content(); ?></div>
	<div class="cta-row" style="margin-top:clamp(28px,4vw,44px)">
		<a class="btn" href="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>">Portföyümüzü inceleyin</a>
		<a class="btn ghost" href="<?php echo esc_url( odak_url( 'ekibimiz' ) ); ?>">Ekibimizle tanışın</a>
	</div>
</div></section>

<?php odak_cta( 'Evinizi satmayı mı düşünüyorsunuz?', 'Dairenizi görüp güncel satışlara göre fiyat aralığını birlikte belirleyelim.', 'Ücretsiz ön görüşme', odak_url( 'iletisim' ) ); ?>
<?php get_footer(); ?>
