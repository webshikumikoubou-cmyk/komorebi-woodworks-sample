<?php
/**
 * 電話番号・営業時間・会社情報を「カスタマイズ」から変更できるようにする。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function komorebi_defaults() {
	return array(
		'tel'     => '000-000-0000',
		'hours'   => '平日 9:00–18:00（水曜定休）',
		'mail'    => 'info@example.com',
		'company' => '株式会社こもれび木工',
		'address' => '〒000-0000 サンプル県こもれび市木立町1-2-3',
	);
}

function komorebi_opt( $key ) {
	$d = komorebi_defaults();
	return get_theme_mod( 'komorebi_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function komorebi_tel_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', komorebi_opt( 'tel' ) );
}

add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'komorebi_info', array( 'title' => '会社情報・お問い合わせ', 'priority' => 30 ) );
	$labels = array( 'tel' => '電話番号', 'hours' => '受付時間', 'mail' => 'メールアドレス', 'company' => '会社名', 'address' => '所在地' );
	foreach ( komorebi_defaults() as $key => $default ) {
		$wp->add_setting( 'komorebi_' . $key, array( 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp->add_control( 'komorebi_' . $key, array( 'label' => $labels[ $key ], 'section' => 'komorebi_info', 'type' => 'text' ) );
	}
} );
