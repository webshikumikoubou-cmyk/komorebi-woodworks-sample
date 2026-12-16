<?php
/**
 * 施工事例（works）と業種タクソノミー、事例の数字を入れるメタボックス。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'works', array(
		'labels'        => array(
			'name'          => '施工事例',
			'singular_name' => '施工事例',
			'add_new_item'  => '施工事例を追加',
			'edit_item'     => '施工事例を編集',
		),
		'public'        => true,
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'works' ),
		'menu_icon'     => 'dashicons-hammer',
		'menu_position' => 5,
		'show_in_rest'  => true,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );
	register_taxonomy( 'work_cat', 'works', array(
		'label'             => '業種',
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'works/category' ),
	) );
	foreach ( array( 'place', 'issue', 'answer', 'nums' ) as $key ) {
		register_post_meta( 'works', '_komorebi_' . $key, array(
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => false,
			'auth_callback' => function () { return current_user_can( 'edit_posts' ); },
		) );
	}
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'komorebi_case', '事例の詳細', 'komorebi_case_box', 'works', 'normal', 'high' );
} );

function komorebi_case_box( $post ) {
	wp_nonce_field( 'komorebi_case', 'komorebi_case_nonce' );
	$fields = array(
		'place'  => array( '地域', 'input', '例）こもれび市' ),
		'issue'  => array( 'ご相談の内容', 'textarea', '' ),
		'answer' => array( 'ご提案', 'textarea', '' ),
		'nums'   => array( '成果の数字（1行に「項目|値」）', 'textarea', "客席|14→20席\n工期|5週間" ),
	);
	foreach ( $fields as $key => $f ) {
		$val = get_post_meta( $post->ID, '_komorebi_' . $key, true );
		printf( '<p><label for="komorebi_%1$s"><strong>%2$s</strong></label><br>', esc_attr( $key ), esc_html( $f[0] ) );
		if ( 'input' === $f[1] ) {
			printf( '<input class="widefat" id="komorebi_%1$s" name="komorebi_%1$s" value="%2$s" placeholder="%3$s"></p>', esc_attr( $key ), esc_attr( $val ), esc_attr( $f[2] ) );
		} else {
			printf( '<textarea class="widefat" rows="3" id="komorebi_%1$s" name="komorebi_%1$s" placeholder="%3$s">%2$s</textarea></p>', esc_attr( $key ), esc_textarea( $val ), esc_attr( $f[2] ) );
		}
	}
}

add_action( 'save_post_works', function ( $post_id ) {
	if ( ! isset( $_POST['komorebi_case_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['komorebi_case_nonce'] ), 'komorebi_case' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
	foreach ( array( 'place', 'issue', 'answer', 'nums' ) as $key ) {
		if ( isset( $_POST[ 'komorebi_' . $key ] ) ) {
			$raw = wp_unslash( $_POST[ 'komorebi_' . $key ] );
			$val = ( 'place' === $key ) ? sanitize_text_field( $raw ) : sanitize_textarea_field( $raw );
			update_post_meta( $post_id, '_komorebi_' . $key, $val );
		}
	}
} );

/* 事例一覧は1ページに12件 */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ( $q->is_post_type_archive( 'works' ) || $q->is_tax( 'work_cat' ) ) ) {
		$q->set( 'posts_per_page', 12 );
	}
} );
