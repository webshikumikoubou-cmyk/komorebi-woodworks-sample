<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<?php if ( ! is_page( 'contact' ) ) { get_template_part( 'template-parts/cta' ); } ?>
<footer class="ftr">
	<div class="wrap ftr-in">
		<div class="ftr-co">
			<a class="logo logo-light" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="logo-ja"><?php bloginfo( 'name' ); ?></span><span class="logo-en">KOMOREBI WOODWORKS</span></a>
			<p><?php echo esc_html( komorebi_opt( 'company' ) ); ?><br><?php echo esc_html( komorebi_opt( 'address' ) ); ?><br>TEL <?php echo esc_html( komorebi_opt( 'tel' ) ); ?>　/　<?php echo esc_html( komorebi_opt( 'mail' ) ); ?></p>
		</div>
		<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'ftr-nav', 'depth' => 1, 'fallback_cb' => false ) ); ?>
	</div>
	<div class="wrap ftr-bottom"><small>&copy; <?php bloginfo( 'name' ); ?></small><small>サンプルサイト</small></div>
</footer>
<div class="sp-bar"><a href="<?php echo esc_attr( komorebi_tel_href() ); ?>">電話する</a><a href="<?php echo esc_url( komorebi_url( 'contact' ) ); ?>">無料で相談する</a></div>
<?php wp_footer(); ?>
</body>
</html>
