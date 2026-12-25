<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $bdlv_cat = get_the_category();
    ?>
<div class="bdlv-holder bdlv-matrix">
    <div class="bdlv-flow">
        <?php
        $crumbs = array(array('Tin tức', bdlv_url('news')));
        if ($bdlv_cat) {
            $crumbs[] = array($bdlv_cat[0]->name, get_category_link($bdlv_cat[0]));
        }
        $crumbs[] = array(bdlv_crumb_name());
        echo bdlv_page_top($crumbs, get_the_title(), bdlv_post_lead());
        ?>
    <article <?php post_class('bdlv-tray bdlv-chronicle'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="bdlv-chronicle-front"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="bdlv-passage"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo bdlv_post_match_strip(get_the_ID()); ?>
        <p class="bdlv-chronicle-detail">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="bdlv-tagset">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($bdlv_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="bdlv-tagline">Bài viết liên quan</h2><div class="bdlv-newsitems">';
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
    <aside class="bdlv-lane"><?php echo bdlv_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
