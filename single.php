<?php
/**
 * 通常のお知らせ詳細ページ
 */
get_header();

while ( have_posts() ) :
	the_post();
	$is_event     = false;
	$event_date   = '';
	$event_comment = '';
	include locate_template( 'template-parts/content-news-single.php' );
endwhile;

get_footer();
?>
