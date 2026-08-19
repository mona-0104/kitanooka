<?php
/**
 * 園での一日ページ用テンプレート
 */
get_header();
?>

<div class="day-page">
	<div class="day-page__content">
		<header class="day-page__header">
			<p class="day-page__en">OUR DAY</p>
			<h1>園での一日</h1>
			<p>たくさん遊んで、たくさん笑って。<br>北の丘保育園の一日をご紹介します。</p>
		</header>

		<section class="day-schedule" aria-label="園での一日のスケジュール">
			<div class="day-schedule__item day-schedule__item--1">
				<time datetime="08:00">8：00</time>
				<h2>登園</h2>
			</div>

			<div class="day-schedule__item day-schedule__item--2">
				<time datetime="09:30">9：30</time>
				<h2>朝の会・自由遊び</h2>
			</div>

			<div class="day-schedule__visual day-schedule__image--1">
				<img class="day-schedule__image" src="<?php echo esc_url( kitanooka_img_uri( 'day4.webp' ) ); ?>" alt="園庭で元気に遊ぶ子どもたち">
			</div>

			<div class="day-schedule__item day-schedule__item--3">
				<time datetime="10:30">10：30</time>
				<h2>外遊び・活動</h2>
			</div>

			<div class="day-schedule__item day-schedule__item--4">
				<time datetime="11:30">11：30</time>
				<h2>給食</h2>
			</div>

			<div class="day-schedule__item day-schedule__item--5">
				<time datetime="12:30">12：30</time>
				<h2>お昼寝</h2>
			</div>

			<div class="day-schedule__visual day-schedule__image--2">
				<img class="day-schedule__image" src="<?php echo esc_url( kitanooka_img_uri( 'day5.webp' ) ); ?>" alt="お昼寝をする子どもたち">
			</div>

			<div class="day-schedule__item day-schedule__item--6">
				<time datetime="15:00">15：00</time>
				<h2>おやつ</h2>
			</div>

			<div class="day-schedule__item day-schedule__item--7">
				<time datetime="16:00">16：00</time>
				<h2>自由遊び・順次降園</h2>
			</div>

			<div class="day-schedule__visual day-schedule__image--3">
				<img class="day-schedule__image" src="<?php echo esc_url( kitanooka_img_uri( 'day6.webp' ) ); ?>" alt="室内で自由遊びを楽しむ子どもたち">
			</div>
		</section>
	</div>
</div>

<?php get_footer(); ?>
