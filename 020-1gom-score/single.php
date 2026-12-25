<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $gosc_cat = get_the_category();
    ?>
<div class="gosc-envelope gosc-mesh">
    <div class="gosc-flow">
        <?php
        $crumbs = array(array('Tin tức', gosc_url('news')));
        if ($gosc_cat) {
            $crumbs[] = array($gosc_cat[0]->name, get_category_link($gosc_cat[0]));
        }
        $crumbs[] = array(gosc_crumb_name());
        echo gosc_page_top($crumbs, get_the_title(), gosc_post_lead());
        ?>
    <article <?php post_class('gosc-unit gosc-article'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="gosc-article-facade"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="gosc-content"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo gosc_post_match_strip(get_the_ID()); ?>
        <p class="gosc-article-facts">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="gosc-tokens">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($gosc_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="gosc-secondline">Bài viết liên quan</h2><div class="gosc-newsitems">';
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
    <aside class="gosc-stackcol"><?php echo gosc_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
