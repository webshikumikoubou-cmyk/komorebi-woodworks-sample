<?php
/**
 * お問い合わせ（スラッグ contact）。フォームは本文に Contact Form 7 などのショートコードを入れて使う。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
komorebi_page_head( 'CONTACT', 'お問い合わせ', '最短翌営業日にお返事します。' );
?>
<section class="sec">
	<div class="wrap contact">
		<aside class="contact-side">
			<h2>お電話でのご相談</h2>
			<a class="side-tel" href="<?php echo esc_attr( komorebi_tel_href() ); ?>"><?php echo esc_html( komorebi_opt( 'tel' ) ); ?></a>
			<p><?php echo esc_html( komorebi_opt( 'hours' ) ); ?></p>
			<ul class="checklist"><li>相談・採寸・お見積もりは無料</li><li>図面やイメージがなくても大丈夫</li><li>しつこい営業はいたしません</li></ul>
		</aside>
		<div class="entry">
			<?php
			while ( have_posts() ) {
				the_post();
				the_content();
			}
			?>
		</div>
	</div>
</section>
<?php
get_footer();
