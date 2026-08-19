<?php
/**
 * お知らせ・園の行事詳細の共通表示
 *
 * @var bool   $is_event
 * @var mixed  $event_date
 * @var mixed  $event_comment
 */
$previous_post = get_previous_post();
$next_post     = get_next_post();
?>

<div class="news-single-page">
	<header class="news-single-page__header">
		<p class="news-page__en"><span>NEWS</span><span class="news-page__en-suffix"> &amp; EVENTS</span></p>
		<p class="news-single-page__heading">お知らせと園の行事</p>
	</header>

	<div class="news-single-page__body">
		<article <?php post_class( 'news-single' ); ?>>
			<header class="news-single__header">
				<h1><?php the_title(); ?></h1>
				<div class="news-single__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
					<span class="news-archive__category<?php echo $is_event ? ' news-archive__category--event' : ''; ?>"><?php echo $is_event ? '園の行事' : 'お知らせ'; ?></span>
				</div>
			</header>

			<?php if ( $is_event && ( $event_date || $event_comment ) ) : ?>
				<dl class="news-single__event-information">
					<?php if ( $event_date ) : ?>
						<div><dt>開催日：</dt><dd><?php echo esc_html( $event_date ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $event_comment ) : ?>
						<div><dt>一言コメント：</dt><dd><?php echo esc_html( $event_comment ); ?></dd></div>
					<?php endif; ?>
				</dl>
			<?php endif; ?>

			<div class="news-single__content">
				<?php the_content(); ?>
			</div>
		</article>

		<nav class="news-single-navigation" aria-label="記事のページ送り">
			<div class="news-single-navigation__side">
				<?php if ( $previous_post ) : ?>
					<a href="<?php echo esc_url( get_permalink( $previous_post ) ); ?>">←　前の記事へ</a>
				<?php endif; ?>
			</div>
			<a class="news-single-navigation__list" href="<?php echo esc_url( home_url( '/news' ) ); ?>">記事一覧へ</a>
			<div class="news-single-navigation__side news-single-navigation__side--next">
				<?php if ( $next_post ) : ?>
					<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">次の記事へ　→</a>
				<?php endif; ?>
			</div>
		</nav>
	</div>
</div>
