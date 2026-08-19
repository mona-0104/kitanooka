<?php
/**
 * 園の行事詳細ページ
 */
get_header();

while ( have_posts() ) :
	the_post();

	$is_event = true;

	$event_date = function_exists( 'get_field' ) ? get_field( 'day' ) : get_post_meta( get_the_ID(), 'day', true );
	$event_comment = function_exists( 'get_field' ) ? get_field( 'comment' ) : get_post_meta( get_the_ID(), 'comment', true );

	if ( $event_date instanceof DateTimeInterface ) {
		$weekdays   = array( '日', '月', '火', '水', '木', '金', '土' );
		$timestamp  = $event_date->getTimestamp();
		$event_date = wp_date( 'Y年n月j日', $timestamp ) . '（' . $weekdays[ (int) wp_date( 'w', $timestamp ) ] . '）';
	} elseif ( is_string( $event_date ) && preg_match( '/^(\d{4})[-\/]?(\d{2})[-\/]?(\d{2})$/', $event_date, $matches ) ) {
		$timestamp = mktime( 0, 0, 0, (int) $matches[2], (int) $matches[3], (int) $matches[1] );
		$weekdays  = array( '日', '月', '火', '水', '木', '金', '土' );
		$event_date = wp_date( 'Y年n月j日', $timestamp ) . '（' . $weekdays[ (int) wp_date( 'w', $timestamp ) ] . '）';
	}

	include locate_template( 'template-parts/content-news-single.php' );
endwhile;

get_footer();
?>
