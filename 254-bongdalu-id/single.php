<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $blu_cat = get_the_category();
    ?>
<div class="blu-envelope blu-gridbox">
    <div class="blu-listfeed">
        <?php
        $crumbs = array(array('Tin tức', blu_url('news')));
        if ($blu_cat) {
            $crumbs[] = array($blu_cat[0]->name, get_category_link($blu_cat[0]));
        }
        $crumbs[] = array(blu_crumb_name());
        echo blu_page_top($crumbs, get_the_title(), blu_post_lead());
        ?>
    <article <?php post_class('blu-module blu-article'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="blu-article-jacket"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="blu-prose"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo blu_post_match_strip(get_the_ID()); ?>
        <p class="blu-article-data">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="blu-tokens">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($blu_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="blu-subline">Bài viết liên quan</h2><div class="blu-articles">';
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
    <aside class="blu-pillar"><?php echo blu_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
