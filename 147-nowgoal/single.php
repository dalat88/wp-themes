<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $nwg_cat = get_the_category();
    ?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php
        $crumbs = array(array('Tin tức', nwg_url('news')));
        if ($nwg_cat) {
            $crumbs[] = array($nwg_cat[0]->name, get_category_link($nwg_cat[0]));
        }
        $crumbs[] = array(nwg_crumb_name());
        echo nwg_page_top($crumbs, get_the_title(), nwg_post_lead());
        ?>
    <article <?php post_class('nwg-shelf nwg-longread'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="nwg-longread-coverart"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="nwg-prose"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo nwg_post_match_strip(get_the_ID()); ?>
        <p class="nwg-longread-data">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="nwg-tokens">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($nwg_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="nwg-tagline">Bài viết liên quan</h2><div class="nwg-records">';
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
    <aside class="nwg-column"><?php echo nwg_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
