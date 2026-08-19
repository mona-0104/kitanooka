<?php
/**
 * トップページ用テンプレート
 */
get_header();
?>

<div class="front-page">
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero__visual-wrap" data-hero-slider aria-label="園で過ごす子どもたちの様子">
			<div class="hero__slides">
				<img class="hero__slide is-active" data-hero-slide src="<?php echo esc_url( kitanooka_img_uri( 'mv_pc_1 2.webp' ) ); ?>" alt="園児が給食を楽しんでいる様子">
				<img class="hero__slide" data-hero-slide src="<?php echo esc_url( kitanooka_img_uri( 'mv_pc_2 2.webp' ) ); ?>" alt="先生と園児が絵本を読んでいる様子" loading="lazy" aria-hidden="true">
				<img class="hero__slide" data-hero-slide src="<?php echo esc_url( kitanooka_img_uri( 'mv_pc_3 2.webp' ) ); ?>" alt="園で過ごす子どもたちの様子" loading="lazy" aria-hidden="true">
			</div>
			<img class="hero__pc-frame" src="<?php echo esc_url( kitanooka_img_uri( 'mvpc_frame.webp' ) ); ?>" alt="" aria-hidden="true">
		</div>
		<div class="hero__sp-visual" data-hero-slider aria-label="園で過ごす子どもたちの様子">
			<div class="hero__sp-slides">
				<img class="hero__sp-slide is-active" data-hero-slide src="<?php echo esc_url( kitanooka_img_uri( 'mv_sp_1.webp' ) ); ?>" alt="園児が給食を楽しんでいる様子">
				<img class="hero__sp-slide" data-hero-slide src="<?php echo esc_url( kitanooka_img_uri( 'mv_sp_2.webp' ) ); ?>" alt="先生と園児が絵本を読んでいる様子" loading="lazy" aria-hidden="true">
				<img class="hero__sp-slide" data-hero-slide src="<?php echo esc_url( kitanooka_img_uri( 'mv_sp_3.webp' ) ); ?>" alt="園で過ごす子どもたちの様子" loading="lazy" aria-hidden="true">
			</div>
			<img class="hero__sp-frame" src="<?php echo esc_url( kitanooka_img_uri( 'mvsp_frame.webp' ) ); ?>" alt="" aria-hidden="true">
		</div>
		<div class="hero__copy">
			<h1 id="hero-title"><span class="hero__copy-line hero__copy-line--1">ちいさな毎日が、</span><br><span class="hero__copy-line hero__copy-line--2">おおきな根っこになる。</span></h1>
			<p>少人数だからこそ、一人ひとりの気持ちに寄り添える。<br>食べること、自然にふれること、たくさん遊ぶこと。<br>北の丘保育園は、子どもたちの「やってみたい」を<br>大切にしています。</p>
		</div>
	</section>

	<section class="home-section home-about" id="about" aria-labelledby="about-title">
		<header class="section-title">
			<p class="section-title__en">ABOUT US</p>
			<h2 id="about-title">北の丘保育園について</h2>
		</header>
		<div class="home-about__content">
			<div class="home-about__text">
				<h3>一人ひとりの「やってみたい」を、<br>大切に育てます。</h3>
				<p>子どもたちが安心して自分らしく過ごせるよう、<br>小さな気づきや興味にそっと寄り添いながら、<br>毎日の成長を見守っています。</p>
				<a class="more-button home-about__button--desktop" href="<?php echo esc_url( home_url( '/about' ) ); ?>">
					<img src="<?php echo esc_url( kitanooka_img_uri( 'btn_green.webp' ) ); ?>" alt="" width="53" height="62">
					<span>園について詳しく見る　→</span>
				</a>
			</div>
			<div class="home-about__media">
				<img class="home-about__image" src="<?php echo esc_url( kitanooka_img_uri( 'about.webp' ) ); ?>" alt="先生と子どもたちが絵本を読んでいる様子">
				<a class="more-button home-about__button--mobile" href="<?php echo esc_url( home_url( '/about' ) ); ?>">
					<img src="<?php echo esc_url( kitanooka_img_uri( 'btn_green.webp' ) ); ?>" alt="" width="53" height="62">
					<span>園について詳しく見る　→</span>
				</a>
			</div>
		</div>
	</section>

	<section class="home-section home-day" id="day" aria-labelledby="day-title">
		<header class="section-title">
			<p class="section-title__en">OUR DAY</p>
			<h2 id="day-title">園での一日</h2>
		</header>
		<p class="home-day__lead">子どもたちが安心して過ごせるように、<br>生活のリズムを大切にしています。</p>
		<div class="home-day__cards">
			<article class="day-card">
				<time datetime="08:00">8：00</time><h3>登園</h3>
				<p>元気にあいさつ！<br>今日も楽しい一日が<br>はじまります。</p>
				<img src="<?php echo esc_url( kitanooka_img_uri( 'day1.webp' ) ); ?>" alt="登園した園児と先生">
			</article>
			<article class="day-card">
				<time datetime="11:30">11：30</time><h3>給食</h3>
				<p>みんなで「いただきます」。<br>栄養たっぷりの給食を<br>おいしく食べます。</p>
				<img src="<?php echo esc_url( kitanooka_img_uri( 'day2.webp' ) ); ?>" alt="給食を食べる園児">
			</article>
			<article class="day-card">
				<time datetime="15:00">15：00</time><h3>おやつ</h3>
				<p>おやつを食べて、<br>午後も元気いっぱい<br>遊びます。</p>
				<img src="<?php echo esc_url( kitanooka_img_uri( 'day3.webp' ) ); ?>" alt="おやつを楽しむ園児">
			</article>
		</div>
		<a class="more-button more-button--center" href="<?php echo esc_url( home_url( '/day' ) ); ?>">
			<img src="<?php echo esc_url( kitanooka_img_uri( 'btn_green.webp' ) ); ?>" alt="" width="53" height="62">
			<span>園での一日を詳しく見る　→</span>
		</a>
	</section>

	<section class="home-section home-news" id="news" aria-labelledby="news-title">
		<header class="section-title">
			<p class="section-title__en">NEWS</p>
			<h2 id="news-title">お知らせと園の行事</h2>
		</header>
		<div class="home-news__panel">
		<div class="home-news__list">
			<?php
			$news_query = new WP_Query(
				array(
					'post_type'      => array( 'post', 'events' ),
					'posts_per_page' => 3,
					'post_status'    => 'publish',
				)
			);
			if ( $news_query->have_posts() ) :
				while ( $news_query->have_posts() ) :
					$news_query->the_post();
					$is_event = 'events' === get_post_type();
					?>
					<a class="news-item" href="<?php the_permalink(); ?>">
						<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
						<span class="news-item__category<?php echo $is_event ? ' news-item__category--event' : ''; ?>"><?php echo $is_event ? '園の行事' : 'お知らせ'; ?></span>
						<span class="news-item__title"><?php the_title(); ?></span>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$sample_news = array(
					array( '2026.08.10', 'お知らせ', '夏季休園日について' ),
					array( '2026.08.05', '園の行事', '夏まつりを開催しました' ),
					array( '2026.08.01', 'お知らせ', '8月の園だよりについて' ),
				);
				foreach ( $sample_news as $item ) :
					?>
					<div class="news-item">
						<time><?php echo esc_html( $item[0] ); ?></time>
						<span class="news-item__category<?php echo '園の行事' === $item[1] ? ' news-item__category--event' : ''; ?>"><?php echo esc_html( $item[1] ); ?></span>
						<span class="news-item__title"><?php echo esc_html( $item[2] ); ?></span>
					</div>
					<?php
				endforeach;
			endif;
			?>
		</div>
		<a class="text-link" href="<?php echo esc_url( home_url( '/news' ) ); ?>">お知らせ・行事をもっと見る　→</a>
		</div>
	</section>

	<section class="home-section home-information" id="information" aria-labelledby="information-title">
		<header class="section-title">
			<p class="section-title__en">INFORMATION</p>
			<h2 id="information-title">園の概要</h2>
		</header>
		<div class="home-information__box">
			<div class="home-information__details">
				<h3>基本情報</h3>
				<p class="home-information__name">北の丘保育園</p>
				<address>〒112-8555<br>東京都文京区しらくも台2丁目7-19</address>
				<p>TEL　03-1234-5678<br>開園時間　7:30〜18:30</p>
				<a class="reservation-button" href="<?php echo esc_url( home_url( '/reservation' ) ); ?>">見学予約</a>
			</div>
			<iframe
				class="home-information__map"
				src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12959.085677488827!2d139.7474948!3d35.7072422!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188c3800dda68f%3A0xb155f68356a336d0!2z5paH5Lqs44K344OT44OD44Kv44K744Oz44K_44O8!5e0!3m2!1sja!2sjp!4v1786821756464!5m2!1sja!2sjp"
				width="600"
				height="450"
				style="border: 0;"
				allowfullscreen=""
				loading="lazy"
				referrerpolicy="strict-origin-when-cross-origin"
				title="北の丘保育園周辺の地図"
			></iframe>
		</div>
		<a class="more-button more-button--center" href="<?php echo esc_url( home_url( '/information' ) ); ?>">
			<img src="<?php echo esc_url( kitanooka_img_uri( 'btn_green.webp' ) ); ?>" alt="" width="53" height="62">
			<span>園の概要を詳しく見る　→</span>
		</a>
	</section>
</div>

<?php get_footer();
