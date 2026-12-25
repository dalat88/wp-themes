<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckgd-wrap page">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php echo ckgd_breadcrumb( [ [ get_the_title(), '' ] ] ); ?>
	<div class="ckgd-layout">
		<article class="ckgd-layout-main ckgd-card ckgd-prose ckgd-article">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_single() ) : ?><p class="ckgd-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?></p><?php endif; ?>
			<?php echo is_single() ? ckgd_article_cover() : ''; ?>
			<?php the_content(); ?>
		</article>
		<aside class="ckgd-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
