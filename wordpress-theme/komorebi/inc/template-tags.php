<?php
/**
 * テンプレートで使う小さな部品。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** 下層ページの見出し（パンくず・英字ラベル・h1・リード文） */
function komorebi_page_head( $en, $title, $lead = '', $wood = 'oak' ) {
	?>
	<section class="phead">
		<div class="wrap phead-in">
			<nav class="crumb" aria-label="パンくずリスト"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a> <span>/</span> <?php echo esc_html( $title ); ?></nav>
			<p class="label"><?php echo esc_html( $en ); ?></p>
			<h1><?php echo esc_html( $title ); ?></h1>
			<?php if ( $lead ) : ?><p class="phead-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>
		<div class="phead-wood wood-<?php echo esc_attr( $wood ); ?>" aria-hidden="true"></div>
	</section>
	<?php
}

/** 事例の数字（メタ「項目|値」を行ごとに） */
function komorebi_case_nums( $post_id = null ) {
	$raw = get_post_meta( $post_id ? $post_id : get_the_ID(), '_komorebi_nums', true );
	if ( ! $raw ) { return; }
	echo '<ul class="case-nums">';
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $parts ) < 2 || '' === $parts[0] ) { continue; }
		printf( '<li><span>%s</span><b>%s</b></li>', esc_html( $parts[0] ), esc_html( $parts[1] ) );
	}
	echo '</ul>';
}

/** アイキャッチが無いときは木目の背景にする */
function komorebi_thumb( $size = 'large' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size, array( 'loading' => 'lazy', 'alt' => '' ) );
	}
}

function komorebi_wood_class( $index ) {
	$woods = array( 'oak', 'hinoki', 'walnut', 'cherry' );
	return 'wood-' . $woods[ $index % 4 ];
}

/** 業種名（最初の1つ） */
function komorebi_work_cat( $post_id = null ) {
	$terms = get_the_terms( $post_id ? $post_id : get_the_ID(), 'work_cat' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/** 投稿のカテゴリー名（最初の1つ） */
function komorebi_news_cat() {
	$cats = get_the_category();
	return $cats ? $cats[0]->name : 'お知らせ';
}

/** ページの固定スラッグURL（無ければホーム） */
function komorebi_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** メニュー未設定のときの初期メニュー */
function komorebi_menu_fallback() {
	$items = array( 'service' => 'サービス', 'works' => '施工事例', 'process' => '料金・流れ', 'about' => '会社案内', 'showroom' => 'ショールーム', 'recruit' => '採用', 'news' => 'お知らせ' );
	echo '<ul>';
	foreach ( $items as $slug => $label ) {
		$url = 'works' === $slug ? get_post_type_archive_link( 'works' ) : ( 'news' === $slug && get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : komorebi_url( $slug ) );
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
