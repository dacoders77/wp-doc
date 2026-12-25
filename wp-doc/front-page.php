<?php
defined( 'ABSPATH' ) || exit;
get_header();

$steps = array(
	array( 'Tell us what happened', 'Call or fill out the form. Takes two minutes.' ),
	array( 'We look the same day', 'You hear what it will take and what it costs.' ),
	array( 'We bring it back', 'Cleaned, or rebuilt from what survived.' ),
	array( 'Daily backups start', 'If anything breaks again, we restore it. You forget about it.' ),
);
$faqs = array(
	array( 'Do I need to know anything technical?', 'No. If you can make a phone call, you can use SiteFix305.' ),
	array( 'My site is hacked and I have no backup. Can you help?', "Yes. That's what emergency recovery is for. We rebuild from whatever survived." ),
	array( 'Will this stop hackers?', 'No service can promise that. What we promise is a fast way back when it happens.' ),
	array( 'What exactly do you back up?', 'The whole site: content, images, plugins, themes and the database.' ),
	array( 'I have more than one website.', 'Each site is $70 a month.' ),
);
?>
<section class="wrap hero">
	<div class="hero__text stack">
		<h1 class="h1">WordPress site hacked? Back online today.</h1>
		<p class="lead">Tell us what happened. We clean it or rebuild it and put it back the same day. You don't touch a thing.</p>
		<div class="btn-row">
			<a class="btn btn--amber btn--lg" href="<?php echo wpdoc_url( 'get-help' ); ?>">Get Help Now</a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( WPDOC_TEL ); ?>">Call <?php echo esc_html( WPDOC_PHONE ); ?></a>
		</div>
		<p class="small muted">No subscription needed · WordPress sites only · US and Canada</p>
	</div>
	<div class="hero__card" aria-hidden="true">
		<div class="browser-bar"><span></span><span></span><span></span><span class="browser-bar__url">yourbusiness.com</span></div>
		<div class="timeline">
			<div class="tl tl--bad"><?php wpdoc_icon( 'M12 3l10 18H2L12 3zM12 10v5M12 18v.01', 22, '#FF8A8A', 2 ); ?><span><strong>9:14 AM</strong> · Site hacked, redirects to spam</span></div>
			<div class="tl"><?php wpdoc_icon( 'M12 7v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z', 22, '#FFB020', 2 ); ?><span><strong>9:30 AM</strong> · SiteFix305 is on it</span></div>
			<div class="tl tl--good"><?php wpdoc_icon( 'M5 12l5 5L20 7', 22, '#5BE08F', 2.2 ); ?><span><strong>Same day</strong> · Clean site back online</span></div>
		</div>
	</div>
</section>

<section class="band band--alt">
	<div class="wrap stack-lg">
		<div class="center stack-sm">
			<h2 class="h2">We'll get your site back</h2>
			<p class="lead">Hacked? Down? Locked out? Pick what you see.</p>
		</div>
		<div class="tiles">
			<?php foreach ( wpdoc_problems() as $slug => $p ) : ?>
				<a class="tile" href="<?php echo wpdoc_url( $slug ); ?>">
					<?php wpdoc_icon( $p['icon'], 34, '#FFB020', 1.8 ); ?>
					<span><?php echo esc_html( $p['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band">
	<div class="wrap stack-lg">
		<h2 class="h2 center">How it works</h2>
		<div class="steps">
			<?php foreach ( $steps as $i => $s ) : ?>
				<div class="step">
					<span class="num"><?php echo (int) $i + 1; ?></span>
					<h3 class="h3"><?php echo esc_html( $s[0] ); ?></h3>
					<p class="muted"><?php echo esc_html( $s[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band band--alt">
	<div class="wrap stack-lg">
		<h2 class="h2 center">Simple, public pricing</h2>
		<div class="prices">
			<div class="price price--featured">
				<span class="eyebrow">Hacked or down right now</span>
				<h3 class="h3 h3--lg">Emergency recovery</h3>
				<p class="muted">Starts from <strong class="price__num">$950</strong> per website</p>
				<p class="muted">One time. We clean or rebuild the site and get it back online. WordPress sites only.</p>
				<a class="btn btn--amber" href="<?php echo wpdoc_url( 'emergency-recovery' ); ?>">See what's included</a>
			</div>
			<div class="price">
				<span class="eyebrow eyebrow--muted">Never lose your site again</span>
				<h3 class="h3 h3--lg">SiteFix Care</h3>
				<p class="muted"><strong class="price__num">$70</strong> per website, per month</p>
				<p class="muted">Daily backups, six months of history and every restore done by us.</p>
				<a class="btn btn--outline" href="<?php echo wpdoc_url( 'sitefix-care' ); ?>">See what's included</a>
			</div>
		</div>
	</div>
</section>

<section class="band">
	<div class="wrap wrap--narrow stack">
		<span class="eyebrow">A real case · Miramar, Florida</span>
		<p class="quote">An HOA's website was hacked and down for weeks. Nobody could log in, and the host's backups were infected too. We restored the site and put daily backups in place. Next time, it's back the same day.</p>
		<a class="link" href="<?php echo wpdoc_url( 'who-we-help' ); ?>">See who we help →</a>
	</div>
</section>

<section class="band band--tight-top">
	<div class="wrap wrap--narrow">
		<h2 class="h2">Questions</h2>
		<div class="faq">
			<?php foreach ( $faqs as $f ) : ?>
				<details>
					<summary><?php echo esc_html( $f[0] ); ?><span aria-hidden="true">+</span></summary>
					<p class="muted"><?php echo esc_html( $f[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
wpdoc_cta_band( "Site down right now? Don't wait.", "Every hour it's down, customers see a broken page or a Google warning. Call us and we'll start today." );
get_footer();
