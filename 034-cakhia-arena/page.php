<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckar-wrap page">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php echo ckar_breadcrumb( [ [ get_the_title(), '' ] ] ); ?>
	<div class="ckar-layout">
		<article class="ckar-layout-main ckar-card ckar-prose ckar-article">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_single() ) : ?><p class="ckar-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?></p><?php endif; ?>
			<?php echo is_single() ? ckar_article_cover() : ''; ?>
			<?php the_content(); ?>
		</article>
		<aside class="ckar-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
