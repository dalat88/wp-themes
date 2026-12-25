<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $skts_cat = get_the_category();
    ?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php
        $crumbs = array(array('Tin tức', skts_url('news')));
        if ($skts_cat) {
            $crumbs[] = array($skts_cat[0]->name, get_category_link($skts_cat[0]));
        }
        $crumbs[] = array(skts_crumb_name());
        echo skts_page_top($crumbs, get_the_title(), skts_post_lead());
        ?>
    <article <?php post_class('skts-slab skts-reading'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="skts-reading-coverart"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="skts-wording"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo skts_post_match_strip(get_the_ID()); ?>
        <p class="skts-reading-data">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="skts-keywords">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($skts_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="skts-subtopic">Bài viết liên quan</h2><div class="skts-newsitems">';
            while ($related->have_posts()) {
                $related->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
        endif;
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>
    </div>
    <aside class="skts-pillar"><?php echo skts_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
