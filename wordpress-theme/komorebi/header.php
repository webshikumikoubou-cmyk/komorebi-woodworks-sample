<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">本文へ移動</a>
<header class="hdr">
	<div class="hdr-in">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="logo-ja"><?php bloginfo( 'name' ); ?></span><span class="logo-en">KOMOREBI WOODWORKS</span></a>
		<nav class="gnav" aria-label="メインメニュー">
			<?php wp_nav_menu( array( 'theme_location' => 'global', 'container' => false, 'depth' => 1, 'fallback_cb' => 'komorebi_menu_fallback' ) ); ?>
		</nav>
		<a class="hdr-tel" href="<?php echo esc_attr( komorebi_tel_href() ); ?>"><span><?php echo esc_html( komorebi_opt( 'tel' ) ); ?></span><small><?php echo esc_html( komorebi_opt( 'hours' ) ); ?></small></a>
		<a class="btn btn-dark hdr-cta" href="<?php echo esc_url( komorebi_url( 'contact' ) ); ?>">無料で相談する</a>
		<button class="menu-btn" aria-label="メニューを開く" aria-expanded="false" aria-controls="drawer"><span></span><span></span></button>
	</div>
	<div class="drawer" id="drawer">
		<?php wp_nav_menu( array( 'theme_location' => 'global', 'container' => false, 'depth' => 1, 'fallback_cb' => 'komorebi_menu_fallback' ) ); ?>
		<a class="btn btn-dark" href="<?php echo esc_url( komorebi_url( 'contact' ) ); ?>">無料で相談する</a>
	</div>
</header>
<main id="main">
