<?php
/**
 * お知らせ一覧（設定 > 表示設定 の「投稿ページ」）。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
komorebi_page_head( 'NEWS', 'お知らせ', '営業日やイベント、新しい事例のご案内。' );
?>
<section class="sec">
	<div class="wrap narrow">
		<?php get_template_part( 'template-parts/news-list' ); ?>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '前へ', 'next_text' => '次へ' ) ); ?>
	</div>
</section>
<?php
get_footer();
