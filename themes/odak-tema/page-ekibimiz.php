<?php get_header(); the_post(); ?>
<section class="sec"><div class="wrap">
	<div class="sec-head"><p class="eyebrow">Ekibimiz</p><h1><?php the_title(); ?></h1><div class="prose lead"><?php the_content(); ?></div></div>
	<div class="team">
	<?php foreach ( get_posts( array( 'post_type' => 'danisman', 'numberposts' => 50, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $d ) :
		$tel = get_post_meta( $d->ID, 'telefon', true ); $ep = get_post_meta( $d->ID, 'eposta', true ); ?>
		<article class="member">
			<span class="ph"><?php echo has_post_thumbnail( $d ) ? get_the_post_thumbnail( $d, 'medium_large', array( 'loading' => 'lazy', 'alt' => $d->post_title ) ) : '<span class="mono">' . esc_html( mb_substr( $d->post_title, 0, 1 ) ) . '</span>'; ?></span>
			<p class="role"><?php echo esc_html( get_post_meta( $d->ID, 'unvan', true ) ); ?></p>
			<h3><?php echo esc_html( $d->post_title ); ?></h3>
			<?php echo wp_kses_post( wpautop( $d->post_content ) ); ?>
			<?php if ( $tel ) : ?><p><a class="link" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $tel ) ); ?>"><?php echo esc_html( $tel ); ?></a></p><?php endif; ?>
			<?php if ( $ep ) : ?><p><a class="link" href="mailto:<?php echo esc_attr( $ep ); ?>"><?php echo esc_html( $ep ); ?></a></p><?php endif; ?>
		</article>
	<?php endforeach; ?>
	</div>
</div></section>
<?php odak_cta( 'Bir danışmanla görüşün', 'Sorunuzu yazın, ilgili danışmanımız size dönüş yapsın.', 'İletişime geçin', odak_url( 'iletisim' ) ); ?>
<?php get_footer(); ?>
