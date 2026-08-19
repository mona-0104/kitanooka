<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
	<div class="site-header__inner">
		<div class="site-header__logo">
			<?php if ( is_front_page() ) : ?>
				<h1 class="site-header__logo-heading">
					<a class="site-header__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<img
							class="site-header__logo-icon"
							src="<?php echo esc_url( kitanooka_img_uri( 'logo.svg' ) ); ?>"
							alt=""
							width="35"
							height="48"
						>
						<span class="site-header__logo-name"><?php bloginfo( 'name' ); ?></span>
					</a>
				</h1>
			<?php else : ?>
				<p class="site-header__logo-heading">
					<a class="site-header__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<img
							class="site-header__logo-icon"
							src="<?php echo esc_url( kitanooka_img_uri( 'logo.svg' ) ); ?>"
							alt=""
							width="35"
							height="48"
						>
						<span class="site-header__logo-name"><?php bloginfo( 'name' ); ?></span>
					</a>
				</p>
			<?php endif; ?>
		</div>

		<button
			class="site-header__menu-toggle"
			type="button"
			aria-controls="site-header-menu"
			aria-expanded="false"
			aria-label="メニューを開く"
		>
			<span class="site-header__menu-icon" aria-hidden="true">
				<span></span>
				<span></span>
				<span></span>
			</span>
		</button>

		<div class="site-header__menu" id="site-header-menu">
			<nav class="site-header__nav" aria-label="メインナビゲーション">
				<ul class="site-header__menu-list">
					<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">北の丘保育園について</a></li>
					<li><a href="<?php echo esc_url( home_url( '/day' ) ); ?>">園での一日</a></li>
					<li><a href="<?php echo esc_url( home_url( '/news' ) ); ?>">お知らせと園の行事</a></li>
					<li><a href="<?php echo esc_url( home_url( '/information' ) ); ?>">園の概要</a></li>
				</ul>
			</nav>

			<a class="site-header__cta" href="<?php echo esc_url( home_url( '/reservation' ) ); ?>">
				見学予約
			</a>
			<a class="site-header__contact" href="tel:0312345678">
				<img src="<?php echo esc_url( kitanooka_img_uri( 'telephone.svg' ) ); ?>" alt="" width="19" height="20">
				<span>お問い合わせ</span>
			</a>
		</div>
	</div>
</header>

<main class="site-main">
