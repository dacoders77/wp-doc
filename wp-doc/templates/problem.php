<?php
defined( 'ABSPATH' ) || exit;
get_header();

$problems = wpdoc_problems();
$slug     = get_post_field( 'post_name', get_queried_object_id() );
$p        = $problems[ $slug ];
$help     = add_query_arg( 'problem', $p['key'], home_url( '/get-help/' ) );
?>
<section class="wrap hero hero--top">
	<div class="hero__text stack">
		<div class="tag">
			<span class="tag__icon"><?php wpdoc_icon( $p['icon'], 28, '#FFB020', 1.9 ); ?></span>
			<span class="eyebrow"><?php echo esc_html( $p['label'] ); ?></span>
		</div>
		<h1 class="h1 h1--sm"><?php echo esc_html( $p['title'] ); ?></h1>
		<p class="lead"><?php echo esc_html( $p['intro'] ); ?></p>
		<div class="btn-row">
			<a class="btn btn--amber btn--lg" href="<?php echo esc_url( $help ); ?>">Get Help Now</a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( WPDOC_TEL ); ?>">Call <?php echo esc_html( WPDOC_PHONE ); ?></a>
		</div>
	</div>
	<div class="card card--big stack hero__side">
		<h2 class="h3">What you might see</h2>
		<?php foreach ( $p['see'] as $s ) : ?>
			<div class="check"><?php wpdoc_icon( 'M12 8v5M12 16v.01M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z', 20, '#FF8A8A', 2.2 ); ?><span><?php echo esc_html( $s ); ?></span></div>
		<?php endforeach; ?>
	</div>
</section>

<section class="band band--alt">
	<div class="wrap stack-lg">
		<div class="stack-sm measure">
			<h2 class="h2 h2--md">Why it happens</h2>
			<p class="muted"><?php echo esc_html( $p['why'] ); ?></p>
		</div>
		<div class="cards cards--320">
			<div class="card card--good stack">
				<h3 class="h3">Do this now</h3>
				<?php foreach ( $p['do'] as $d ) : ?>
					<div class="check"><?php wpdoc_icon( 'M5 12l5 5L20 7', 20, '#5BE08F', 2.6 ); ?><span><?php echo esc_html( $d ); ?></span></div>
				<?php endforeach; ?>
			</div>
			<div class="card card--bad stack">
				<h3 class="h3">Don't do this</h3>
				<?php foreach ( $p['dont'] as $d ) : ?>
					<div class="check"><?php wpdoc_icon( 'M6 6l12 12M18 6L6 18', 20, '#FF8A8A', 2.6 ); ?><span><?php echo esc_html( $d ); ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="band">
	<div class="wrap stack-lg">
		<h2 class="h2 h2--md">How we fix it</h2>
		<div class="steps">
			<?php foreach ( $p['fix'] as $i => $f ) : ?>
				<div class="step">
					<span class="num"><?php echo (int) $i + 1; ?></span>
					<h3 class="h3"><?php echo esc_html( $f[0] ); ?></h3>
					<p class="muted"><?php echo esc_html( $f[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="pricebar">
			<div class="stack-xs">
				<strong class="pricebar__title">Emergency recovery starts from $950</strong>
				<span class="muted">One time, per website. WordPress sites only.</span>
			</div>
			<a class="link" href="<?php echo wpdoc_url( 'emergency-recovery' ); ?>">See what's included →</a>
		</div>
	</div>
</section>

<section class="band band--alt band--short">
	<div class="wrap stack">
		<h2 class="h3 h3--lg">Something else going on?</h2>
		<div class="others">
			<?php foreach ( $problems as $s => $o ) : ?>
				<?php if ( $s === $slug ) { continue; } ?>
				<a class="other" href="<?php echo wpdoc_url( $s ); ?>"><?php wpdoc_icon( $o['icon'], 24, '#FFB020', 1.9 ); ?><span><?php echo esc_html( $o['label'] ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
wpdoc_cta_band( "Don't wait.", "Every hour counts. Call us and we'll start today." );
get_footer();
