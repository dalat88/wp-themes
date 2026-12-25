<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$term = get_queried_object();
get_header();
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="xp-route-page inside-article">
	<?php generate_xoso_render_cau_intro( $term->slug ); ?>
	<section class="xp-cau-posts" aria-label="Bài viết thống kê cầu">
		<h2>Bài viết mới nhất</h2>
		<?php if ( have_posts() ) : ?>
			<div class="xp-cau-post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article class="xp-cau-post">
					<a class="xp-cau-post-image" href="<?php the_permalink(); ?>" tabindex="-1"><?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) );
					} else {
						echo '<span aria-hidden="true">TK</span>';
					}
					?></a>
					<div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p></div>
				</article>
			<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Trước', 'next_text' => 'Sau' ) ); ?>
		<?php else : ?>
			<div class="xp-cau-empty"><strong>Chưa có bài phân tích trong chuyên mục này.</strong><p>Khi đăng bài trong WordPress, hãy chọn đúng chuyên mục “<?php echo esc_html( $term->name ); ?>”; bài sẽ tự xuất hiện tại đây và đồng thời nằm trong trang tổng hợp Thống kê cầu.</p></div>
		<?php endif; ?>
	</section>
</article><?php Xoso_Master::date_navigation(); ?></main></div>
<?php
do_action( 'generate_after_primary_content_area' );
generate_construct_sidebars();
get_footer();
