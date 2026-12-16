<?php
/**
 * 施工事例の詳細。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) :
	the_post();
	$cat    = komorebi_work_cat();
	$place  = get_post_meta( get_the_ID(), '_komorebi_place', true );
	$issue  = get_post_meta( get_the_ID(), '_komorebi_issue', true );
	$answer = get_post_meta( get_the_ID(), '_komorebi_answer', true );
	komorebi_page_head( 'WORKS', get_the_title(), trim( ( $cat ? $cat->name : '' ) . ( $place ? ' ／ ' . $place : '' ), ' ／' ) );
	?>
<section class="sec">
	<div class="wrap">
		<article class="case-row">
			<div class="case-img wood-oak"><?php komorebi_thumb(); ?></div>
			<div class="case-body">
				<?php if ( $issue || $answer ) : ?>
				<dl class="spec">
					<?php if ( $issue ) : ?><dt>ご相談の内容</dt><dd><?php echo nl2br( esc_html( $issue ) ); ?></dd><?php endif; ?>
					<?php if ( $answer ) : ?><dt>ご提案</dt><dd><?php echo nl2br( esc_html( $answer ) ); ?></dd><?php endif; ?>
				</dl>
				<?php endif; ?>
				<?php komorebi_case_nums(); ?>
			</div>
		</article>
		<div class="wrap narrow entry"><?php the_content(); ?></div>
		<nav class="post-nav wrap narrow"><a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">施工事例の一覧に戻る</a></nav>
	</div>
</section>
	<?php
endwhile;
get_footer();
