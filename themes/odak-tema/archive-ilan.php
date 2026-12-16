<?php get_header();
$s = function_exists( 'odak_secenekler' ) ? odak_secenekler() : array( 'islem' => array(), 'bolge' => array(), 'oda' => array() );
$g = function ( $k ) { return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; };
$sec = function ( $ad, $etiket, $liste ) use ( $g ) {
	echo '<label for="f-' . esc_attr( $ad ) . '">' . esc_html( $etiket ) . '<select id="f-' . esc_attr( $ad ) . '" name="' . esc_attr( $ad ) . '"><option value="">Tümü</option>';
	foreach ( $liste as $k => $o ) { $v = is_string( $k ) ? $k : $o; echo '<option value="' . esc_attr( $v ) . '"' . selected( $g( $ad ), $v, false ) . '>' . esc_html( $o ) . '</option>'; }
	echo '</select></label>';
}; ?>
<section class="sec"><div class="wrap">
	<div class="sec-head"><p class="eyebrow">Portföyümüz</p><h1>Satılık ve kiralık daireler</h1></div>
	<form class="filter" method="get" action="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>" role="search">
		<label class="f-q" for="f-ara">Arama<input id="f-ara" type="search" name="ara" value="<?php echo esc_attr( $g( 'ara' ) ); ?>" placeholder="Başlık veya açıklamada arayın"></label>
		<?php $sec( 'islem', 'İşlem', $s['islem'] ); $sec( 'bolge', 'Bölge', $s['bolge'] ); $sec( 'oda', 'Oda', $s['oda'] );
		$sec( 'sirala', 'Sıralama', array( 'fiyat-artan' => 'Fiyat artan', 'fiyat-azalan' => 'Fiyat azalan', 'm2' => 'm² büyükten' ) ); ?>
		<button class="btn small" type="submit">Filtrele</button>
	</form>
	<?php if ( have_posts() ) : ?>
		<p class="note" style="margin-bottom:20px"><?php echo esc_html( $GLOBALS['wp_query']->found_posts ); ?> ilan listeleniyor</p>
		<div class="list"><?php while ( have_posts() ) { the_post(); echo odak_kart( get_the_ID() ); } ?></div>
		<div class="pager"><?php echo paginate_links( array( 'prev_text' => 'Önceki', 'next_text' => 'Sonraki' ) ); ?></div>
	<?php else : ?>
		<div class="empty"><h3>Bu kriterlere uyan ilan şu an yok</h3><p class="note">Kriterlerinizi bırakın, uygun bir daire geldiğinde ilk siz öğrenin.</p><a class="btn" href="<?php echo esc_url( odak_url( 'iletisim' ) ); ?>">Kriterlerimi bırakayım</a></div>
	<?php endif; ?>
</div></section>
<?php odak_cta( 'Aradığınızı bulamadınız mı?', 'Bazı daireler ilana çıkmadan satılıyor. Kriterlerinizi bize iletin.', 'Size uygun evi bulalım', odak_url( 'iletisim' ) ); ?>
<?php get_footer(); ?>
