<?php
defined( 'ABSPATH' ) || exit;
$doc = wpdoc_current_doc();
get_header();
?>
<div class="docs-bar">
	<div class="docs-wrap docs-bar__inner">
		<a class="docs-bar__brand" href="<?php echo wpdoc_doc_url( 'index' ); ?>"><span class="docs-bar__mark">&lt;/&gt;</span> SiteFix305 Docs</a>
		<span class="docs-bar__tag">Technical reference</span>
	</div>
</div>

<div class="docs-wrap docs">
	<aside class="docs-nav" aria-label="Documentation">
		<details class="docs-nav__box" open>
			<summary class="docs-nav__toggle">Docs menu</summary>
			<input class="docs-nav__filter" type="search" placeholder="Filter pages…" aria-label="Filter documentation pages">
			<?php foreach ( $doc['nav']['sections'] as $section ) : ?>
				<div class="docs-nav__section">
					<span class="docs-nav__heading"><?php echo esc_html( $section['name'] ); ?></span>
					<ul>
						<?php foreach ( $section['pages'] as $p ) : ?>
							<li><a href="<?php echo wpdoc_doc_url( $p['slug'] ); ?>"<?php echo $p['slug'] === $doc['slug'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $p['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</details>
	</aside>

	<article class="docs-main">
		<nav class="docs-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo wpdoc_doc_url( 'index' ); ?>">Docs</a>
			<?php if ( 'index' !== $doc['slug'] && $doc['meta'] ) : ?>
				<span aria-hidden="true">/</span><span><?php echo esc_html( $doc['meta']['section'] ); ?></span>
			<?php endif; ?>
		</nav>
		<h1 class="docs-title"><?php echo esc_html( $doc['meta'] ? $doc['meta']['title'] : 'Docs' ); ?></h1>
		<?php if ( ! empty( $doc['meta']['summary'] ) ) : ?>
			<p class="docs-summary"><?php echo esc_html( $doc['meta']['summary'] ); ?></p>
		<?php endif; ?>
		<div class="docs-body">
			<?php echo $doc['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- built from Markdown in our own repo. ?>
		</div>
		<nav class="docs-pager" aria-label="Previous and next page">
			<?php if ( $doc['prev'] ) : ?>
				<a class="docs-pager__link" href="<?php echo wpdoc_doc_url( $doc['prev']['slug'] ); ?>"><span class="small muted">← Previous</span><strong><?php echo esc_html( $doc['prev']['title'] ); ?></strong></a>
			<?php else : ?><span></span><?php endif; ?>
			<?php if ( $doc['next'] ) : ?>
				<a class="docs-pager__link docs-pager__link--next" href="<?php echo wpdoc_doc_url( $doc['next']['slug'] ); ?>"><span class="small muted">Next →</span><strong><?php echo esc_html( $doc['next']['title'] ); ?></strong></a>
			<?php endif; ?>
		</nav>
	</article>

	<?php if ( ! empty( $doc['toc'] ) ) : ?>
		<aside class="docs-toc" aria-label="On this page">
			<span class="docs-nav__heading">On this page</span>
			<ul>
				<?php foreach ( $doc['toc'] as $t ) : ?>
					<li><a href="#<?php echo esc_attr( $t['id'] ); ?>"><?php echo esc_html( html_entity_decode( wp_strip_all_tags( $t['name'] ), ENT_QUOTES ) ); ?></a>
						<?php if ( ! empty( $t['children'] ) ) : ?>
							<ul>
								<?php foreach ( $t['children'] as $c ) : ?>
									<li><a href="#<?php echo esc_attr( $c['id'] ); ?>"><?php echo esc_html( html_entity_decode( wp_strip_all_tags( $c['name'] ), ENT_QUOTES ) ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</aside>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
