<?php get_header(); ?>
<section class="sec"><div class="wrap">
	<div class="sec-head"><?php if ( is_search() ) : ?><p class="eyebrow">Emlak Bülteni</p><h1>Arama sonuçları</h1><?php else : ?><h1>Emlak Bülteni</h1><?php endif; ?></div>
	<?php if ( have_posts() ) : ?>
	<div class="news"><?php while ( have_posts() ) : the_post(); ?>
		<article class="post"><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p><p><a class="link" href="<?php the_permalink(); ?>">Devamını okuyun</a></p></article>
	<?php endwhile; ?></div>
	<div class="pager"><?php echo paginate_links( array( 'prev_text' => 'Önceki', 'next_text' => 'Sonraki' ) ); ?></div>
	<?php else : ?><p class="lead">Henüz yazı eklenmedi.</p><?php endif; ?>
</div></section>
<?php odak_cta( 'Sorunuz mu var?', 'Alım, satım ya da kiralama sürecinde takıldığınız konuyu bize sorun.', 'Bize yazın', odak_url( 'iletisim' ) ); ?>
<?php get_footer(); ?>
