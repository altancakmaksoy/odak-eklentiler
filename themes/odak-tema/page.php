<?php get_header(); the_post(); ?>
<section class="sec"><div class="wrap">
	<div class="sec-head"><h1><?php the_title(); ?></h1></div>
	<?php if ( has_post_thumbnail() ) { echo '<p style="margin-bottom:32px">'; the_post_thumbnail( array( 1200, 1200 ) ); echo '</p>'; } ?>
	<div class="prose"><?php the_content(); ?></div>
</div></section>
<?php odak_cta( 'Portföyümüze göz atın', 'Kendi çektiğimiz fotoğraflarla, kendi gezdiğimiz daireler.', 'Portföyü inceleyin', odak_url( 'portfoy' ) ); ?>
<?php get_footer(); ?>
