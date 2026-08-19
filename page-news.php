<?php
/**
 * お知らせと園の行事一覧ページ用テンプレート
 */
get_header();

$paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
$news_query = new WP_Query(
	array(
		'post_type'      => array( 'post', 'events' ),
		'post_status'    => 'publish',
		'posts_per_page' => 10,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$sample_news = array(
	array( '2026.08.10', 'お知らせ', '夏季休園日について' ),
	array( '2026.08.05', '園の行事', '夏まつりを開催しました' ),
	array( '2026.08.01', 'お知らせ', '8月の園だよりについて' ),
	array( '2026.07.25', '園の行事', '水遊びを楽しみました' ),
	array( '2026.07.18', 'お知らせ', '保護者会のお知らせ' ),
	array( '2026.07.10', '園の行事', '七夕会を開催しました' ),
	array( '2026.07.01', 'お知らせ', '7月の園だよりについて' ),
	array( '2026.06.20', '園の行事', '歯科検診を行いました' ),
	array( '2026.06.10', 'お知らせ', '梅雨時期の送迎について' ),
	array( '2026.06.01', 'お知らせ', '6月の園だよりについて' ),
);
?>

<div class="news-page">
	<header class="news-page__header">
		<p class="news-page__en"><span>NEWS</span><span class="news-page__en-suffix"> &amp; EVENTS</span></p>
		<h1>お知らせと園の行事</h1>
		<p class="news-page__lead">園からのお知らせや、日々の行事をご紹介します。</p>
	</header>

	<div class="news-archive">
		<div class="news-archive__panel">
			<?php if ( $news_query->have_posts() ) : ?>
				<?php while ( $news_query->have_posts() ) : $news_query->the_post(); ?>
					<?php $is_event = 'events' === get_post_type(); ?>
					<a class="news-archive__item" href="<?php the_permalink(); ?>">
						<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
						<span class="news-archive__category<?php echo $is_event ? ' news-archive__category--event' : ''; ?>"><?php echo $is_event ? '園の行事' : 'お知らせ'; ?></span>
						<span class="news-archive__title"><?php the_title(); ?></span>
					</a>
				<?php endwhile; ?>
			<?php else : ?>
				<?php foreach ( $sample_news as $item ) : ?>
					<div class="news-archive__item">
						<time><?php echo esc_html( $item[0] ); ?></time>
						<span class="news-archive__category<?php echo '園の行事' === $item[1] ? ' news-archive__category--event' : ''; ?>"><?php echo esc_html( $item[1] ); ?></span>
						<span class="news-archive__title"><?php echo esc_html( $item[2] ); ?></span>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<?php if ( $news_query->max_num_pages > 1 ) : ?>
			<nav class="news-pagination" aria-label="記事一覧のページ送り">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'current'   => $paged,
							'total'     => $news_query->max_num_pages,
							'mid_size'  => 1,
							'prev_text' => '←',
							'next_text' => '→',
						)
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</div>

<?php
wp_reset_postdata();
get_footer();
?>
