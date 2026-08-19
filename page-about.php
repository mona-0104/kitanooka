<?php
/**
 * 北の丘保育園についてページ用テンプレート
 */
get_header();
?>

<div class="about-page">
	<div class="about-page__content">
		<section class="about-policy" aria-labelledby="about-page-title">
			<p class="about-page__en">ABOUT US</p>
			<h1 id="about-page-title">北の丘保育園について</h1>

			<h2 class="about-page__section-title">保育方針</h2>
			<p class="about-policy__lead">一人ひとりの「やってみたい」を、<br>大切に育てる場所。</p>
			<p class="about-policy__description">子どもたちが安心して過ごせる環境と、私たちの保育への想いをご紹介します。</p>
			<img class="about-policy__image" src="<?php echo esc_url( kitanooka_img_uri( 'aboutFV.webp' ) ); ?>" alt="先生と子どもたちが絵本を読んでいる様子">
		</section>

		<section class="about-features" aria-labelledby="about-features-title">
			<h2 class="about-page__section-title" id="about-features-title">園の特色</h2>

			<div class="about-features__list">
				<article class="about-feature">
					<div class="about-feature__text">
						<p class="about-feature__number">01</p>
						<h3>少人数保育</h3>
						<p>一人ひとりの個性や成長に寄り添いながら、<br>小さな変化にも気づける保育を大切にしています。</p>
					</div>
					<img src="<?php echo esc_url( kitanooka_img_uri( 'about1.webp' ) ); ?>" alt="先生と子どもたちが積み木で遊んでいる様子">
				</article>

				<article class="about-feature about-feature--reverse">
					<div class="about-feature__text">
						<p class="about-feature__number">02</p>
						<h3>食育</h3>
						<p>食べることの楽しさや大切さを感じながら、<br>豊かな心と健やかな身体を育みます。</p>
					</div>
					<img src="<?php echo esc_url( kitanooka_img_uri( 'about2.webp' ) ); ?>" alt="給食を楽しむ子どもの様子">
				</article>

				<article class="about-feature">
					<div class="about-feature__text">
						<p class="about-feature__number">03</p>
						<h3>自然体験</h3>
						<p>季節の移り変わりを感じる体験を通して、<br>子どもたちの好奇心や発見する力を育てます。</p>
					</div>
					<img src="<?php echo esc_url( kitanooka_img_uri( 'about3.webp' ) ); ?>" alt="自然の中で遊ぶ子どもたちの様子">
				</article>
			</div>
		</section>
	</div>
</div>

<?php get_footer(); ?>
