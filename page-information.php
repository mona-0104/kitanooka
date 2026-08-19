<?php
/**
 * 園の概要ページ用テンプレート
 */
get_header();

$basic_information = array(
	array( '名称', '北の丘保育園' ),
	array( '住所', '〒112-8555<br>東京都文京区しらくも台2丁目7-19' ),
	array( 'TEL', '03-1234-5678' ),
	array( '開園時間', '7:30〜18:30' ),
);

$admission_information = array(
	array( '対象年齢', '0〜5歳児' ),
	array( '保育時間', '7:30〜18:30' ),
	array( '休園日', '日曜・祝日・年末年始' ),
	array( '空き状況', '空き状況などは園までお問い合わせください。' ),
);

$faqs = array(
	array( '入園時に必要な持ち物は？', '着替え・タオル・お昼寝用品などをご用意いただきます。<br>年齢によって必要なものが異なります。' ),
	array( '慣らし保育はありますか？', 'お子さまの様子に合わせて、短時間の保育から少しずつ慣れていきます。' ),
	array( '保育料やその他の費用は？', '保育料は自治体の基準により異なります。<br>その他の費用については見学時にご案内します。' ),
);
?>

<div class="information-page">
	<section class="information-intro" aria-labelledby="information-page-title">
		<p class="information-page__en">INFORMATION</p>
		<h1 id="information-page-title">園の概要</h1>
		<p class="information-intro__lead">北の丘保育園の基本情報や入園について<br>ご案内します。</p>
		<img src="<?php echo esc_url( kitanooka_img_uri( 'infoFV.webp' ) ); ?>" alt="北の丘保育園の園舎">
	</section>

	<div class="information-page__body">
		<section class="information-section" aria-labelledby="basic-information-title">
			<h2 class="information-section__title" id="basic-information-title">園の基本情報</h2>
			<dl class="information-data-list">
				<?php foreach ( $basic_information as $item ) : ?>
					<div>
						<dt><?php echo esc_html( $item[0] ); ?></dt>
						<dd><?php echo wp_kses_post( $item[1] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</section>

		<section class="information-section" aria-labelledby="access-title">
			<h2 class="information-section__title" id="access-title">アクセス</h2>
			<div class="information-access-panel">
				<p>くらしも台駅から徒歩5分</p>
				<iframe
					src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12959.085677488827!2d139.7474948!3d35.7072422!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188c3800dda68f%3A0xb155f68356a336d0!2z5paH5Lqs44K344OT44OD44Kv44K744Oz44K_44O8!5e0!3m2!1sja!2sjp!4v1786821756464!5m2!1sja!2sjp"
					width="900"
					height="600"
					style="border: 0;"
					allowfullscreen=""
					loading="lazy"
					referrerpolicy="strict-origin-when-cross-origin"
					title="北の丘保育園周辺の地図"
				></iframe>
			</div>
		</section>

		<section class="information-section" aria-labelledby="admission-title">
			<h2 class="information-section__title" id="admission-title">入園案内</h2>
			<h3 class="information-section__subtitle">募集要項</h3>
			<dl class="information-data-list">
				<?php foreach ( $admission_information as $item ) : ?>
					<div>
						<dt><?php echo esc_html( $item[0] ); ?></dt>
						<dd><?php echo esc_html( $item[1] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</section>

		<section class="information-section" aria-labelledby="faq-title">
			<h2 class="information-section__plain-title" id="faq-title">よくある質問</h2>
			<div class="information-faq-list">
				<?php foreach ( $faqs as $faq ) : ?>
					<div class="information-faq">
						<div class="information-faq__line"><span>Q.</span><p><?php echo esc_html( $faq[0] ); ?></p></div>
						<div class="information-faq__line information-faq__line--answer"><span>A.</span><p><?php echo wp_kses_post( $faq[1] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="information-section" aria-labelledby="visit-flow-title">
			<h2 class="information-section__plain-title" id="visit-flow-title">見学までの流れ</h2>
			<ol class="information-flow">
				<li>
					<span class="information-flow__icon"><strong>01</strong><img src="<?php echo esc_url( kitanooka_img_uri( 'calendar.webp' ) ); ?>" alt=""></span>
					<div><h3>見学予約</h3><p>見学予約フォームまたはお電話にてご予約ください。</p></div>
				</li>
				<li>
					<span class="information-flow__icon"><strong>02</strong><img src="<?php echo esc_url( kitanooka_img_uri( 'tel.webp' ) ); ?>" alt=""></span>
					<div><h3>園からご連絡</h3><p>ご希望日時の確認のため、園からご連絡いたします。</p></div>
				</li>
				<li>
					<span class="information-flow__icon"><strong>03</strong><img src="<?php echo esc_url( kitanooka_img_uri( 'house.webp' ) ); ?>" alt=""></span>
					<div><h3>園見学</h3><p>園の雰囲気や保育内容を実際にご覧いただけます。</p></div>
				</li>
			</ol>
		</section>

		<section class="information-cta" aria-labelledby="information-cta-title">
			<div class="information-cta__message">
				<img class="information-cta__decoration" src="<?php echo esc_url( kitanooka_img_uri( 'btn_green.webp' ) ); ?>" alt="">
				<div class="information-cta__text">
					<h2 id="information-cta-title">まずは園の雰囲気を見に来ませんか？</h2>
					<p>園での過ごし方や、入園についてのご質問にもお答えします。<br>お気軽にご予約ください。</p>
				</div>
			</div>
			<div class="information-cta__buttons">
				<a href="<?php echo esc_url( home_url( '/reservation' ) ); ?>"><img src="<?php echo esc_url( kitanooka_img_uri( 'calendar.svg' ) ); ?>" alt="">見学予約はこちら　›</a>
				<a class="information-cta__phone" href="tel:0312345678"><img src="<?php echo esc_url( kitanooka_img_uri( 'telephone.svg' ) ); ?>" alt="">お電話での予約　›</a>
			</div>
			<a class="information-cta__phone-desktop" href="tel:0312345678"><img src="<?php echo esc_url( kitanooka_img_uri( 'fixed-telephone.svg' ) ); ?>" alt=""><span>お電話でのお問い合わせ</span><strong>03-1234-5678</strong></a>
		</section>
	</div>
</div>

<?php get_footer(); ?>
