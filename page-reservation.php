<?php
/**
 * 見学予約ページ用テンプレート
 */
get_header();
?>

<div class="reservation-page">
	<header class="reservation-hero">
		<p class="reservation-hero__en">VISIT</p>
		<h1>見学予約</h1>
		<p class="reservation-hero__lead">園の見学をご希望の方はこちらからお申し込みください。</p>
	</header>

	<section class="reservation-form-section" aria-label="見学予約フォーム">
		<div class="reservation-form-panel">
			<?php echo do_shortcode( '[contact-form-7 id="a7cce0d" title="見学予約"]' ); ?>
		</div>
	</section>
</div>

<?php get_footer(); ?>
