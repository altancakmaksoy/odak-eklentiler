<?php
/**
 * Olmayan bir adrese gidildiğinde açılan sayfa. Önceden index.php devreye
 * giriyor ve "Emlak Bülteni" başlığıyla yazıları listeliyordu; ziyaretçi
 * neyin yanlış gittiğini anlamıyordu.
 */
get_header(); ?>
<section class="sec sec-404"><div class="wrap">
	<div class="sec-head">
		<p class="eyebrow">Sayfa bulunamadı</p>
		<h1>Aradığınız sayfa burada değil</h1>
		<p class="lead">Adres değişmiş ya da ilan yayından kalkmış olabilir. Aşağıdan devam edebilirsiniz.</p>
	</div>
	<p class="dort-dugme">
		<a class="btn" href="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>">Portföyü inceleyin</a>
		<a class="btn ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana sayfa</a>
		<a class="btn ghost" href="<?php echo esc_url( odak_url( 'iletisim' ) ); ?>">Bize ulaşın</a>
	</p>

	<?php
	$son = get_posts( array( 'post_type' => 'ilan', 'post_status' => 'publish', 'numberposts' => 3, 'fields' => 'ids' ) );
	if ( $son && function_exists( 'odak_kart' ) ) :
		?>
		<div class="sec-head" style="margin-top:clamp(36px,5vw,64px)"><h2>Portföyden son eklenenler</h2></div>
		<div class="grid dort"><?php foreach ( $son as $i ) { echo odak_kart( $i ); // phpcs:ignore
		} ?></div>
	<?php endif; ?>
</div></section>
<?php get_footer(); ?>
