<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
komorebi_page_head( 'ARCHIVE', wp_strip_all_tags( get_the_archive_title() ) );
?>
<section class="sec">
	<div class="wrap narrow">
		<?php get_template_part( 'template-parts/news-list' ); ?>
		<?php the_posts_pagination(); ?>
	</div>
</section>
<?php
get_footer();
