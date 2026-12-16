<?php get_header(); the_post();
$id = get_the_ID(); $m = function ( $k ) use ( $id ) { return get_post_meta( $id, $k, true ); };
$gor = odak_gorseller( $id ); $url = get_permalink(); $u = rawurlencode( $url ); $t = rawurlencode( get_the_title() . ' | Odak Emlak Danışmanlık' );
$oz = odak_ozet( $id ); ?>
<section class="sec ilan-sec"><div class="wrap">
	<p class="crumb"><a href="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>">Portföyümüz</a> / <?php echo esc_html( $m( 'bolge' ) ); ?> / İlan no <?php echo esc_html( $m( 'ilan_no' ) ); ?></p>
	<header class="detail-head">
		<div><p class="tagline"><span><?php echo esc_html( implode( ' · ', array_filter( array( $m( 'islem' ), $m( 'bolge' ) ) ) ) ); ?></span></p><h1><?php the_title(); ?></h1></div>
		<p class="price"><?php echo odak_fiyat_html( $id ); ?></p>
	</header>
	<?php if ( $gor ) : ?>
	<div class="gallery">
		<span class="ph main"><?php echo wp_get_attachment_image( $gor[0], array( 1600, 1600 ), false, array( 'id' => 'anaGorsel', 'alt' => get_the_title(), 'fetchpriority' => 'high' ) ); ?></span>
		<?php if ( count( $gor ) > 1 ) : ?><div class="thumbs"><?php foreach ( $gor as $i => $g ) : ?>
			<button type="button" class="<?php echo 0 === $i ? 'on' : ''; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $g, array( 1600, 1600 ) ) ); ?>" aria-label="Fotoğraf <?php echo (int) $i + 1; ?>"><span class="ph"><?php echo wp_get_attachment_image( $g, 'medium', false, array( 'loading' => 'lazy', 'alt' => get_the_title() . ' fotoğraf ' . ( $i + 1 ) ) ); ?></span></button>
		<?php endforeach; ?></div><?php endif; ?>
	</div>
	<?php endif; ?>
	<div class="detail">
		<div class="detail-main">
			<ul class="specs"><?php foreach ( $oz as $l => $v ) { if ( '' !== (string) $v ) { echo '<li><span>' . esc_html( $l ) . '</span><b>' . esc_html( $v ) . '</b></li>'; } } ?></ul>
			<div class="stack"><h2>Açıklama</h2><div class="prose"><?php the_content(); ?></div></div>
			<?php foreach ( odak_coklu_gruplar() as $k => $l ) { $v = (array) $m( $k ); if ( array_filter( $v ) ) { echo '<div class="stack"><h2>' . esc_html( $l ) . '</h2><ul class="chips">'; foreach ( $v as $o ) { echo '<li>' . esc_html( $o ) . '</li>'; } echo '</ul></div>'; } } ?>
			<?php $video = trim( (string) $m( 'video_url' ) ); if ( $video ) : $gomulu = wp_oembed_get( $video ); ?>
			<div class="stack"><h2>Video</h2><?php echo $gomulu ? '<div class="video">' . $gomulu . '</div>' : '<p><a class="btn ghost" href="' . esc_url( $video ) . '" target="_blank" rel="noopener">Videoyu izleyin</a></p>'; ?></div>
			<?php endif; ?>
			<?php if ( $m( 'lat' ) && $m( 'lng' ) ) : ?><div class="stack"><h2>Konum</h2><div id="ilan-harita" class="odak-harita" data-lat="<?php echo esc_attr( $m( 'lat' ) ); ?>" data-lng="<?php echo esc_attr( $m( 'lng' ) ); ?>"></div></div><?php endif; ?>
		</div>
		<aside class="side">
			<?php $d = (int) $m( 'danisman_id' ); if ( $d && 'danisman' === get_post_type( $d ) ) :
				$tel = get_post_meta( $d, 'telefon', true ); $ep = get_post_meta( $d, 'eposta', true ); $wa = preg_replace( '/\D+/', '', (string) $tel ); if ( 0 === strpos( $wa, '0' ) ) { $wa = '9' . $wa; } ?>
			<div class="panel"><p class="eyebrow">İlgili danışman</p>
				<div class="agent"><?php echo has_post_thumbnail( $d ) ? get_the_post_thumbnail( $d, 'thumbnail', array( 'alt' => get_the_title( $d ) ) ) : '<span class="mono">' . esc_html( mb_substr( get_the_title( $d ), 0, 1 ) ) . '</span>'; ?>
					<div><h3><?php echo esc_html( get_the_title( $d ) ); ?></h3><p class="note"><?php echo esc_html( get_post_meta( $d, 'unvan', true ) ); ?></p></div></div>
				<?php if ( $tel ) : ?><p><a class="link" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $tel ) ); ?>"><?php echo esc_html( $tel ); ?></a></p><?php endif; ?>
				<?php if ( $ep ) : ?><p><a class="link" href="mailto:<?php echo esc_attr( $ep ); ?>"><?php echo esc_html( $ep ); ?></a></p><?php endif; ?>
				<?php if ( $wa ) : ?><a class="btn" target="_blank" rel="noopener" href="https://wa.me/<?php echo esc_attr( $wa ); ?>?text=<?php echo esc_attr( rawurlencode( $m( 'ilan_no' ) . ' numaralı ilan hakkında bilgi almak istiyorum: ' . $url ) ); ?>">WhatsApp ile yazın</a><?php endif; ?>
				<a class="btn ghost" href="<?php echo esc_url( odak_url( 'iletisim' ) ); ?>">Benzerini arıyorum</a>
			</div>
			<?php endif; ?>
			<div class="panel"><p class="eyebrow">İlanı paylaşın</p><div class="share">
				<a href="https://wa.me/?text=<?php echo esc_attr( $t . '%20' . $u ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp'ta paylaş" title="WhatsApp"><?php echo odak_ikon( 'whatsapp' ); ?></a>
				<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $u ); ?>" target="_blank" rel="noopener" aria-label="Facebook'ta paylaş" title="Facebook"><?php echo odak_ikon( 'facebook' ); ?></a>
				<a href="https://twitter.com/intent/tweet?text=<?php echo esc_attr( $t ); ?>&amp;url=<?php echo esc_attr( $u ); ?>" target="_blank" rel="noopener" aria-label="X'te paylaş" title="X"><?php echo odak_ikon( 'x' ); ?></a>
				<a href="mailto:?subject=<?php echo esc_attr( $t ); ?>&amp;body=<?php echo esc_attr( $u ); ?>" aria-label="E-postayla gönder" title="E-posta"><?php echo odak_ikon( 'eposta' ); ?></a>
				<button type="button" id="linkKopyala" aria-label="Linki kopyala" title="Linki kopyala"><?php echo odak_ikon( 'link' ); ?></button>
				<?php if ( function_exists( 'odak_katalog_url' ) ) : ?><a href="<?php echo esc_url( odak_katalog_url( $id ) ); ?>" target="_blank" rel="nofollow" aria-label="Katalog (PDF)" title="Katalog (PDF)"><?php echo odak_ikon( 'katalog' ); ?></a><?php endif; ?>
			</div><p class="note" id="kopyaMsg" aria-live="polite"></p></div>
		</aside>
	</div>
	<?php $b = odak_benzer( $id, 4 ); if ( $b ) : ?>
	<section style="margin-top:72px"><div class="sec-head row"><div class="stack"><p class="eyebrow">Fiyat ve metrekareye göre</p><h2>Benzer ilanlar</h2></div><a class="link" href="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>">Tüm portföy</a></div>
		<div class="grid dort"><?php foreach ( $b as $i ) { echo odak_kart( $i ); } ?></div></section>
	<?php endif; ?>
</div></section>
<?php get_footer(); ?>
