<?php get_header(); the_post(); ?>
<section class="sec talep"><div class="wrap">
	<?php echo odak_talep_formu( true ); // phpcs:ignore ?>
	<p class="talep-alt">Formu doldurmak yerine konuşmayı tercih ederseniz: <a href="tel:<?php echo esc_attr( odak_tel_link() ); ?>"><?php echo esc_html( odak_i( 'telefon' ) ); ?></a></p>
</div></section>
<?php get_footer(); ?>
