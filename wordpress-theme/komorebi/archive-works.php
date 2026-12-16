<?php
/**
 * 施工事例の一覧。業種（work_cat）のタブで絞り込み。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
komorebi_page_head( 'WORKS', '施工事例', 'ご相談の内容と、完成後に変わったこと。' );
$terms = get_terms( array( 'taxonomy' => 'work_cat', 'hide_empty' => true ) );
?>
<section class="sec">
	<div class="wrap">
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
		<div class="filter" role="group" aria-label="業種で絞り込む">
			<button type="button" class="on" data-f="all">すべて</button>
			<?php foreach ( $terms as $t ) : ?><button type="button" data-f="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></button><?php endforeach; ?>
		</div>
		<?php endif; ?>
		<div class="cases case-grid" id="works">
			<?php
			$i = 0;
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/case-card', null, array( 'index' => $i++ ) );
			}
			?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '前へ', 'next_text' => '次へ' ) ); ?>
	</div>
</section>
<?php
get_footer();
