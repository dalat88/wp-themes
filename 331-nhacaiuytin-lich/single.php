<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $utli_cat = get_the_category();
    ?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php
        $crumbs = array(array('Tin tức', utli_url('news')));
        if ($utli_cat) {
            $crumbs[] = array($utli_cat[0]->name, get_category_link($utli_cat[0]));
        }
        $crumbs[] = array(utli_crumb_name());
        echo utli_page_top($crumbs, get_the_title(), utli_post_lead());
        ?>
    <article <?php post_class('utli-slab utli-chronicle'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="utli-chronicle-coverart"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="utli-wording"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo utli_post_match_strip(get_the_ID()); ?>
        <p class="utli-chronicle-data">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="utli-chips">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($utli_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="utli-secondline">Bài viết liên quan</h2><div class="utli-pieces">';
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
    <aside class="utli-column"><?php echo utli_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
