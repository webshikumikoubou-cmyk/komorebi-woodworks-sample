<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
komorebi_page_head( 'NOT FOUND', 'ページが見つかりません', 'お探しのページは移動したか、削除された可能性があります。' );
?>
<section class="sec"><div class="wrap narrow"><p><a class="btn btn-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>">ホームに戻る<span class="arw"></span></a></p></div></section>
<?php
get_footer();
