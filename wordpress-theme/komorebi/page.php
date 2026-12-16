<?php
/**
 * 固定ページ（会社案内・サービス・料金・ショールーム・採用など）。
 * 見出しの英字ラベルはカスタムフィールド「label_en」、リード文は抜粋から。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) :
	the_post();
	$en = get_post_meta( get_the_ID(), 'label_en', true );
	komorebi_page_head( $en ? $en : strtoupper( get_post_field( 'post_name' ) ), get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	?>
<section class="sec">
	<div class="wrap narrow entry"><?php the_content(); ?></div>
</section>
	<?php
endwhile;
get_footer();
