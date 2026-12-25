<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckkq-wrap page">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php echo ckkq_breadcrumb( [ [ get_the_title(), '' ] ] ); ?>
	<div class="ckkq-layout">
		<article class="ckkq-layout-main ckkq-card ckkq-prose ckkq-article">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_single() ) : ?><p class="ckkq-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?></p><?php endif; ?>
			<?php echo is_single() ? ckkq_article_cover() : ''; ?>
			<?php the_content(); ?>
		</article>
		<aside class="ckkq-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
