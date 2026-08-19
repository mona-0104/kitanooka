</main>

<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__content">
			<div class="site-footer__information">
				<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( kitanooka_img_uri( 'logo.svg' ) ); ?>" alt="" width="49" height="74">
					<span><?php bloginfo( 'name' ); ?></span>
				</a>

				<address class="site-footer__address">
					<span>〒112-8555</span>
					<span>東京都文京区しらくも台2丁目7-19</span>
					<span>TEL　03-1234-5678</span>
				</address>

				<a class="site-footer__map" href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( '文京シビックセンター' ); ?>" target="_blank" rel="noopener noreferrer">
					<img src="<?php echo esc_url( kitanooka_img_uri( 'google-map.svg' ) ); ?>" alt="" width="20" height="28">
					<span>Googleマップ</span>
				</a>

				<a class="site-footer__button site-footer__button--visit" href="<?php echo esc_url( home_url( '/reservation' ) ); ?>">見学予約</a>
				<a class="site-footer__button site-footer__button--contact" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
					<img src="<?php echo esc_url( kitanooka_img_uri( 'telephone.svg' ) ); ?>" alt="" width="22" height="23">
					<span>お問い合わせ</span>
				</a>
			</div>

			<nav class="site-footer__nav" aria-label="フッターナビゲーション">
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページ</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">北の丘保育園について</a></li>
					<li><a href="<?php echo esc_url( home_url( '/day' ) ); ?>">園での一日</a></li>
					<li><a href="<?php echo esc_url( home_url( '/news' ) ); ?>">お知らせと園の行事</a></li>
					<li><a href="<?php echo esc_url( home_url( '/information' ) ); ?>">園の概要</a></li>
				</ul>
			</nav>
		</div>

		<p class="site-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
	</div>
</footer>

<nav class="mobile-fixed-actions" aria-label="電話と見学予約">
	<a class="mobile-fixed-actions__phone" href="tel:0312345678">
		<img src="<?php echo esc_url( kitanooka_img_uri( 'fixed-telephone.svg' ) ); ?>" alt="" width="42" height="42">
		<span>お問い合わせ</span>
	</a>
	<a class="mobile-fixed-actions__reservation" href="<?php echo esc_url( home_url( '/reservation' ) ); ?>">
		<img src="<?php echo esc_url( kitanooka_img_uri( 'calendar.svg' ) ); ?>" alt="" width="40" height="40">
		<span>見学予約</span>
	</a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
