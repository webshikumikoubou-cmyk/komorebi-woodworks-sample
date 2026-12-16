<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<section class="cta-final">
	<div class="wrap cta-grid">
		<div>
			<p class="label light">CONTACT</p>
			<h2><span class="ph">図面がなくても、</span><br><span class="ph">まずはお話から。</span></h2>
			<p>「この広さで何席とれる？」「予算内でどこまでできる？」といったご相談から承ります。現地の採寸とご提案までは無料です。</p>
		</div>
		<div class="cta-actions">
			<a class="btn btn-light btn-lg" href="<?php echo esc_url( komorebi_url( 'contact' ) ); ?>">無料で相談する<span class="arw"></span></a>
			<a class="cta-tel" href="<?php echo esc_attr( komorebi_tel_href() ); ?>"><small>お電話でのご相談</small><?php echo esc_html( komorebi_opt( 'tel' ) ); ?><small><?php echo esc_html( komorebi_opt( 'hours' ) ); ?></small></a>
		</div>
	</div>
</section>
