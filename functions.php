<?php
/**
 * 北の丘保育園テーマの機能設定
 */

/**
 * テーマの基本設定
 *
 * WordPressに「このテーマはこういう機能を使います」と伝える処理です。
 */
function kitanooka_setup() {
	// WordPress が生成する RSS フィードのリンクを <head> に追加する
	add_theme_support( 'automatic-feed-links' );

	// タイトルタグを WordPress に任せる（header.php に <title> を書かなくてよくなる）
	add_theme_support( 'title-tag' );

	// 管理画面「外観 → メニュー」で使うメニュー位置を登録
	register_nav_menus(
		array(
			'primary' => 'メインナビゲーション',
		)
	);

	// アイキャッチ画像を使えるようにする
	add_theme_support( 'post-thumbnails' );

	// HTML5 形式のマークアップを使う
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
}
add_action( 'after_setup_theme', 'kitanooka_setup' );

/**
 * 「園の行事」カスタム投稿タイプを登録
 *
 * 通常の「投稿（お知らせ）」と分けて、管理画面から行事を登録できるようにします。
 * 開催日・一言コメントは、今後 ACF でフィールドを追加して管理します。
 */
function kitanooka_register_event_post_type() {
	$labels = array(
		'name'               => '園の行事',
		'singular_name'      => '園の行事',
		'menu_name'          => '園の行事',
		'add_new'            => '新規追加',
		'add_new_item'       => '園の行事を追加',
		'edit_item'          => '園の行事を編集',
		'new_item'           => '新しい園の行事',
		'view_item'          => '園の行事を表示',
		'search_items'       => '園の行事を検索',
		'not_found'          => '園の行事が見つかりませんでした。',
		'not_found_in_trash' => 'ゴミ箱に園の行事はありません。',
		'all_items'          => '園の行事一覧',
	);

	register_post_type(
		'events',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-calendar-alt',
			'rewrite'      => array( 'slug' => 'events' ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'kitanooka_register_event_post_type' );

/**
 * CSS の読み込み
 *
 * style.css を WordPress の正しい方法でページに出力します。
 */
function kitanooka_enqueue_scripts() {
	wp_enqueue_style(
		'kitanooka-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Lexend+Zetta:wght@500&family=Noto+Sans+JP:wght@400;700&family=Zen+Maru+Gothic:wght@400;500;700;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'kitanooka-style',
		get_stylesheet_uri(),
		array( 'kitanooka-google-fonts' ),
		(string) filemtime( get_stylesheet_directory() . '/style.css' )
	);

	wp_enqueue_script(
		'kitanooka-header',
		get_template_directory_uri() . '/js/header.js',
		array(),
		(string) filemtime( get_template_directory() . '/js/header.js' ),
		true
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'kitanooka-hero-slider',
			get_template_directory_uri() . '/js/hero-slider.js',
			array(),
			(string) filemtime( get_template_directory() . '/js/hero-slider.js' ),
			true
		);
	}

	if ( is_page( 'reservation' ) ) {
		wp_enqueue_script(
			'kitanooka-reservation-required',
			get_template_directory_uri() . '/js/reservation-required.js',
			array(),
			(string) filemtime( get_template_directory() . '/js/reservation-required.js' ),
			true
		);
	}

}
add_action( 'wp_enqueue_scripts', 'kitanooka_enqueue_scripts' );

/**
 * メニュー未設定時に表示する仮ナビゲーション
 *
 * Figma の header #16:200 に合わせた4項目です。
 * 「見学予約」ボタンは header.php 側で別出力します。
 */
function kitanooka_primary_menu_fallback() {
	$menu_items = array(
		array(
			'label' => '園について',
			'url'   => home_url( '/#about' ),
		),
		array(
			'label' => '園での一日',
			'url'   => home_url( '/#day' ),
		),
		array(
			'label' => 'お知らせと園の行事',
			'url'   => home_url( '/news' ),
		),
		array(
			'label' => '園の概要',
			'url'   => home_url( '/#information' ),
		),
	);

	echo '<ul class="site-header__menu-list">';

	foreach ( $menu_items as $item ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}

	echo '</ul>';
}

/**
 * テーマ内 img フォルダの画像 URL を取得
 *
 * 例: kitanooka_img_uri( 'mv.webp' )
 * → .../themes/kitanooka/img/mv.webp の URL が返る
 *
 * @param string $filename img フォルダ内のファイル名
 * @return string 画像の URL
 */
function kitanooka_img_uri( $filename ) {
	$filename  = ltrim( $filename, '/' );
	$image_uri = get_template_directory_uri() . '/img/' . $filename;
	$image_path = get_template_directory() . '/img/' . $filename;

	if ( file_exists( $image_path ) ) {
		$image_uri = add_query_arg( 'ver', filemtime( $image_path ), $image_uri );
	}

	return $image_uri;
}

/*
 * img フォルダの画像（ファイル名は Figma 整理済み・変更しない）
 * - logo.svg    … ヘッダーロゴ（Figma #16:232 から取得）
 * - mv.webp      … メインビジュアル
 * - about.webp   … 園について
 * - about1.webp  … 園について（1）
 * - about2.webp  … 園について（2）
 * - about3.webp  … 園について（3）
 * - day1.webp    … 1日の流れ（1）
 * - day2.webp    … 1日の流れ（2）
 * - day3.webp    … 1日の流れ（3）
 * - day4.webp    … 1日の流れ（4）
 * - day5.webp    … 1日の流れ（5）
 * - day6.webp    … 1日の流れ（6）
 * - info.webp    … お知らせ・情報
 *
 * カスタム投稿タイプ events（園の行事）はこのファイル内で登録済み。
 * ACF フィールド（開催日・一言コメント）は今後追加予定。
 */
