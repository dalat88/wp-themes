<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckli-wrap page">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php echo ckli_breadcrumb( [ [ get_the_title(), '' ] ] ); ?>
	<div class="ckli-layout">
		<article class="ckli-layout-main ckli-card ckli-prose ckli-article">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_single() ) : ?><p class="ckli-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?></p><?php endif; ?>
			<?php echo is_single() ? ckli_article_cover() : ''; ?>
			<?php the_content(); ?>
		</article>
		<aside class="ckli-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
