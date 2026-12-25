<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ck-wrap page">
	<div class="ck-phead"><div><h1><?php echo is_search() ? 'Kết quả tìm kiếm' : ( is_archive() ? esc_html( is_category() || is_tag() ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() ) ) : 'Tin tức bóng đá' ); ?></h1></div></div>
	<div class="ck-layout">
		<div class="ck-layout-main">
			<?php if ( have_posts() ) : ?>
				<div class="ck-posts">
				<?php while ( have_posts() ) : the_post(); ?>
					<a class="ck-post-card ck-card<?php echo has_post_thumbnail() ? '' : ' ck-no-thumb'; ?>" href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large' ); } ?>
						<div><h2><?php the_title(); ?></h2><small><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></small><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p></div>
					</a>
				<?php endwhile; ?>
				</div>
				<div class="ck-pager"><?php the_posts_pagination( [ 'mid_size' => 1 ] ); ?></div>
				<?php if ( ! is_paged() ) { ck_term_content_block(); } ?>
			<?php else : ?>
				<div class="ck-card"><?php echo ck_groups_html( [], 'Chưa có bài viết nào.' ); ?></div>
				<?php ck_term_content_block(); ?>
			<?php endif; ?>
		</div>
		<aside class="ck-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
</div>
<?php get_footer();
