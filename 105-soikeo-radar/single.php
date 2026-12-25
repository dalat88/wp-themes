<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $skra_cat = get_the_category();
    ?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php
        $crumbs = array(array('Tin tức', skra_url('news')));
        if ($skra_cat) {
            $crumbs[] = array($skra_cat[0]->name, get_category_link($skra_cat[0]));
        }
        $crumbs[] = array(skra_crumb_name());
        echo skra_page_top($crumbs, get_the_title(), skra_post_lead());
        ?>
    <article <?php post_class('skra-tray skra-longread'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="skra-longread-facade"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="skra-prose"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo skra_post_match_strip(get_the_ID()); ?>
        <p class="skra-longread-particulars">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="skra-tagrow">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($skra_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="skra-subhead">Bài viết liên quan</h2><div class="skra-writeups">';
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
    <aside class="skra-vertical"><?php echo skra_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
