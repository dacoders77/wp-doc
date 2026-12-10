<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="wrap page-hero stack">
	<span class="eyebrow">Blog</span>
	<h1 class="h1 h1--sm"><?php echo is_home() ? 'Keeping WordPress sites alive' : esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
</section>

<section class="wrap posts">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="post-card">
				<a class="post-card__link" href="<?php the_permalink(); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium_large', array( 'class' => 'post-card__img' ) ); ?>
					<?php endif; ?>
					<div class="stack-sm post-card__body">
						<span class="small muted"><?php echo esc_html( get_the_date() ); ?></span>
						<h2 class="h3 h3--lg"><?php the_title(); ?></h2>
						<p class="muted"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
						<span class="link">Read more →</span>
					</div>
				</a>
			</article>
		<?php endwhile; ?>
		<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
	<?php else : ?>
		<p class="lead">No posts yet.</p>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
