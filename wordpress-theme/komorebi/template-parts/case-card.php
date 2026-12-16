<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$big   = ! empty( $args['big'] );
$index = isset( $args['index'] ) ? (int) $args['index'] : 0;
$cat   = komorebi_work_cat();
$place = get_post_meta( get_the_ID(), '_komorebi_place', true );
?>
<article class="case<?php echo $big ? ' case-big' : ''; ?>"<?php echo $cat ? ' data-cat="' . esc_attr( $cat->slug ) . '"' : ''; ?>>
	<a href="<?php the_permalink(); ?>" class="case-link">
		<div class="case-img"><?php komorebi_thumb( 'large', komorebi_default_photo( $index ) ); ?>
			<span class="case-tag"><?php echo esc_html( trim( ( $cat ? $cat->name : '' ) . ( $place ? ' ／ ' . $place : '' ), ' ／' ) ); ?></span></div>
		<h3><?php echo komorebi_ph( get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
	</a>
	<?php komorebi_case_nums(); ?>
</article>
