<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$faq = array(
	array( '図面や具体的なイメージがなくても相談できますか？', 'はい、ほとんどの方がそこから始まります。お店のコンセプトや参考の写真をもとに、こちらで図面と完成イメージをおつくりします。' ),
	array( '相談や見積もりは本当に無料ですか？', '現地の採寸、図面、お見積もりまでは無料です。ご契約まで費用はかかりません。' ),
	array( '営業しながら工事できますか？', '定休日や営業時間外に分けて施工することもできます。過去にはベーカリーを一日も休まずに改装しました。' ),
	array( '他社で買った家具の修理もお願いできますか？', 'はい。ぐらつきの修理、塗り直し、椅子の張り替えなど、メーカーを問わずお受けしています。' ),
	array( '遠方でも依頼できますか？', 'お打ち合わせはオンラインでも可能です。施工エリア外の場合は、配送と取り付けを別途お見積もりします。' ),
);
$limit = isset( $args['limit'] ) ? (int) $args['limit'] : count( $faq );
echo '<div class="faq">';
foreach ( array_slice( $faq, 0, $limit ) as $item ) {
	printf( '<details><summary><span class="q">Q</span>%s</summary><p><span class="a">A</span>%s</p></details>', esc_html( $item[0] ), esc_html( $item[1] ) );
}
echo '</div>';
