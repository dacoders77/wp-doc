<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0B1526">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
	<div class="wrap site-header__inner">
		<a class="logo" href="<?php echo wpdoc_url(); ?>" aria-label="SiteFix305 home">
			<span class="logo__mark"><?php wpdoc_icon( 'M12 5v14M5 12h14', 22, '#0B1526', 2.6 ); ?></span>
			<span class="logo__text">SiteFix<span class="logo__num">305</span></span>
		</a>
		<div class="site-header__right">
			<a class="site-header__phone" href="<?php echo esc_url( WPDOC_TEL ); ?>"><?php echo esc_html( WPDOC_PHONE ); ?></a>
			<button class="menu-btn" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="Open menu">
				<svg class="menu-btn__open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				<svg class="menu-btn__close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
			</button>
		</div>
		<nav id="site-menu" class="menu" aria-label="Main menu" hidden>
			<a href="<?php echo wpdoc_url(); ?>">Home</a>
			<a href="<?php echo wpdoc_url( 'emergency-recovery' ); ?>">Emergency recovery</a>
			<a href="<?php echo wpdoc_url( 'sitefix-care' ); ?>">SiteFix Care</a>
			<a href="<?php echo wpdoc_url( 'who-we-help' ); ?>">Who we help</a>
			<a href="<?php echo wpdoc_url( 'docs' ); ?>">Documentation</a>
			<a href="<?php echo wpdoc_url( 'blog' ); ?>">Blog</a>
			<span class="menu__label">Common problems</span>
			<?php foreach ( wpdoc_problems() as $slug => $p ) : ?>
				<a class="menu__small" href="<?php echo wpdoc_url( $slug ); ?>"><?php echo esc_html( $p['label'] ); ?></a>
			<?php endforeach; ?>
			<a class="btn btn--amber menu__cta" href="<?php echo wpdoc_url( 'get-help' ); ?>">Get Help Now</a>
		</nav>
	</div>
</header>
<main id="main">
