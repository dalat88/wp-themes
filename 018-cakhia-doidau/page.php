<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckdd-wrap page">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php echo ckdd_breadcrumb( [ [ get_the_title(), '' ] ] ); ?>
	<div class="ckdd-layout">
		<article class="ckdd-layout-main ckdd-card ckdd-prose ckdd-article">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_single() ) : ?><p class="ckdd-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?></p><?php endif; ?>
			<?php echo is_single() ? ckdd_article_cover() : ''; ?>
			<?php the_content(); ?>
		</article>
		<aside class="ckdd-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
