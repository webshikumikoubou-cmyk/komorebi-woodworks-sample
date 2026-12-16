<?php
/**
 * トップページ。施工事例とお知らせは管理画面の投稿から自動で表示。
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$works_url   = get_post_type_archive_link( 'works' );
$contact_url = komorebi_url( 'contact' );
?>
<section class="hero">
	<div class="hero-txt">
		<p class="label">店舗・オフィスの家具と内装</p>
		<h1><span class="ph">お店の「らしさ」は、</span><br><span class="ph">家具でつくれる。</span></h1>
		<p class="hero-lead"><span class="ph">開業や改装の家具と内装を、</span><span class="ph">設計から制作・施工まで一社で。</span><span class="ph">広さも予算も、</span><span class="ph">お店に合わせて一点ずつおつくりします。</span></p>
		<div class="hero-cta"><a class="btn btn-dark btn-lg" href="<?php echo esc_url( $contact_url ); ?>">無料で相談する<span class="arw"></span></a><a class="text-link" href="<?php echo esc_url( $works_url ); ?>">施工事例を見る</a></div>
		<ul class="hero-proof">
			<li><b>320<small>件</small></b><span>店舗・オフィスの実績</span></li>
			<li><b>6<small>週間</small></b><span>ご相談から完成まで（平均）</span></li>
			<li><b>10<small>年</small></b><span>無料点検つき</span></li>
		</ul>
	</div>
	<div class="hero-visual"><?php komorebi_img( 'hero', '木の家具でつくったカフェの店内', true ); ?>
		<p class="hero-vert" aria-hidden="true">木の時間を、お店に。</p>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><p class="label">PROBLEM</p><h2><span class="ph">開業・改装の</span><span class="ph">家具選びで、</span><br><span class="ph">こんなことに</span><span class="ph">困っていませんか。</span></h2></div>
		<ol class="problems">
			<li><h3><span class="ph">既製品だと、</span><span class="ph">サイズが合わない</span></h3><p>あと10cm狭ければ一席増えるのに。そんな「あと少し」が、売上の差になります。</p></li>
			<li><h3><span class="ph">家具と内装の</span><span class="ph">業者がばらばら</span></h3><p>やりとりが増えるほど、イメージのずれと手間が増えていきます。</p></li>
			<li><h3><span class="ph">予算と開業日に</span><span class="ph">間に合うか不安</span></h3><p>オーダーは高い、遅い。そう思って、あきらめていませんか。</p></li>
		</ol>
		<p class="answer">こもれび木工なら、<em>設計・制作・施工を一つの窓口</em>でまとめてお受けします。</p>
	</div>
</section>

<section class="sec sec-paper">
	<div class="wrap">
		<div class="sec-head row"><div><p class="label">REASONS</p><h2>選ばれる三つの理由</h2></div><a class="text-link" href="<?php echo esc_url( komorebi_url( 'service' ) ); ?>">サービスの詳細</a></div>
		<div class="reasons">
			<article><div class="reason-img"><?php komorebi_img( 'reason1', '店舗の図面と打ち合わせ' ); ?></div><p class="reason-n">i.</p><h3>売上から逆算する設計</h3><p>席数、動線、回転率。見た目だけでなく、お店の数字が良くなる配置からご提案します。</p></article>
			<article><div class="reason-img"><?php komorebi_img( 'reason2', '自社工房での家具づくり' ); ?></div><p class="reason-n">ii.</p><h3><span class="ph">自社工房だからできる</span><span class="ph">価格と速さ</span></h3><p>外注をはさまず自社の職人がつくるため、ご相談から完成まで平均6週間。中間のコストもかかりません。</p></article>
			<article><div class="reason-img"><?php komorebi_img( 'reason3', '鉋で家具を手直しする道具' ); ?></div><p class="reason-n">iii.</p><h3>開業後も続く10年点検</h3><p>ぐらつきや傷の手直しを10年間無料で。長く使うほど、お店の味になる家具を。</p></article>
		</div>
	</div>
</section>

<?php
$works = new WP_Query( array( 'post_type' => 'works', 'posts_per_page' => 3, 'no_found_rows' => true ) );
if ( $works->have_posts() ) :
	?>
<section class="sec">
	<div class="wrap">
		<div class="sec-head row"><div><p class="label">WORKS</p><h2>施工事例</h2></div><a class="text-link" href="<?php echo esc_url( $works_url ); ?>">すべての事例を見る</a></div>
		<div class="cases cases-top">
			<?php
			$i = 0;
			while ( $works->have_posts() ) {
				$works->the_post();
				get_template_part( 'template-parts/case-card', null, array( 'big' => 0 === $i, 'index' => $i ) );
				$i++;
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="sec sec-dark">
	<div class="wrap voice-wrap">
		<div class="sec-head"><p class="label light">VOICE</p><h2>お客さまの声</h2></div>
		<div class="voices">
			<figure><blockquote>「席を増やしたいけど、狭く見えるのは嫌」という無理なお願いに、図面3案で応えてくれました。オープンから一年、お客さまに一番ほめられるのはカウンターです。</blockquote><figcaption>カフェ オーナー さま</figcaption></figure>
			<figure><blockquote>開業日が決まっている中で、内装と家具を別々に頼む余裕はありませんでした。窓口が一つで、本当に助かりました。</blockquote><figcaption>クリニック 院長 さま</figcaption></figure>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head row"><div><p class="label">FLOW</p><h2>ご相談から完成まで</h2></div><a class="text-link" href="<?php echo esc_url( komorebi_url( 'process' ) ); ?>">料金と流れの詳細</a></div>
		<ol class="flow">
			<li><span>01</span><b>ご相談</b><p>フォームかお電話で。最短翌営業日にお返事します。</p></li>
			<li><span>02</span><b>採寸・ヒアリング</b><p>現地でお店の広さと、目指す雰囲気を伺います。</p></li>
			<li><span>03</span><b>図面・お見積もり</b><p>図面と完成イメージをご提示。ここまで無料です。</p></li>
			<li><span>04</span><b>制作</b><p>自社工房で制作。途中の様子もお伝えします。</p></li>
			<li><span>05</span><b>施工・お引き渡し</b><p>営業に合わせて施工し、10年点検が始まります。</p></li>
		</ol>
	</div>
</section>

<section class="sec sec-paper">
	<div class="wrap two">
		<div><div class="sec-head"><p class="label">FAQ</p><h2>よくあるご質問</h2></div><?php get_template_part( 'template-parts/faq', null, array( 'limit' => 3 ) ); ?></div>
		<div><div class="sec-head"><p class="label">NEWS</p><h2>お知らせ</h2></div>
			<?php get_template_part( 'template-parts/news-list', null, array( 'query' => new WP_Query( array( 'posts_per_page' => 4, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) ) ) ); ?>
			<?php if ( get_option( 'page_for_posts' ) ) : ?><p class="more"><a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">お知らせ一覧</a></p><?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
