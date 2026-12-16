<?php get_header(); the_post(); ?>
<article class="sec"><div class="wrap">
	<div class="sec-head"><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h1><?php the_title(); ?></h1></div>
	<?php if ( has_post_thumbnail() ) { echo '<p style="margin-bottom:32px">'; the_post_thumbnail( array( 1200, 1200 ) ); echo '</p>'; } ?>
	<div class="prose"><?php the_content(); ?></div>
	<p style="margin-top:40px"><a class="link" href="<?php echo esc_url( odak_url( 'bulten' ) ); ?>">Tüm yazılar</a></p>
</div></article>
<?php odak_cta( 'Portföyümüze göz atın', 'Moda, Bahariye, Yoğurtçu Parkı ve Bağdat Caddesi\'ndeki güncel ilanlar.', 'Portföyü inceleyin', odak_url( 'portfoy' ) ); ?>
<?php get_footer(); ?>
