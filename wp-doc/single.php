<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article class="wrap wrap--narrow article">
		<header class="stack article__head">
			<a class="link small" href="<?php echo wpdoc_url( 'blog' ); ?>">← Blog</a>
			<h1 class="h1 h1--sm"><?php the_title(); ?></h1>
			<span class="small muted"><?php echo esc_html( get_the_date() ); ?></span>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'class' => 'article__img' ) ); ?>
		<?php endif; ?>
		<div class="prose"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
wpdoc_cta_band( 'Site hacked or down?', "Call us and we'll start today." );
get_footer();
