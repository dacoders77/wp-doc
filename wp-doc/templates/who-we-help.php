<?php
defined( 'ABSPATH' ) || exit;
get_header();

$cases = array(
	array(
		'who'     => 'HOAs, condominiums and hotels',
		'title'   => "Your website isn't optional. It's the law.",
		'p'       => array(
			'In Florida, HOAs with 100 or more parcels must post official records and notices online. Since January 1, 2026, the same applies to condominium associations with 25 or more units. New records must go up within 30 days.',
			"When the site is hacked or down, those documents disappear with it. Residents can't reach them, and the board can face penalties and liability.",
		),
		'bullets' => array( 'Daily backups of the whole site, including every posted document', 'Same-day restore after a hack or failure', 'Your required records stay available to residents' ),
	),
	array(
		'who'     => 'Smoke shops, beauty salons and restaurants',
		'title'   => 'When your site is down, customers go next door.',
		'p'       => array(
			"Your website is where customers check your hours, see your menu and find your address. If it's hacked, they see a broken page or a Google warning, and they pick the place down the street.",
			"You're busy running the business. You don't have time to learn about plugins and backups, and you shouldn't have to.",
		),
		'bullets' => array( 'Daily backups, set up and run by us', 'Same-day restore after a hack or crash', 'One phone call, and we handle it' ),
	),
	array(
		'who'     => 'Jewelry stores, pawn shops and service businesses',
		'title'   => 'Customers have to trust you before they walk in.',
		'p'       => array(
			'In businesses built on trust, a hacked website does real damage. A page full of spam or a red Google warning tells customers something is wrong, even when everything in your store is fine.',
			'We keep a clean copy of your site every day. If anything happens, we put it back the same day, before customers lose confidence.',
		),
		'bullets' => array( 'Daily backups of your whole site', 'Same-day restore', 'Your reputation stays intact' ),
	),
);
?>
<section class="wrap page-hero stack">
	<span class="eyebrow">Who we help</span>
	<h1 class="h1">Built for people with no IT department.</h1>
	<p class="lead">HOAs, small businesses and associations that run WordPress themselves and need it to just work.</p>
</section>

<section class="wrap stack-lg case-list">
	<?php foreach ( $cases as $c ) : ?>
		<article class="case">
			<div class="case__text stack">
				<span class="eyebrow"><?php echo esc_html( $c['who'] ); ?></span>
				<h2 class="h2 h2--md"><?php echo esc_html( $c['title'] ); ?></h2>
				<?php foreach ( $c['p'] as $p ) : ?>
					<p class="muted"><?php echo esc_html( $p ); ?></p>
				<?php endforeach; ?>
			</div>
			<div class="case__box stack">
				<strong>What we do</strong>
				<?php foreach ( $c['bullets'] as $b ) : ?>
					<div class="check"><?php wpdoc_icon( 'M5 12l5 5L20 7', 20, '#FFB020', 2.6 ); ?><span><?php echo esc_html( $b ); ?></span></div>
				<?php endforeach; ?>
				<a class="btn btn--amber" href="<?php echo wpdoc_url( 'get-help' ); ?>">Get Help Now</a>
			</div>
		</article>
	<?php endforeach; ?>
</section>

<?php
wpdoc_cta_band( 'Sound like you?', 'One phone call, and we handle it.' );
get_footer();
