<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckvd-wrap page">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php echo ckvd_breadcrumb( [ [ get_the_title(), '' ] ] ); ?>
	<div class="ckvd-layout">
		<article class="ckvd-layout-main ckvd-card ckvd-prose ckvd-article">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_single() ) : ?><p class="ckvd-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?></p><?php endif; ?>
			<?php echo is_single() ? ckvd_article_cover() : ''; ?>
			<?php the_content(); ?>
		</article>
		<aside class="ckvd-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
