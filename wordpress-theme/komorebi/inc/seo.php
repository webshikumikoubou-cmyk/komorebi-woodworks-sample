<?php
/**
 * meta description と OGP。SEOプラグインが入っている場合は出力しない。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function komorebi_description() {
	if ( is_front_page() ) {
		return get_bloginfo( 'description' );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( $post->post_content );
		return wp_trim_words( $text, 60, '…' );
	}
	if ( is_post_type_archive( 'works' ) ) {
		return 'こもれび木工が手がけた家具と内装の施工事例。ご相談の内容と、完成後の変化を数字でご紹介します。';
	}
	return get_bloginfo( 'description' );
}

add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( 'All_in_One_SEO_Pack' ) ) { return; }
	$desc  = komorebi_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:type\" content=\"%s\">\n", is_front_page() ? 'website' : 'article' );
	printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( $title ) );
	printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
	printf( "<meta property=\"og:site_name\" content=\"%s\">\n", esc_attr( get_bloginfo( 'name' ) ) );
	echo "<meta property=\"og:locale\" content=\"ja_JP\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
	if ( is_singular() && has_post_thumbnail() ) {
		printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( get_the_post_thumbnail_url( null, 'large' ) ) );
	}
}, 1 );

add_action( 'wp_head', function () {
	if ( ! is_front_page() ) { return; }
	$ld = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'FurnitureStore',
		'name'      => komorebi_opt( 'company' ),
		'telephone' => komorebi_opt( 'tel' ),
		'address'   => komorebi_opt( 'address' ),
		'url'       => home_url( '/' ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
} );
