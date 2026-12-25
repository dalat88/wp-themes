<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckts-wrap page">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php echo ckts_breadcrumb( [ [ get_the_title(), '' ] ] ); ?>
	<div class="ckts-layout">
		<article class="ckts-layout-main ckts-card ckts-prose ckts-article">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_single() ) : ?><p class="ckts-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?></p><?php endif; ?>
			<?php echo is_single() ? ckts_article_cover() : ''; ?>
			<?php the_content(); ?>
		</article>
		<aside class="ckts-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
