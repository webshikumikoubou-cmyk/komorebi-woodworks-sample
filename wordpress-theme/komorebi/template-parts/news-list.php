<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$q = isset( $args['query'] ) ? $args['query'] : $GLOBALS['wp_query'];
if ( ! $q->have_posts() ) { echo '<p>お知らせはまだありません。</p>'; return; }
?>
<ul class="news">
<?php while ( $q->have_posts() ) : $q->the_post(); ?>
	<li><a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><span class="news-cat"><?php echo esc_html( komorebi_news_cat() ); ?></span><span class="news-t"><?php the_title(); ?></span><span class="arw"></span></a></li>
<?php endwhile; ?>
</ul>
<?php if ( isset( $args['query'] ) ) { wp_reset_postdata(); } ?>
