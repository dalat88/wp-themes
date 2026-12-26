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
            <?php if (is_single()) : ?>
                <?php wp_link_pages(); ?>
                <p class="ckkq-meta"><?php the_author_posts_link(); ?> · <?php the_category(', '); ?></p>
                <?php
                $related = get_posts([
                    'category__in' => wp_get_post_categories(get_the_ID()),
                    'post__not_in' => [get_the_ID()],
                    'posts_per_page' => 3,
                    'no_found_rows' => true,
                    'has_password' => false,
                ]);
                if ($related) :
                    ?>
                    <nav aria-label="Bài cùng chuyên mục">
                        <h2>Bài cùng chuyên mục</h2>
                        <ul>
                            <?php foreach ($related as $entry) : ?>
                                <li><a href="<?php echo esc_url(get_permalink($entry)); ?>"><?php echo esc_html(get_the_title($entry)); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
		</article>
		<aside class="ckkq-layout-side"><?php get_template_part( 'parts/side-live' ); ?></aside>
	</div>
	<?php endwhile; ?>
</div>
<?php get_footer();
