<?php
/**
 * お知らせの記事。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
komorebi_page_head( 'NEWS', 'お知らせ' );
while ( have_posts() ) :
	the_post();
	?>
<section class="sec">
	<article class="wrap narrow post">
		<p class="post-meta"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><span class="news-cat"><?php echo esc_html( komorebi_news_cat() ); ?></span></p>
		<h2><?php echo komorebi_ph( get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<div class="entry"><?php the_content(); ?></div>
		<p class="post-cta"><a class="btn btn-dark" href="<?php echo esc_url( komorebi_url( 'contact' ) ); ?>">無料で相談する<span class="arw"></span></a></p>
		<nav class="post-nav"><?php previous_post_link( '%link', '前の記事' ); ?>　<?php next_post_link( '%link', '次の記事' ); ?></nav>
	</article>
</section>
	<?php
endwhile;
get_footer();
